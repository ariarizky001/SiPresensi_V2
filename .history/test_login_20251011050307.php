<?php

/**
 * Script untuk testing endpoint login dengan device IMEI
 * Jalankan dengan: php test_login.php
 */

// Konfigurasi
$baseUrl = 'http://localhost:8000/api';
$testUser = [
    'email' => 'admin@example.com',
    'password' => 'password123'
];

$deviceImeis = [
    'device1' => '123456789012345',
    'device2' => '987654321098765'
];

echo "=== TESTING LOGIN ENDPOINT DENGAN DEVICE IMEI ===\n\n";

// Fungsi untuk membuat HTTP request
function makeRequest($url, $data, $headers = []) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge([
        'Content-Type: application/json',
        'Accept: application/json'
    ], $headers));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'status' => $httpCode,
        'body' => json_decode($response, true)
    ];
}

// Test Case 1: Login pertama kali dengan device baru
echo "TEST CASE 1: Login pertama kali dengan device baru\n";
echo "Device IMEI: {$deviceImeis['device1']}\n";

$response1 = makeRequest("$baseUrl/login", [
    'email' => $testUser['email'],
    'password' => $testUser['password'],
    'device_imei' => $deviceImeis['device1']
]);

echo "Status: {$response1['status']}\n";
echo "Response: " . json_encode($response1['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Simpan token untuk test selanjutnya
$accessToken = $response1['body']['access_token'] ?? null;

// Test Case 2: Login dengan device yang sama
echo "TEST CASE 2: Login dengan device yang sama\n";
echo "Device IMEI: {$deviceImeis['device1']}\n";

$response2 = makeRequest("$baseUrl/login", [
    'email' => $testUser['email'],
    'password' => $testUser['password'],
    'device_imei' => $deviceImeis['device1']
]);

echo "Status: {$response2['status']}\n";
echo "Response: " . json_encode($response2['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Test Case 3: Login dengan device berbeda (harus ditolak)
echo "TEST CASE 3: Login dengan device berbeda (harus ditolak)\n";
echo "Device IMEI: {$deviceImeis['device2']}\n";

$response3 = makeRequest("$baseUrl/login", [
    'email' => $testUser['email'],
    'password' => $testUser['password'],
    'device_imei' => $deviceImeis['device2']
]);

echo "Status: {$response3['status']}\n";
echo "Response: " . json_encode($response3['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Test Case 4: Login dengan email salah
echo "TEST CASE 4: Login dengan email salah\n";

$response4 = makeRequest("$baseUrl/login", [
    'email' => 'wrong@example.com',
    'password' => $testUser['password'],
    'device_imei' => $deviceImeis['device1']
]);

echo "Status: {$response4['status']}\n";
echo "Response: " . json_encode($response4['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Test Case 5: Login dengan password salah
echo "TEST CASE 5: Login dengan password salah\n";

$response5 = makeRequest("$baseUrl/login", [
    'email' => $testUser['email'],
    'password' => 'wrongpassword',
    'device_imei' => $deviceImeis['device1']
]);

echo "Status: {$response5['status']}\n";
echo "Response: " . json_encode($response5['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Test Case 6: Login tanpa device_imei
echo "TEST CASE 6: Login tanpa device_imei\n";

$response6 = makeRequest("$baseUrl/login", [
    'email' => $testUser['email'],
    'password' => $testUser['password']
]);

echo "Status: {$response6['status']}\n";
echo "Response: " . json_encode($response6['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Test Case 7: Reset device (jika ada token)
if ($accessToken) {
    echo "TEST CASE 7: Reset device binding\n";
    
    $response7 = makeRequest("$baseUrl/reset-device", [
        'user_id' => 1 // Ganti dengan user ID yang valid
    ], [
        "Authorization: Bearer $accessToken"
    ]);
    
    echo "Status: {$response7['status']}\n";
    echo "Response: " . json_encode($response7['body'], JSON_PRETTY_PRINT) . "\n";
    echo "---\n\n";
}

echo "=== TESTING SELESAI ===\n";

// Summary
echo "\nSUMMARY:\n";
echo "- Test Case 1 (Login pertama): " . ($response1['status'] == 200 ? "PASS" : "FAIL") . "\n";
echo "- Test Case 2 (Device sama): " . ($response2['status'] == 200 ? "PASS" : "FAIL") . "\n";
echo "- Test Case 3 (Device berbeda): " . ($response3['status'] == 403 ? "PASS" : "FAIL") . "\n";
echo "- Test Case 4 (Email salah): " . ($response4['status'] == 404 ? "PASS" : "FAIL") . "\n";
echo "- Test Case 5 (Password salah): " . ($response5['status'] == 401 ? "PASS" : "FAIL") . "\n";
echo "- Test Case 6 (Tanpa device_imei): " . ($response6['status'] == 422 ? "PASS" : "FAIL") . "\n";

if ($accessToken) {
    echo "- Test Case 7 (Reset device): " . ($response7['status'] == 200 ? "PASS" : "FAIL") . "\n";
}

echo "\nSemua test case harus menunjukkan status PASS untuk endpoint berfungsi dengan benar.\n";
