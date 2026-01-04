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
        $totalPegawai = Pegawai::count();
        $pegawaiMasukHariIni = Absensi::whereDate('tanggal', Carbon::today())->distinct('user_id')->count();

        return view('admin.index', compact('totalPegawai', 'pegawaiMasukHariIni'));
    }

    /**
     * Menyediakan data statistik untuk dashboard (digunakan oleh AJAX).
     */
    public function getDashboardStats()
    {
        $totalPegawai = Pegawai::count();
        $pegawaiMasukHariIni = Absensi::whereDate('tanggal', Carbon::today())->distinct('user_id')->count();
        $pegawaiBelumMasuk = $totalPegawai - $pegawaiMasukHariIni;

        return response()->json([
            'totalPegawai' => $totalPegawai,
            'pegawaiMasukHariIni' => $pegawaiMasukHariIni,
            'pegawaiBelumMasuk' => $pegawaiBelumMasuk,
        ]);
    }
}
