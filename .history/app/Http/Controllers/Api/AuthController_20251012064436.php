<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validasi fleksibel untuk field username atau email
        $request->validate([
            'username' => 'required_without:email|string',
            'email' => 'required_without:username|string',
            'password' => 'required|string',
            'device_imei' => 'required|string|min:10',
        ]);

        // Ambil nilai identifier (username atau email)
        $identifier = $request->username ?? $request->email;

        // Cari user berdasarkan email atau username (NIK)
        $user = User::where('email', $identifier)
                   ->orWhere('username', $identifier)
                   ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau email tidak ditemukan'
            ], 404);
        }

        // Validasi password
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password salah'
            ], 401);
        }

        // Validasi device binding
        if ($user->is_locked && $user->imei_device) {
            if ($user->imei_device !== $request->device_imei) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun ini sudah digunakan di perangkat lain.'
                ], 403);
            }
        }

        // Jika belum ada device yang terikat, simpan device IMEI dan lock akun
        if (!$user->is_locked || !$user->imei_device) {
            $user->update([
                'imei_device' => $request->device_imei,
                'is_locked' => true,
                'last_login' => Carbon::now()
            ]);
        } else {
            // Update last login saja jika device cocok
            $user->update([
                'last_login' => Carbon::now()
            ]);
        }

        // Hapus semua token lama user untuk mencegah penumpukan
        $user->tokens()->delete();
        
        // Buat token baru dengan Sanctum (expires in 7 days)
        $token = $user->createToken('auth_token', ['*'], now()->addDays(7))->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name ?? '',
                'email' => $user->email ?? '',
                'username' => $user->username ?? '',
                'role' => $user->role ?? 'user',
                'is_locked' => $user->is_locked ?? false,
                'last_login' => $user->last_login ? Carbon::parse($user->last_login)->toISOString() : null,
                'imei_device' => $user->imei_device ?? ''
            ]
        ]);
    }

    public function logout(Request $request)
    {
        // Revoke the current token
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
        ]);
    }

    /**
     * Reset device binding untuk admin
     * Hanya admin yang bisa mengakses endpoint ini
     */
    public function resetDevice(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Pastikan hanya admin yang bisa mengakses
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya admin yang dapat menggunakan fitur ini.'
            ], 403);
        }

        $user = User::find($request->user_id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // Reset device binding
        $user->update([
            'imei_device' => null,
            'is_locked' => false,
            'last_login' => null
        ]);

        // Revoke semua token user tersebut
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Device binding berhasil direset. User dapat login dari perangkat baru.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name ?? '',
                'email' => $user->email ?? '',
                'username' => $user->username ?? '',
                'role' => $user->role ?? 'user',
                'is_locked' => $user->is_locked ?? false,
                'imei_device' => $user->imei_device ?? ''
            ]
        ]);
    }
}
