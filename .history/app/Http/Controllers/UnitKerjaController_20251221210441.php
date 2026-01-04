<?php

namespace App\Http\Controllers;

use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UnitKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $unitKerja = UnitKerja::orderBy('kode_unit')->get();
        return view('admin.unitkerja.index', compact('unitKerja'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.unitkerja.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validasi input
            $rules = [
                'kode_unit' => 'required|string|max:20|unique:unit_kerjas,kode_unit',
                'nama_unit' => 'required|string|max:100',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:aktif,nonaktif'
            ];

            $messages = [
                'kode_unit.required' => 'Kode unit kerja wajib diisi',
                'kode_unit.unique' => 'Kode unit kerja sudah digunakan',
                'kode_unit.max' => 'Kode unit kerja maksimal 20 karakter',
                'nama_unit.required' => 'Nama unit kerja wajib diisi',
                'nama_unit.max' => 'Nama unit kerja maksimal 100 karakter',
                'status.required' => 'Status wajib dipilih',
                'status.in' => 'Status yang dipilih tidak valid'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', $validator->errors()->first());
            }

            // Simpan data unit kerja
            $unitKerja = new UnitKerja();
            $unitKerja->kode_unit = strtoupper($request->kode_unit);
            $unitKerja->nama_unit = $request->nama_unit;
            $unitKerja->deskripsi = $request->deskripsi;
            $unitKerja->status = $request->status;
            $unitKerja->save();

            return redirect()->route('unitkerja.index')->with('success', 'Data unit kerja berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $unitKerja = UnitKerja::with('pegawai')->findOrFail($id);
        return view('admin.unitkerja.show', compact('unitKerja'));
    }

    
    public function edit(string $id)
    {
        $unitKerja = UnitKerja::findOrFail($id);
        return view('admin.unitkerja.edit', compact('unitKerja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $unitKerja = UnitKerja::findOrFail($id);

            // Validasi input
            $rules = [
                'kode_unit' => 'required|string|max:20|unique:unit_kerjas,kode_unit,' . $unitKerja->id,
                'nama_unit' => 'required|string|max:100',
                'deskripsi' => 'nullable|string',
                'status' => 'required|in:aktif,nonaktif'
            ];

            $messages = [
                'kode_unit.required' => 'Kode unit kerja wajib diisi',
                'kode_unit.unique' => 'Kode unit kerja sudah digunakan',
                'kode_unit.max' => 'Kode unit kerja maksimal 20 karakter',
                'nama_unit.required' => 'Nama unit kerja wajib diisi',
                'nama_unit.max' => 'Nama unit kerja maksimal 100 karakter',
                'status.required' => 'Status wajib dipilih',
                'status.in' => 'Status yang dipilih tidak valid'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', $validator->errors()->first());
            }

            // Update data unit kerja
            $unitKerja->kode_unit = strtoupper($request->kode_unit);
            $unitKerja->nama_unit = $request->nama_unit;
            $unitKerja->deskripsi = $request->deskripsi;
            $unitKerja->status = $request->status;
            $unitKerja->save();

            return redirect()->route('unitkerja.index')->with('success', 'Data unit kerja berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengupdate data. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $unitKerja = UnitKerja::findOrFail($id);

            // Cek apakah ada pegawai yang menggunakan unit kerja ini
            if ($unitKerja->pegawai()->count() > 0) {
                return redirect()
                    ->back()
                    ->with('error', 'Unit kerja tidak dapat dihapus karena masih digunakan oleh pegawai');
            }

            $unitKerja->delete();

            return redirect()->route('unitkerja.index')->with('success', 'Data unit kerja berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
        }
    }
}
