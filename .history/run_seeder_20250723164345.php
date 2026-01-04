<?php

// Load autoloader
require __DIR__ . '/vendor/autoload.php';

// Load environment variables
$app = require_once __DIR__ . '/bootstrap/app.php';

// Get the kernel
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Run the seeder
$seeder = new Database\Seeders\CutiWithFileSeeder();
try {
    echo "Menjalankan CutiWithFileSeeder...\n";
    $seeder->run();
    echo "Seeder berhasil dijalankan!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
