<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Pegawai;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapAbsensiExport;

class RekapAbsensiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::with('unitKerja')->orderBy('nama')->get();
        $unitKerjas = UnitKerja::aktif()->orderBy('nama_unit')->get();

        return view('admin.rekap-absensi.index', compact('pegawais', 'unitKerjas'));
    }

    public function getAbsensiData(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'pegawai_id' => 'required|exists:pegawais,id',
            'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti'
        ]);

        $pegawai = Pegawai::find($request->pegawai_id);
        $user = User::where('username', $pegawai->nik)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan untuk pegawai ini.'
            ], 404);
        }

        $query = Absensi::with(['user', 'user.pegawai'])
            ->where('user_id', $user->id)
            ->whereDate('tanggal', '>=', $request->tanggal_mulai)
            ->whereDate('tanggal', '<=', $request->tanggal_selesai)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensiData = $query->get();

        return response()->json([
            'success' => true,
            'data' => $absensiData->map(function($item) {
                return [
                    'nik' => $item->user->pegawai->nik ?? '-',
                    'nama' => $item->user->name ?? '-',
                    'tanggal' => $item->tanggal->format('d/m/Y'),
                    'status' => ucfirst($item->status),
                    'lokasi' => $item->lokasi_masuk ?? '-'
                ];
            }),
            'count' => $absensiData->count()
        ]);
    }

    public function getAbsensiDataOPD(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti'
        ]);

        $query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
            ->whereDate('tanggal', '>=', $request->tanggal_mulai)
            ->whereDate('tanggal', '<=', $request->tanggal_selesai)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        $unitKerja = UnitKerja::find($request->unit_kerja_id);
        if ($unitKerja) {
            $pegawaiIds = Pegawai::where('kode_unit', $unitKerja->kode_unit)->pluck('nik');
            $userIds = User::whereIn('username', $pegawaiIds)->pluck('id');
            $query->whereIn('user_id', $userIds);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensiData = $query->get();

        return response()->json([
            'success' => true,
            'data' => $absensiData->map(function($item) {
                return [
                    'nik' => $item->user->pegawai->nik ?? '-',
                    'nama' => $item->user->name ?? '-',
                    'unit_kerja' => $item->user->pegawai->unitKerja->nama_unit ?? '-',
                    'tanggal' => $item->tanggal->format('d/m/Y'),
                    'status' => ucfirst($item->status),
                    'lokasi' => $item->lokasi_masuk ?? '-'
                ];
            }),
            'count' => $absensiData->count()
        ]);
    }

    public function generateRekapPerPegawai(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'pegawai_id' => 'required|exists:pegawais,id',
            'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti',
            'format' => 'required|in:pdf,excel'
        ]);

        $pegawai = Pegawai::find($request->pegawai_id);
        $user = User::where('username', $pegawai->nik)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan untuk pegawai ini.'
            ], 404);
        }

        $query = Absensi::with(['user', 'user.pegawai'])
            ->where('user_id', $user->id)
            ->whereDate('tanggal', '>=', $request->tanggal_mulai)
            ->whereDate('tanggal', '<=', $request->tanggal_selesai)
            ->orderBy('tanggal', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensiData = $query->get();

        $filter = [
            'type' => 'per_pegawai',
            'pegawai' => $pegawai->nama,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status
        ];

        $reportData = [
            'data' => $absensiData,
            'filter' => $filter,
            'summary' => $this->calculateSummary($absensiData)
        ];

        if ($request->input('format') === 'pdf') {
            return $this->generatePDF($reportData);
        } else {
            return $this->generateExcel($reportData);
        }
    }

    public function generateRekapPerOPD(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti',
            'format' => 'required|in:pdf,excel'
        ]);

        $query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
            ->whereDate('tanggal', '>=', $request->tanggal_mulai)
            ->whereDate('tanggal', '<=', $request->tanggal_selesai)
            ->orderBy('tanggal', 'desc');

        $unitKerja = UnitKerja::find($request->unit_kerja_id);
        if ($unitKerja) {
            $pegawaiIds = Pegawai::where('kode_unit', $unitKerja->kode_unit)->pluck('nik');
            $userIds = User::whereIn('username', $pegawaiIds)->pluck('id');
            $query->whereIn('user_id', $userIds);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensiData = $query->get();

        $filter = [
            'type' => 'per_opd',
            'unit_kerja' => $unitKerja->nama_unit,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status
        ];

        $reportData = [
            'data' => $absensiData,
            'filter' => $filter,
            'summary' => $this->calculateSummary($absensiData)
        ];

        if ($request->input('format') === 'pdf') {
            return $this->generatePDF($reportData);
        } else {
            return $this->generateExcel($reportData);
        }
    }

    private function calculateSummary($data)
    {
        $summary = [
            'total' => $data->count(),
            'hadir' => 0,
            'terlambat' => 0,
            'alpha' => 0,
            'izin' => 0,
            'sakit' => 0,
            'cuti' => 0
        ];

        foreach ($data as $item) {
            $status = $item->status;
            if (isset($summary[$status])) {
                $summary[$status]++;
            }
        }

        return $summary;
    }

    public function generatePDF($reportData)
    {
        $pdf = DomPDF::loadView('admin.rekap-absensi.pdf', $reportData);

        $filename = 'rekap_absensi_' . date('Y-m-d_H-i-s') . '.pdf';

        return $pdf->download($filename);
    }

    public function generateExcel($reportData)
    {
        $filename = 'rekap_absensi_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        return Excel::download(new RekapAbsensiExport($reportData), $filename);
    }

    public function getPegawaiByUnit(Request $request)
    {
        $request->validate([
            'unit_kerja_id' => 'required|exists:unit_kerjas,id'
        ]);

        $unitKerja = UnitKerja::find($request->unit_kerja_id);
        
        if (!$unitKerja) {
            return response()->json([
                'success' => false,
                'message' => 'Unit kerja tidak ditemukan'
            ], 404);
        }

        $pegawais = Pegawai::where('kode_unit', $unitKerja->kode_unit)
            ->orderBy('nama')
            ->get(['id', 'nama', 'nik']);

        return response()->json([
            'success' => true,
            'data' => $pegawais
        ]);
    }
}
