<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ProfileController extends Controller
{
    /**
     * Get authenticated user profile
     */
    public function getProfile()
    {
        /** @var User $user */
        $user = Auth::user();

        // Get pegawai data with unit kerja if exists
        $pegawai = $user->pegawai()->with('unitKerja')->first();

        $profileData = [
            'id' => $user->id,
            'name' => $pegawai ? ($pegawai->nama ?? '') : ($user->name ?? ''), // Use pegawai name if available
            'email' => $user->email ?? '',
            'username' => $user->username ?? '',
            'role' => $user->role ?? 'user',
            'is_locked' => $user->is_locked ?? false,
            'imei_device' => $user->imei_device ?? '',
            'last_login' => $user->last_login ? Carbon::parse($user->last_login)->toISOString() : null,
            'pegawai_data' => $pegawai ? [
                'nik' => $pegawai->nik ?? '',
                'jabatan' => $pegawai->jabatan ?? '',
                'telepon' => $pegawai->telepon ?? '',
                'foto' => $pegawai->foto ?? '',
                'unit_kerja' => $pegawai->unitKerja ? [
                    'kode_unit' => $pegawai->unitKerja->kode_unit ?? '',
                    'nama_unit' => $pegawai->unitKerja->nama_unit ?? '',
                    'status' => $pegawai->unitKerja->status ?? ''
                ] : null
            ] : null
        ];

        return response()->json([
            'message' => 'Berhasil mengambil data profil',
            'data' => $profileData
        ]);
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . Auth::id(),
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        /** @var User $user */
        $user = Auth::user();

        // Prepare update data
        $updateData = [];
        if ($request->has('name')) {
            $updateData['name'] = $request->name;
        }
        if ($request->has('email')) {
            $updateData['email'] = $request->email;
        }

        // Update user
        if (!empty($updateData)) {
            $user->update($updateData);
        }

        // Update pegawai data if exists (using NIK relationship)
        $pegawai = $user->pegawai;
        if ($pegawai && !empty($updateData)) {
            $pegawaiUpdateData = [];
            if (isset($updateData['name'])) {
                $pegawaiUpdateData['nama'] = $updateData['name'];
            }
            if (isset($updateData['email'])) {
                $pegawaiUpdateData['email'] = $updateData['email'];
            }

            if (!empty($pegawaiUpdateData)) {
                $pegawai->update($pegawaiUpdateData);
            }
        }

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'data' => $user->fresh()
        ]);
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|different:current_password',
            'confirm_password' => 'required|string|same:new_password',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        /** @var User $user */
        $user = Auth::user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Kata sandi saat ini salah'], 401);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'message' => 'Kata sandi berhasil diperbarui',
        ]);
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request)
    {
        // Revoke the token that was used to authenticate the current request
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Berhasil logout',
        ]);
    }
}
