<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Pegawai;

echo "Testing Access Detail Route\n";
echo "==========================\n\n";

try {
    // Test if pegawai with ID 16 exists
    $pegawai = Pegawai::with(['user', 'unitKerja'])->find(16);
    
    if ($pegawai) {
        echo "Pegawai found:\n";
        echo "ID: {$pegawai->id}\n";
        echo "NIK: {$pegawai->nik}\n";
        echo "Nama: {$pegawai->nama}\n";
        echo "Unit Kerja: " . ($pegawai->unitKerja ? $pegawai->unitKerja->nama_unit : 'Tidak ada') . "\n";
        echo "User: " . ($pegawai->user ? $pegawai->user->name : 'Tidak ada') . "\n";
        echo "\n✅ Pegawai data is valid for view\n";
    } else {
        echo "❌ Pegawai with ID 16 not found\n";
    }
    
    // Test route
    $route = route('admin.akses-akun-pegawai.detail', 16);
    echo "Route URL: {$route}\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\nTest Complete!\n";
