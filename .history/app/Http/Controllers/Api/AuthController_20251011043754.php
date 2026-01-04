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
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'device_imei' => 'required|string|min:10',
        ]);

        // Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak ditemukan'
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

        // Buat token dengan Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'role' => $user->role,
                'is_locked' => $user->is_locked,
                'last_login' => $user->last_login
            ]
        ]);
    }
    
    public function logout(Request $request)
    {
        // Revoke the current token
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    }
}
