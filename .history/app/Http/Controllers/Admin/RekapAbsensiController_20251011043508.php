<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Pegawai;
use App\Models\User;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapAbsensiExport;

class RekapAbsensiController extends Controller
{
    /**
     * Tampilkan halaman rekap absensi
     */
    public function index(Request $request)
    {
        // Data untuk filter dropdown
        $employees = Pegawai::orderBy('nama')->get();
        $unitKerjas = UnitKerja::aktif()->orderBy('nama_unit')->get();

        // Debug: Log data pegawai
        Log::info('Employees count: ' . $employees->count());
        foreach ($employees->take(5) as $emp) {
            Log::info('Employee: ' . $emp->nama . ' (NIK: ' . $emp->nik . ', ID: ' . $emp->id . ')');
        }

        // Status options
        $statusOptions = [
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'alpha' => 'Alpha',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'cuti' => 'Cuti'
        ];

        // Default periode (bulan ini)
        $defaultStart = Carbon::now()->startOfMonth()->format('Y-m-d');
        $defaultEnd = Carbon::now()->endOfMonth()->format('Y-m-d');

        return view('admin.rekap-absensi.index', compact(
            'employees',
            'unitKerjas',
            'statusOptions',
            'defaultStart',
            'defaultEnd'
        ));
    }

    /**
     * Generate rekap data berdasarkan filter - Per Pegawai
     */
    public function generateRekapPerPegawai(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'employee_id' => 'required|exists:pegawais,id',
            'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti',
            'format' => 'required|in:pdf,excel'
        ]);

        // Query dasar dengan eager loading
        $query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
            ->whereDate('tanggal', '>=', $request->tanggal_mulai)
            ->whereDate('tanggal', '<=', $request->tanggal_selesai)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        // Filter berdasarkan pegawai (required untuk per pegawai)
        $pegawai = Pegawai::find($request->employee_id);
        if ($pegawai) {
            $user = User::where('username', $pegawai->nik)->first();
            if ($user) {
                $query->where('user_id', $user->id);
                Log::info('Generate Rekap Per Pegawai - Filter pegawai: ' . $pegawai->nama . ' (NIK: ' . $pegawai->nik . ', User ID: ' . $user->id . ')');
            } else {
                $query->where('user_id', 0); // Tidak akan ada hasil
                Log::warning('Generate Rekap Per Pegawai - User tidak ditemukan untuk pegawai: ' . $pegawai->nama . ' (NIK: ' . $pegawai->nik . ')');
            }
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Debug: Tampilkan SQL query
        Log::info('Generate Rekap Per Pegawai - SQL Query: ' . $query->toSql());
        Log::info('Generate Rekap Per Pegawai - Query Bindings: ' . json_encode($query->getBindings()));

        // Ambil data
        $absensiData = $query->get();

        // Tambahkan jam kerja untuk setiap item
        $absensiData->each(function ($item) {
            $item->jamkerja = $item->jamkerja();
        });

        // Data untuk header laporan
        $reportData = [
            'data' => $absensiData,
            'periode' => [
                'mulai' => Carbon::parse($request->tanggal_mulai)->format('d F Y'),
                'selesai' => Carbon::parse($request->tanggal_selesai)->format('d F Y'),
                'mulai_raw' => $request->tanggal_mulai,
                'selesai_raw' => $request->tanggal_selesai
            ],
            'filter' => [
                'pegawai' => $pegawai,
                'unit_kerja' => null,
                'status' => $request->status,
                'type' => 'per_pegawai'
            ],
            'summary' => $this->calculateSummary($absensiData)
        ];

        // Generate berdasarkan format
        $format = $request->input('format');
        if ($format === 'pdf') {
            return $this->generatePDF($reportData);
        } else {
            return $this->generateExcel($reportData);
        }
    }

    /**
     * Generate rekap data berdasarkan filter - Per OPD/Unit Kerja
     */
    public function generateRekapPerOPD(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti',
            'format' => 'required|in:pdf,excel'
        ]);

        // Query dasar dengan eager loading
        $query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
            ->whereDate('tanggal', '>=', $request->tanggal_mulai)
            ->whereDate('tanggal', '<=', $request->tanggal_selesai)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        // Filter berdasarkan unit kerja (required untuk per OPD)
        $unitKerja = UnitKerja::find($request->unit_kerja_id);
        if ($unitKerja) {
            $pegawaiIds = Pegawai::where('kode_unit', $unitKerja->kode_unit)->pluck('nik');
            $userIds = User::whereIn('username', $pegawaiIds)->pluck('id');
            $query->whereIn('user_id', $userIds);
            Log::info('Generate Rekap Per OPD - Filter unit kerja: ' . $unitKerja->nama_unit . ' (Kode: ' . $unitKerja->kode_unit . ', User IDs: ' . $userIds->implode(',') . ')');
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Debug: Tampilkan SQL query
        Log::info('Generate Rekap Per OPD - SQL Query: ' . $query->toSql());
        Log::info('Generate Rekap Per OPD - Query Bindings: ' . json_encode($query->getBindings()));

        // Ambil data
        $absensiData = $query->get();

        // Tambahkan jam kerja untuk setiap item
        $absensiData->each(function ($item) {
            $item->jamkerja = $item->jamkerja();
        });

        // Data untuk header laporan
        $reportData = [
            'data' => $absensiData,
            'periode' => [
                'mulai' => Carbon::parse($request->tanggal_mulai)->format('d F Y'),
                'selesai' => Carbon::parse($request->tanggal_selesai)->format('d F Y'),
                'mulai_raw' => $request->tanggal_mulai,
                'selesai_raw' => $request->tanggal_selesai
            ],
            'filter' => [
                'pegawai' => null,
                'unit_kerja' => $unitKerja,
                'status' => $request->status,
                'type' => 'per_opd'
            ],
            'summary' => $this->calculateSummary($absensiData)
        ];

        // Generate berdasarkan format
        $format = $request->input('format');
        if ($format === 'pdf') {
            return $this->generatePDF($reportData);
        } else {
            return $this->generateExcel($reportData);
        }
    }

    /**
     * Generate PDF report
     */
    public function generatePDF($reportData)
    {
        $pdf = DomPDF::loadView('admin.rekap-absensi.pdf', $reportData);
        $pdf->setPaper('A4', 'landscape');

        $filename = 'Rekap_Absensi_' . $reportData['periode']['mulai_raw'] . '_sampai_' . $reportData['periode']['selesai_raw'] . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Generate Excel report
     */
    public function generateExcel($reportData)
    {
        $filename = 'Rekap_Absensi_' . $reportData['periode']['mulai_raw'] . '_sampai_' . $reportData['periode']['selesai_raw'] . '.xlsx';

        return Excel::download(new RekapAbsensiExport($reportData), $filename);
    }

    /**
     * Hitung summary data
     */
    public function calculateSummary($data)
    {
        // Handle paginator vs collection
        $collection = $data instanceof \Illuminate\Pagination\LengthAwarePaginator ? $data->getCollection() : $data;

        $summary = [
            'total_records' => $collection->count(),
            'hadir' => $collection->where('status', 'hadir')->count(),
            'terlambat' => $collection->where('status', 'terlambat')->count(),
            'alpha' => $collection->where('status', 'alpha')->count(),
            'izin' => $collection->where('status', 'izin')->count(),
            'sakit' => $collection->where('status', 'sakit')->count(),
            'cuti' => $collection->where('status', 'cuti')->count(),
            'total_pegawai' => $collection->pluck('user_id')->unique()->count(),
            'total_unit_kerja' => $collection->pluck('user.pegawai.kode_unit')->unique()->filter()->count()
        ];

        // Hitung total menit terlambat
        $totalLateMinutes = 0;
        foreach ($collection->where('status', 'terlambat') as $record) {
            if ($record->jam_masuk) {
                $jamkerja = $record->jamkerja();
                if ($jamkerja) {
                    $tanggalStr = $record->tanggal instanceof Carbon ? $record->tanggal->format('Y-m-d') : $record->tanggal;
                    $jamMasukJadwal = Carbon::parse($tanggalStr . ' ' . $jamkerja->jam_masuk);
                    $jamMasukAktual = Carbon::parse($tanggalStr . ' ' . $record->jam_masuk->format('H:i:s'));
                    $totalLateMinutes += $jamMasukAktual->diffInMinutes($jamMasukJadwal);
                }
            }
        }
        $summary['total_late_minutes'] = $totalLateMinutes;

        return $summary;
    }

    /**
     * Get data absensi untuk AJAX request - Per Pegawai
     */
    public function getAbsensiData(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'employee_id' => 'required|exists:pegawais,id',
            'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti'
        ]);

        // Query dasar dengan eager loading
        $query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
            ->whereDate('tanggal', '>=', $request->tanggal_mulai)
            ->whereDate('tanggal', '<=', $request->tanggal_selesai)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        // Filter berdasarkan pegawai
        $pegawai = Pegawai::find($request->employee_id);
        if ($pegawai) {
            $user = User::where('username', $pegawai->nik)->first();
            if ($user) {
                $query->where('user_id', $user->id);
                Log::info('AJAX Filter pegawai: ' . $pegawai->nama . ' (NIK: ' . $pegawai->nik . ', User ID: ' . $user->id . ')');
            } else {
                $query->where('user_id', 0);
                Log::warning('AJAX User tidak ditemukan untuk pegawai: ' . $pegawai->nama . ' (NIK: ' . $pegawai->nik . ')');
            }
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensiData = $query->get();

        // Return JSON response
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

    /**
     * Get data absensi untuk AJAX request - Per Unit Kerja
     */
    public function getAbsensiDataOPD(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti'
        ]);

        // Query dasar dengan eager loading
        $query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
            ->whereDate('tanggal', '>=', $request->tanggal_mulai)
            ->whereDate('tanggal', '<=', $request->tanggal_selesai)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        // Filter berdasarkan unit kerja
        $unitKerja = UnitKerja::find($request->unit_kerja_id);
        if ($unitKerja) {
            $pegawaiIds = Pegawai::where('kode_unit', $unitKerja->kode_unit)->pluck('nik');
            $userIds = User::whereIn('username', $pegawaiIds)->pluck('id');
            $query->whereIn('user_id', $userIds);
            Log::info('AJAX Filter unit kerja: ' . $unitKerja->nama_unit . ' (Kode: ' . $unitKerja->kode_unit . ', User IDs: ' . $userIds->implode(',') . ')');
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $absensiData = $query->get();

        // Return JSON response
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

    /**
     * Preview rekap data (tanpa download)
     */
    public function preview(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'employee_id' => 'nullable|exists:pegawais,id',
            'unit_kerja_id' => 'nullable|exists:unit_kerjas,id',
            'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti'
        ]);

        // Untuk AJAX request, tidak perlu validasi mutual exclusivity

        // Query dasar dengan eager loading
        $query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
            ->whereDate('tanggal', '>=', $request->tanggal_mulai)
            ->whereDate('tanggal', '<=', $request->tanggal_selesai)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        // Filter berdasarkan pegawai
        if ($request->filled('employee_id')) {
            $pegawai = Pegawai::find($request->employee_id);
            if ($pegawai) {
                $user = User::where('username', $pegawai->nik)->first();
                if ($user) {
                    $query->where('user_id', $user->id);
                    // Debug: Log untuk memastikan filter bekerja
                    Log::info('Filter pegawai: ' . $pegawai->nama . ' (NIK: ' . $pegawai->nik . ', User ID: ' . $user->id . ')');
                } else {
                    $query->where('user_id', 0);
                    Log::warning('User tidak ditemukan untuk pegawai: ' . $pegawai->nama . ' (NIK: ' . $pegawai->nik . ')');
                }
            }
        }

        // Filter berdasarkan unit kerja
        if ($request->filled('unit_kerja_id')) {
            $unitKerja = UnitKerja::find($request->unit_kerja_id);
            if ($unitKerja) {
                $pegawaiIds = Pegawai::where('kode_unit', $unitKerja->kode_unit)->pluck('nik');
                $userIds = User::whereIn('username', $pegawaiIds)->pluck('id');
                $query->whereIn('user_id', $userIds);
            }
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Debug: Tampilkan SQL query
        Log::info('SQL Query: ' . $query->toSql());
        Log::info('Query Bindings: ' . json_encode($query->getBindings()));

        // Ambil data dengan pagination
        $absensiData = $query->paginate(20);

        // Tambahkan jam kerja untuk setiap item
        $absensiData->each(function ($item) {
            $item->jamkerja = $item->jamkerja();
        });

        // Data untuk filter dropdown
        $employees = Pegawai::orderBy('nama')->get();
        $unitKerjas = UnitKerja::aktif()->orderBy('nama_unit')->get();

        $statusOptions = [
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'alpha' => 'Alpha',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'cuti' => 'Cuti'
        ];

        $summary = $this->calculateSummary($absensiData);

        return view('admin.rekap-absensi.preview', compact(
            'absensiData',
            'employees',
            'unitKerjas',
            'statusOptions',
            'summary'
        ));
    }
}
