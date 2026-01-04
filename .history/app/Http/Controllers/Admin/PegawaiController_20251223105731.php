<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::with('unitKerja')->paginate(10);
        $unitKerjas = UnitKerja::all();
        return view('admin.pegawai.index', compact('pegawais', 'unitKerjas'));
    }

    public function showAccessDetail($id)
    {
        try {
            $pegawai = Pegawai::with(['user', 'unitKerja'])->findOrFail($id);
            $user = $pegawai->user;

            // Get active tokens for the user
            $activeTokens = collect();
            if ($user) {
                $activeTokens = \Laravel\Sanctum\PersonalAccessToken::where('tokenable_id', $user->id)
                    ->where('tokenable_type', 'App\Models\User')
                    ->where(function($query) {
                        $query->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                    })
                    ->get();
            }

            return view('admin.pegawai.access_detail', compact('pegawai', 'user', 'activeTokens'));
        } catch (\Exception $e) {
            return redirect()->route('admin.akses-akun-pegawai.index')
                ->with('error', 'Pegawai tidak ditemukan.');
        }
    }

    public function resetDevice($id)
    {
        try {
            $pegawai = Pegawai::with('user')->findOrFail($id);
            $user = $pegawai->user;

            if (!$user) {
                return redirect()->route('admin.akses-akun-pegawai.detail', $id)
                    ->with('error', 'User tidak ditemukan.');
            }

            // Delete all active tokens
            \Laravel\Sanctum\PersonalAccessToken::where('tokenable_id', $user->id)
                ->where('tokenable_type', 'App\Models\User')
                ->delete();

            // Reset device binding
            $user->update([
                'imei_device' => null,
                'is_locked' => false
            ]);

            return redirect()->route('admin.akses-akun-pegawai.detail', $id)
                ->with('success', 'Device binding berhasil direset. Semua token aktif telah dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.akses-akun-pegawai.detail', $id)
                ->with('error', 'Gagal mereset device binding: ' . $e->getMessage());
        }
    }
}
