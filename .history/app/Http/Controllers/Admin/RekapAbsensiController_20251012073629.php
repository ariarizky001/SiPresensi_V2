<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class RekapAbsensiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::with('unitKerja')->get();
        $unitKerjas = UnitKerja::all();
        
        return view('admin.rekap-absensi.index', compact('pegawais', 'unitKerjas'));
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
