#!/bin/bash

# Script untuk testing endpoint login dengan device IMEI
# Jalankan dengan: bash test_login.sh

BASE_URL="http://localhost:8000/api"
EMAIL="admin@example.com"
PASSWORD="password123"
DEVICE_IMEI_1="123456789012345"
DEVICE_IMEI_2="987654321098765"

echo "=== TESTING LOGIN ENDPOINT DENGAN DEVICE IMEI ==="
echo ""

# Fungsi untuk membuat request dan menampilkan hasil
make_request() {
    local test_name="$1"
    local data="$2"
    
    echo "TEST: $test_name"
    echo "Data: $data"
    echo "Response:"
    
    curl -s -X POST "$BASE_URL/login" \
        -H "Content-Type: application/json" \
        -H "Accept: application/json" \
        -d "$data" | jq '.'
    
    echo ""
    echo "---"
    echo ""
}

# Test Case 1: Login pertama kali dengan device baru
make_request "Login pertama kali dengan device baru" "{
    \"email\": \"$EMAIL\",
    \"password\": \"$PASSWORD\",
    \"device_imei\": \"$DEVICE_IMEI_1\"
}"

# Test Case 2: Login dengan device yang sama
make_request "Login dengan device yang sama" "{
    \"email\": \"$EMAIL\",
    \"password\": \"$PASSWORD\",
    \"device_imei\": \"$DEVICE_IMEI_1\"
}"

# Test Case 3: Login dengan device berbeda (harus ditolak)
make_request "Login dengan device berbeda (harus ditolak)" "{
    \"email\": \"$EMAIL\",
    \"password\": \"$PASSWORD\",
    \"device_imei\": \"$DEVICE_IMEI_2\"
}"

# Test Case 4: Login dengan email salah
make_request "Login dengan email salah" "{
    \"email\": \"wrong@example.com\",
    \"password\": \"$PASSWORD\",
    \"device_imei\": \"$DEVICE_IMEI_1\"
}"

# Test Case 5: Login dengan password salah
make_request "Login dengan password salah" "{
    \"email\": \"$EMAIL\",
    \"password\": \"wrongpassword\",
    \"device_imei\": \"$DEVICE_IMEI_1\"
}"

# Test Case 6: Login tanpa device_imei
make_request "Login tanpa device_imei" "{
    \"email\": \"$EMAIL\",
    \"password\": \"$PASSWORD\"
}"

echo "=== TESTING SELESAI ==="
echo ""
echo "Expected Results:"
echo "- Test 1: Status 200, success: true"
echo "- Test 2: Status 200, success: true"
echo "- Test 3: Status 403, message: 'Akun ini sudah digunakan di perangkat lain.'"
echo "- Test 4: Status 404, message: 'Email tidak ditemukan'"
echo "- Test 5: Status 401, message: 'Password salah'"
echo "- Test 6: Status 422, validation error untuk device_imei"
