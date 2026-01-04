<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = Lokasi::all();
        return view('admin.lokasi.index', compact('lokasi'));
    }

    public function create()
    {
        return view('admin.lokasi.create');
    }

    public function store(Request $request)
    {
        try {
            $validator = \Validator::make($request->all(), [
                'kota' => 'required|string|max:255',
                'alamat' => 'required|string',
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
                'digunakan' => 'required|boolean',
            ], [
                'latitude.numeric' => 'Format latitude tidak valid. Gunakan format angka desimal (contoh: -6.175110)',
                'longitude.numeric' => 'Format longitude tidak valid. Gunakan format angka desimal (contoh: 106.827153)',
            ]);

            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', $validator->errors()->first());
            }

            Lokasi::create($request->all());

            return redirect()->route('lokasi.index')->with('success', 'Data lokasi berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
        }
    }

    public function edit($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        return view('admin.lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, $id)
    {
        try {
            $lokasi = Lokasi::findOrFail($id);

            $validator = \Validator::make($request->all(), [
                'kota' => 'required|string|max:255',
                'alamat' => 'required|string',
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
                'digunakan' => 'required|boolean',
            ], [
                'latitude.numeric' => 'Format latitude tidak valid. Gunakan format angka desimal (contoh: -6.175110)',
                'longitude.numeric' => 'Format longitude tidak valid. Gunakan format angka desimal (contoh: 106.827153)',
            ]);

            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', $validator->errors()->first());
            }

            $lokasi->update($request->all());

            return redirect()->route('lokasi.index')->with('success', 'Data lokasi berhasil diupdate.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengupdate data. Silakan coba lagi.');
        }
    }

    public function destroy($id)
    {
        Lokasi::destroy($id);
        return redirect()->route('lokasi.index')->with('success', 'Data lokasi berhasil dihapus.');
    }
}
