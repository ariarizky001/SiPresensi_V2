<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Pegawai;
use App\Models\User;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        // Mulai dengan query dasar
        $query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        // Filter berdasarkan pegawai
        if ($request->filled('employee_id')) {
            $pegawai = Pegawai::find($request->employee_id);
            if ($pegawai) {
                $user = User::where('username', $pegawai->nik)->first();
                if ($user) {
                    $query->where('user_id', $user->id);
                } else {
                    $query->where('user_id', 0); // Tidak akan ada hasil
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

        // Filter berdasarkan rentang tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pagination dengan parameter filter
        $absensi = $query->paginate(15)->appends($request->query());

        // Tambahkan jam kerja untuk setiap item
        $absensi->each(function ($item) {
            $item->jamkerja = $item->jamkerja();
        });

        // Data untuk filter dropdown
        $employees = Pegawai::orderBy('nama')->get();
        $unitKerjas = UnitKerja::aktif()->orderBy('nama_unit')->get();
        
        // Status options
        $statusOptions = [
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'alpha' => 'Alpha',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'cuti' => 'Cuti'
        ];

        return view('admin.absensi.index', compact(
            'absensi', 
            'employees', 
            'unitKerjas', 
            'statusOptions'
        ));
    }

    /**
     * Tampilkan detail absensi + foto masuk & pulang
     */
    public function show($id)
    {
        $absensi = Absensi::with(['user', 'user.pegawai'])->findOrFail($id);

        // Pastikan path foto siap dipanggil lewat asset('storage/...')
        $fotoMasukPath = $absensi->foto_masuk
            ? asset('storage/' . $absensi->foto_masuk)
            : null;

        $fotoPulangPath = $absensi->foto_pulang
            ? asset('storage/' . $absensi->foto_pulang)
            : null;

        return view('admin.absensi.detail_absensi', compact('absensi', 'fotoMasukPath', 'fotoPulangPath'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:hadir,terlambat,alpha,izin',
            'keterangan' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $absensi = Absensi::findOrFail($id);

            if (in_array($request->status, ['hadir', 'terlambat'])) {
                $jamKerja = $absensi->jamkerja();
                if ($jamKerja && $absensi->jam_masuk) {
                    $tanggalStr = $absensi->tanggal instanceof Carbon ? $absensi->tanggal->format('Y-m-d') : $absensi->tanggal;
                    $batasJamMasuk = Carbon::parse($tanggalStr . ' ' . $jamKerja->jam_masuk)
                        ->addMinutes($jamKerja->toleransi ?? 0);

                    $statusSeharusnya = $absensi->jam_masuk->lte($batasJamMasuk) ? 'hadir' : 'terlambat';

                    if ($request->status !== $statusSeharusnya) {
                        return redirect()->back()->with('error',
                            'Status tidak dapat diubah ke ' . $request->status .
                            ' karena jam masuk menunjukkan status ' . $statusSeharusnya);
                    }
                }
            }

            $absensi->status = $request->status;
            $absensi->keterangan = $request->keterangan;
            $absensi->save();

            DB::commit();

            return redirect()->back()->with('success', 'Status absensi berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui status absensi');
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $absensi = Absensi::findOrFail($id);

            if ($absensi->foto_masuk) {
                $this->deleteFile($absensi->foto_masuk);
            }
            if ($absensi->foto_pulang) {
                $this->deleteFile($absensi->foto_pulang);
            }

            $absensi->delete();

            DB::commit();

            return redirect()->back()->with('success', 'Data absensi berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data absensi');
        }
    }

    private function deleteFile($path)
    {
        $fullPath = storage_path('app/public/' . $path);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
