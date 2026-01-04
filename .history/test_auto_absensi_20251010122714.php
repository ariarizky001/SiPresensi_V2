<?php

require_once 'vendor/autoload.php';

use App\Models\Cuti;
use App\Models\Absensi;
use App\Services\AutoAbsensiService;

// Test auto absensi creation
$cuti = new Cuti([
    'user_id' => 1,
    'jenis_pengajuan' => 'Izin',
    'tanggal_pengajuan' => '2025-01-15',
    'tanggal_mulai' => '2025-01-15',
    'tanggal_selesai' => '2025-01-15',
    'jumlah_hari' => 1,
    'keterangan' => 'Test izin',
    'status' => 'disetujui'
]);

$service = new AutoAbsensiService();
$result = $service->generateAbsensiForCuti($cuti);
echo 'Auto absensi generation result: ' . ($result ? 'SUCCESS' : 'FAILED') . "\n";

// Check created absensi
$absensi = Absensi::where('user_id', 1)->whereDate('tanggal', '2025-01-15')->first();
if ($absensi) {
    echo 'Created absensi status: ' . $absensi->status . "\n";
    echo 'Created absensi keterangan: ' . $absensi->keterangan . "\n";
} else {
    echo 'No absensi found' . "\n";
}
