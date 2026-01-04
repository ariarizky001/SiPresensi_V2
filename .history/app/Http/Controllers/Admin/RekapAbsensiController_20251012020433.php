<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RekapAbsensiController extends Controller
{
    public function index()
    {
        return view('admin.rekap-absensi');
    }

    public function generateRekapPerPegawai(Request $request)
    {
        // Implementation for generating rekap per pegawai
    }

    public function generateRekapPerOPD(Request $request)
    {
        // Implementation for generating rekap per OPD
    }

    public function getAbsensiData(Request $request)
    {
        // Implementation for getting absensi data
    }

    public function getAbsensiDataOPD(Request $request)
    {
        // Implementation for getting absensi data OPD
    }

    public function preview(Request $request)
    {
        // Implementation for preview
    }
}
