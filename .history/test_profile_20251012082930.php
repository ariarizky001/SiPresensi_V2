<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use App\Models\Pegawai;
use App\Models\UnitKerja;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Profile API Response...\n";

// Test user with pegawai and unit kerja
$user = User::whereHas('pegawai')->with(['pegawai.unitKerja'])->first();

if (!$user) {
    echo "No user with pegawai found, trying any user...\n";
    $user = User::with(['pegawai.unitKerja'])->first();
}

if ($user) {
    echo "User found: " . $user->name . "\n";
    
    if ($user->pegawai) {
        echo "Pegawai: " . $user->pegawai->nama . "\n";
        
        if ($user->pegawai->unitKerja) {
            echo "Unit Kerja: " . $user->pegawai->unitKerja->nama_unit . "\n";
            echo "Kode Unit: " . $user->pegawai->unitKerja->kode_unit . "\n";
            echo "Status: " . $user->pegawai->unitKerja->status . "\n";
        } else {
            echo "No unit kerja found\n";
        }
    } else {
        echo "No pegawai found\n";
    }
    
    // Simulate API response
    $profileData = [
        'id' => $user->id,
        'name' => $user->pegawai ? ($user->pegawai->nama ?? '') : ($user->name ?? ''),
        'email' => $user->email ?? '',
        'username' => $user->username ?? '',
        'role' => $user->role ?? 'user',
        'is_locked' => $user->is_locked ?? false,
        'imei_device' => $user->imei_device ?? '',
        'last_login' => $user->last_login ? $user->last_login->toISOString() : null,
        'pegawai_data' => $user->pegawai ? [
            'nik' => $user->pegawai->nik ?? '',
            'jabatan' => $user->pegawai->jabatan ?? '',
            'telepon' => $user->pegawai->telepon ?? '',
            'foto' => $user->pegawai->foto ?? '',
            'unit_kerja' => $user->pegawai->unitKerja ? [
                'kode_unit' => $user->pegawai->unitKerja->kode_unit ?? '',
                'nama_unit' => $user->pegawai->unitKerja->nama_unit ?? '',
                'status' => $user->pegawai->unitKerja->status ?? ''
            ] : null
        ] : null
    ];
    
    echo "\nAPI Response:\n";
    echo json_encode($profileData, JSON_PRETTY_PRINT);
    
} else {
    echo "No user found\n";
}
