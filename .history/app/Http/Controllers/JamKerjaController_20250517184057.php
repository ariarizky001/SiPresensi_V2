<?php

namespace App\Http\Controllers;

use App\Models\Jamkerja;
use Illuminate\Http\Request;

class JamKerjaController extends Controller
{
    // Menampilkan semua jam kerja
    public function index()
    {
        $jamkerja = Jamkerja::all();
        return view('admin.jamkerja.index', compact('jamkerja'));
    }

    // Menampilkan form tambah jam kerja
    public function create()
    {
        return view('admin.jamkerja.create');
    }

    // Menyimpan data jam kerja baru
    public function store(Request $request)
    {
        $request->validate([
            'hari' => 'required|string|max:20',
            'jam_masuk' => 'required',
            'jam_pulang' => 'required',
            'status' => 'required|string|max:10',
            'keterangan' => 'nullable|string',
        ]);

        JamKerja::create($request->all());

        return redirect()->route('jamkerja.index')->with('success', 'Data jam kerja berhasil ditambahkan.');
    }

    // Menampilkan form edit jam kerja
    public function edit($id)
    {
        $jamkerja = Jamkerja::findOrFail($id);
        return view('admin.jamkerja.edit', compact('jamkerja'));
    }

    // Memperbarui data jam kerja
    public function update(Request $request, $id)
    {
        $request->validate([
            'hari' => 'required|string|max:20',
            'jam_masuk' => 'required',
            'jam_pulang' => 'required',
            'status' => 'required|string|max:10',
            'keterangan' => 'nullable|string',
        ]);

        $jamkerja = Jamkerja::findOrFail($id);
        $jamkerja->update($request->all());

        return redirect()->route('jamkerja.index')->with('success', 'Data jam kerja berhasil diperbarui.');
    }

    // Menghapus data jam kerja
    public function destroy($id)
    {
        $jamkerja = Jamkerja::findOrFail($id);
        $jamkerja->delete();

        return redirect()->route('jamkerja.index')->with('success', 'Data jam kerja berhasil dihapus.');
    }
}
