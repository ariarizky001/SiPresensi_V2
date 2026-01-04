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
        $query = Absensi::with(['user', 'user.pegawai'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc');

        if ($request->has('employee_id') && $request->employee_id != '') {
            $pegawai = Pegawai::find($request->employee_id);
            if ($pegawai) {
                $user = User::where('username', $pegawai->nik)->first();
                if ($user) {
                    $query->where('user_id', $user->id);
                } else {
                    $query->where('user_id', 0);
                }
            }
        }

        $absensi = $query->paginate(10);
        $absensi->each(function ($item) {
            $item->jamkerja = $item->jamkerja();
        });

        $employees = Pegawai::orderBy('nama')->get();

        return view('admin.absensi.index', compact('absensi', 'employees'));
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
                    $batasJamMasuk = Carbon::parse($absensi->tanggal->format('Y-m-d') . ' ' . $jamKerja->jam_masuk)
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
