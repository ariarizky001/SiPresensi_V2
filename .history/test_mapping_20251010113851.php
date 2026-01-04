<?php

require_once 'vendor/autoload.php';

use App\Services\AutoAbsensiService;

$service = new AutoAbsensiService();
$reflection = new ReflectionClass($service);
$method = $reflection->getMethod('mapCutiStatusToAbsensiStatus');
$method->setAccessible(true);

echo "Testing status mapping:\n";
echo "Izin -> " . $method->invoke($service, 'Izin') . "\n";
echo "izin -> " . $method->invoke($service, 'izin') . "\n";
echo "Sakit -> " . $method->invoke($service, 'Sakit') . "\n";
echo "sakit -> " . $method->invoke($service, 'sakit') . "\n";
echo "Cuti Tahunan -> " . $method->invoke($service, 'Cuti Tahunan') . "\n";
echo "cuti tahunan -> " . $method->invoke($service, 'cuti tahunan') . "\n";
echo "Izin Khusus -> " . $method->invoke($service, 'Izin Khusus') . "\n";
echo "Cuti Melahirkan -> " . $method->invoke($service, 'Cuti Melahirkan') . "\n";
echo "Unknown Type -> " . $method->invoke($service, 'Unknown Type') . "\n";
