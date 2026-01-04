<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('unitKerja')->get();
        return view('admin.pegawai.crud_index', compact('pegawai'));
    }

    public function create()
    {
        return view('admin.pegawai.create');
    }

    public function store(Request $request)
    {
        try {
            // 💡 Validasi input dinamis
            $rules = [
                'nama' => 'required|string|max:255',
                'jabatan' => 'required|string|max:255',
                'telepon' => 'required|string|max:20',
                'email' => 'required|email|unique:pegawais,email',
                'nik' => 'required|string',
                'kode_unit' => 'nullable|string|exists:unit_kerjas,kode_unit',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ];

            // ✔️ Tambahkan validasi role jika buat_akun dicentang
            if ($request->has('buat_akun')) {
                $rules['role'] = 'required|in:user,admin';
            }

            // Jalankan validasi dengan pesan kustom
            $messages = [
                'nama.required' => 'Nama pegawai wajib diisi',
                'jabatan.required' => 'Jabatan wajib diisi',
                'telepon.required' => 'Nomor telepon wajib diisi',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan',
                'nik.required' => 'NIK wajib diisi',
                'foto.image' => 'File harus berupa gambar',
                'foto.mimes' => 'Format foto harus jpeg, png, atau jpg',
                'foto.max' => 'Ukuran foto maksimal 2MB',
                'role.required' => 'Role wajib dipilih jika membuat akun',
                'role.in' => 'Role yang dipilih tidak valid'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', $validator->errors()->first());
            }

            // Cek NIK di tabel pegawai yang aktif (tidak dihapus)
            $existingPegawai = Pegawai::where('nik', $request->nik)->first();
            if ($existingPegawai) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'NIK sudah digunakan oleh pegawai lain');
            }

            // Simpan data pegawai
            $pegawai = new Pegawai();
            $pegawai->nama = $request->nama;
            $pegawai->jabatan = $request->jabatan;
            $pegawai->telepon = $request->telepon;
            $pegawai->email = $request->email;
            $pegawai->nik = $request->nik;
            $pegawai->kode_unit = $request->kode_unit;

            // Simpan foto jika ada
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();

                // Pastikan direktori ada
                $uploadPath = public_path('uploads/pegawai');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Pindahkan file
                $file->move($uploadPath, $filename);
                $pegawai->foto = $filename;
            }

            $pegawai->save();

            // Simpan data user jika buat akun dicentang
            if ($request->has('buat_akun')) {
                // Cek dulu apakah username sudah digunakan di user aktif
                $existingUser = User::where('username', $request->nik)->first();
                if ($existingUser) {
                    // Hapus data pegawai yang sudah terlanjur disimpan
                    $pegawai->delete();

                    return redirect()
                        ->back()
                        ->withInput()
                        ->with('error', 'NIK tidak bisa digunakan sebagai username karena sudah terdaftar di sistem');
                }

                $user = new User();
                $user->name = $request->user_nama ?? $request->nama;
                $user->username = $request->username ?? $request->nik;
                $user->email = $request->email;
                $user->password = Hash::make($request->password ?? $request->nik);
                $user->role = $request->role;
                $user->save();
            }

            return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
        }
    }

    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        try {
            $pegawai = Pegawai::findOrFail($id);

            // Validasi dengan pesan kustom
            $rules = [
                'nik' => 'required|string|unique:pegawais,nik,' . $pegawai->id,
                'nama' => 'required|string|max:100',
                'jabatan' => 'required|string|max:50',
                'telepon' => 'required|string|max:20',
                'email' => 'required|email|unique:pegawais,email,' . $pegawai->id,
                'kode_unit' => 'nullable|string|exists:unit_kerjas,kode_unit',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ];

            $messages = [
                'nama.required' => 'Nama pegawai wajib diisi',
                'jabatan.required' => 'Jabatan wajib diisi',
                'telepon.required' => 'Nomor telepon wajib diisi',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan oleh pegawai lain',
                'nik.required' => 'NIK wajib diisi',
                'nik.unique' => 'NIK sudah digunakan oleh pegawai lain',
                'foto.image' => 'File harus berupa gambar',
                'foto.mimes' => 'Format foto harus jpeg, png, atau jpg',
                'foto.max' => 'Ukuran foto maksimal 2MB'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', $validator->errors()->first());
            }

            // Update data pegawai
            $pegawai->nama = $request->nama;
            $pegawai->jabatan = $request->jabatan;
            $pegawai->telepon = $request->telepon;
            $pegawai->email = $request->email;
            $pegawai->nik = $request->nik;
            $pegawai->kode_unit = $request->kode_unit;

            // Update foto jika ada
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();

                // Pastikan direktori ada
                $uploadPath = public_path('uploads/pegawai');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Hapus foto lama jika ada
                if ($pegawai->foto) {
                    $oldPhotoPath = public_path('uploads/pegawai/' . $pegawai->foto);
                    if (file_exists($oldPhotoPath)) {
                        unlink($oldPhotoPath);
                    }
                }

                // Pindahkan file baru
                $file->move($uploadPath, $filename);
                $pegawai->foto = $filename;
            }

            $pegawai->save();

            // Update corresponding user record if exists
            $user = User::where('username', $pegawai->nik)->first();
            if ($user) {
                $user->update([
                    'name' => $pegawai->nama,
                    'email' => $pegawai->email
                ]);
            }

            return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengupdate data. Silakan coba lagi.');
        }
    }

    public function resetPassword($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $user = $pegawai->user; // Menggunakan relasi yang sudah kita buat

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan untuk pegawai ini. Tidak ada akun yang terhubung.');
        }

        // Reset password user ke NIK pegawai
        $user->password = Hash::make($pegawai->nik);
        $user->save();

        return redirect()->back()->with('success', 'Password untuk user ' . $user->name . ' berhasil di-reset ke NIK pegawai.');
    }

    public function destroy($id)
    {
        try {
            $pegawai = Pegawai::findOrFail($id);

            // Hapus foto jika ada
            if ($pegawai->foto && file_exists(public_path('uploads/pegawai/' . $pegawai->foto))) {
                unlink(public_path('uploads/pegawai/' . $pegawai->foto));
            }

            $pegawai->delete();

            return redirect()->route('pegawai.index')->with('success', 'Data pegawai dan akun terkait berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
        }
    }
}
