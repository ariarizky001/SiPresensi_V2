<?php

require_once 'vendor/autoload.php';

use App\Models\Cuti;
use App\Models\User;
use App\Services\AutoAbsensiService;
use Carbon\Carbon;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Cuti to Absensi Status Mapping\n";
echo "=====================================\n\n";

// Test mapping function
$autoAbsensiService = new AutoAbsensiService();

$testCases = [
    'Izin',
    'izin', 
    'Sakit',
    'sakit',
    'Cuti Tahunan',
    'Cuti Melahirkan',
    'Cuti Khusus',
    'cuti tahunan',
    'cuti melahirkan',
    'cuti khusus',
    'Izin Kerja',
    'Sakit Demam',
    'Cuti Liburan'
];

foreach ($testCases as $jenisPengajuan) {
    // Use reflection to access private method
    $reflection = new ReflectionClass($autoAbsensiService);
    $method = $reflection->getMethod('mapCutiStatusToAbsensiStatus');
    $method->setAccessible(true);
    
    $result = $method->invoke($autoAbsensiService, $jenisPengajuan);
    echo "Jenis: '{$jenisPengajuan}' -> Status: '{$result}'\n";
}

echo "\nTesting Complete!\n";
