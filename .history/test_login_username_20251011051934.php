<?php

/**
 * Script untuk testing endpoint login dengan username/NIK
 * Jalankan dengan: php test_login_username.php
 */

// Konfigurasi
$baseUrl = 'http://localhost:8000/api';
$testData = [
    'email' => 'admin@example.com',
    'username' => '3313092203040003',
    'password' => 'password123'
];

$deviceImeis = [
    'device1' => '123456789012345',
    'device2' => '987654321098765'
];

echo "=== TESTING LOGIN ENDPOINT DENGAN USERNAME/NIK ===\n\n";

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

// Test Case 1: Login dengan email
echo "TEST CASE 1: Login dengan email\n";
echo "Email: {$testData['email']}\n";

$response1 = makeRequest("$baseUrl/login", [
    'email' => $testData['email'],
    'password' => $testData['password'],
    'device_imei' => $deviceImeis['device1']
]);

echo "Status: {$response1['status']}\n";
echo "Response: " . json_encode($response1['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Test Case 2: Login dengan username/NIK
echo "TEST CASE 2: Login dengan username/NIK\n";
echo "Username: {$testData['username']}\n";

$response2 = makeRequest("$baseUrl/login", [
    'username' => $testData['username'],
    'password' => $testData['password'],
    'device_imei' => $deviceImeis['device1']
]);

echo "Status: {$response2['status']}\n";
echo "Response: " . json_encode($response2['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Test Case 3: Login tanpa email dan username
echo "TEST CASE 3: Login tanpa email dan username\n";

$response3 = makeRequest("$baseUrl/login", [
    'password' => $testData['password'],
    'device_imei' => $deviceImeis['device1']
]);

echo "Status: {$response3['status']}\n";
echo "Response: " . json_encode($response3['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Test Case 4: Login dengan email dan username (duplikat)
echo "TEST CASE 4: Login dengan email dan username (duplikat)\n";

$response4 = makeRequest("$baseUrl/login", [
    'email' => $testData['email'],
    'username' => $testData['username'],
    'password' => $testData['password'],
    'device_imei' => $deviceImeis['device1']
]);

echo "Status: {$response4['status']}\n";
echo "Response: " . json_encode($response4['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

// Test Case 5: Login dengan username yang tidak ada
echo "TEST CASE 5: Login dengan username yang tidak ada\n";

$response5 = makeRequest("$baseUrl/login", [
    'username' => '9999999999999999',
    'password' => $testData['password'],
    'device_imei' => $deviceImeis['device1']
]);

echo "Status: {$response5['status']}\n";
echo "Response: " . json_encode($response5['body'], JSON_PRETTY_PRINT) . "\n";
echo "---\n\n";

echo "=== TESTING SELESAI ===\n";

// Summary
echo "\nSUMMARY:\n";
echo "- Test Case 1 (Login dengan email): " . ($response1['status'] == 200 ? "PASS" : "FAIL") . "\n";
echo "- Test Case 2 (Login dengan username): " . ($response2['status'] == 200 ? "PASS" : "FAIL") . "\n";
echo "- Test Case 3 (Tanpa email/username): " . ($response3['status'] == 422 ? "PASS" : "FAIL") . "\n";
echo "- Test Case 4 (Email + username): " . ($response4['status'] == 200 ? "PASS" : "FAIL") . "\n";
echo "- Test Case 5 (Username tidak ada): " . ($response5['status'] == 404 ? "PASS" : "FAIL") . "\n";

echo "\nExpected Results:\n";
echo "- Test 1: Status 200, login berhasil dengan email\n";
echo "- Test 2: Status 200, login berhasil dengan username/NIK\n";
echo "- Test 3: Status 422, validation error\n";
echo "- Test 4: Status 200, login berhasil (prioritas email)\n";
echo "- Test 5: Status 404, username tidak ditemukan\n";

echo "\nSemua test case harus menunjukkan status PASS untuk endpoint berfungsi dengan benar.\n";
