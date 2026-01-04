<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Absensi;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard admin.
     */
    public function index()
    {
        $today = Carbon::today();

        $totalPegawai = Pegawai::count();

        // Hitung pegawai yang hadir tepat waktu
        $pegawaiHadirTepatWaktu = Absensi::whereDate('tanggal', $today)
            ->where('status', 'hadir')
            ->distinct('user_id')
            ->count();

        // Hitung pegawai yang terlambat
        $pegawaiTerlambat = Absensi::whereDate('tanggal', $today)
            ->where('status', 'terlambat')
            ->distinct('user_id')
            ->count();

        // Total pegawai yang sudah absen (hadir + terlambat)
        $totalHadir = $pegawaiHadirTepatWaktu + $pegawaiTerlambat;

        // Hitung pegawai yang belum absen
        $pegawaiBelumAbsen = $totalPegawai - $totalHadir;

        return view('admin.index', compact(
            'totalPegawai',
            'pegawaiHadirTepatWaktu',
            'pegawaiTerlambat',
            'totalHadir',
            'pegawaiBelumAbsen'
        ));
    }

    /**
     * Menyediakan data statistik untuk dashboard (digunakan oleh AJAX).
     */
    public function getDashboardStats()
    {
        $today = Carbon::today();

        $totalPegawai = Pegawai::count();

        // Hitung pegawai yang hadir tepat waktu
        $pegawaiHadirTepatWaktu = Absensi::whereDate('tanggal', $today)
            ->where('status', 'hadir')
            ->distinct('user_id')
            ->count();

        // Hitung pegawai yang terlambat
        $pegawaiTerlambat = Absensi::whereDate('tanggal', $today)
            ->where('status', 'terlambat')
            ->distinct('user_id')
            ->count();

        // Total pegawai yang sudah absen (hadir + terlambat)
        $totalHadir = $pegawaiHadirTepatWaktu + $pegawaiTerlambat;

        // Hitung pegawai yang belum absen
        $pegawaiBelumAbsen = $totalPegawai - $totalHadir;

        // Hitung persentase
        $persenHadir = $totalPegawai > 0 ? round(($pegawaiHadirTepatWaktu / $totalPegawai) * 100, 1) : 0;
        $persenTerlambat = $totalPegawai > 0 ? round(($pegawaiTerlambat / $totalPegawai) * 100, 1) : 0;
        $persenBelumAbsen = $totalPegawai > 0 ? round(($pegawaiBelumAbsen / $totalPegawai) * 100, 1) : 0;

        return response()->json([
            'totalPegawai' => $totalPegawai,
            'pegawaiHadirTepatWaktu' => $pegawaiHadirTepatWaktu,
            'pegawaiTerlambat' => $pegawaiTerlambat,
            'totalHadir' => $totalHadir,
            'pegawaiBelumAbsen' => $pegawaiBelumAbsen,
            'persentase' => [
                'hadir' => $persenHadir,
                'terlambat' => $persenTerlambat,
                'belumAbsen' => $persenBelumAbsen
            ]
        ]);
    }
}
