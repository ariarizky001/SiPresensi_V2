# Panduan Testing Endpoint Login dengan Device IMEI

## Endpoint yang akan diuji:
- **POST** `/api/login` - Login dengan device IMEI
- **POST** `/api/reset-device` - Reset device binding (admin only)

## 1. Persiapan Data Testing

### Data User untuk Testing:
```json
{
  "email": "admin@example.com",
  "password": "password123",
  "device_imei": "123456789012345"
}
```

## 2. Testing dengan cURL

### Test Case 1: Login Pertama Kali (Device Baru)
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123",
    "device_imei": "123456789012345"
  }'
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Login berhasil",
  "access_token": "1|abc123...",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@example.com",
    "username": "admin",
    "role": "admin",
    "is_locked": true,
    "last_login": "2024-01-15T10:30:00.000000Z"
  }
}
```

### Test Case 2: Login dengan Device yang Sama
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123",
    "device_imei": "123456789012345"
  }'
```

**Expected Response (200):** Sama seperti Test Case 1

### Test Case 3: Login dengan Device Berbeda (Akun Sudah Terkunci)
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123",
    "device_imei": "987654321098765"
  }'
```

**Expected Response (403):**
```json
{
  "success": false,
  "message": "Akun ini sudah digunakan di perangkat lain."
}
```

### Test Case 4: Login dengan Email Salah
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "wrong@example.com",
    "password": "password123",
    "device_imei": "123456789012345"
  }'
```

**Expected Response (404):**
```json
{
  "success": false,
  "message": "Email tidak ditemukan"
}
```

### Test Case 5: Login dengan Password Salah
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "wrongpassword",
    "device_imei": "123456789012345"
  }'
```

**Expected Response (401):**
```json
{
  "success": false,
  "message": "Password salah"
}
```

### Test Case 6: Login Tanpa Device IMEI
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123"
  }'
```

**Expected Response (422):**
```json
{
  "message": "The device imei field is required.",
  "errors": {
    "device_imei": ["The device imei field is required."]
  }
}
```

## 3. Testing Reset Device (Admin Only)

### Test Case 7: Reset Device Binding
```bash
# Pertama login sebagai admin untuk mendapatkan token
TOKEN=$(curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123",
    "device_imei": "123456789012345"
  }' | jq -r '.access_token')

# Reset device untuk user tertentu
curl -X POST http://localhost:8000/api/reset-device \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "user_id": 2
  }'
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Device binding berhasil direset. User dapat login dari perangkat baru.",
  "user": {
    "id": 2,
    "name": "User Name",
    "email": "user@example.com",
    "is_locked": false,
    "imei_device": null
  }
}
```

## 4. Testing dengan Postman

### Collection Setup:
1. Buat collection baru bernama "Login API Test"
2. Set base URL: `http://localhost:8000/api`

### Environment Variables:
```
base_url: http://localhost:8000/api
admin_email: admin@example.com
admin_password: password123
device_imei_1: 123456789012345
device_imei_2: 987654321098765
```

### Request Templates:

#### 1. Login Request
- **Method:** POST
- **URL:** `{{base_url}}/login`
- **Headers:**
  ```
  Content-Type: application/json
  Accept: application/json
  ```
- **Body (raw JSON):**
  ```json
  {
    "email": "{{admin_email}}",
    "password": "{{admin_password}}",
    "device_imei": "{{device_imei_1}}"
  }
  ```

#### 2. Reset Device Request
- **Method:** POST
- **URL:** `{{base_url}}/reset-device`
- **Headers:**
  ```
  Content-Type: application/json
  Accept: application/json
  Authorization: Bearer {{access_token}}
  ```
- **Body (raw JSON):**
  ```json
  {
    "user_id": 2
  }
  ```

## 5. Testing dengan JavaScript/Fetch

```javascript
// Test login dengan device IMEI
async function testLogin(email, password, deviceImei) {
  try {
    const response = await fetch('http://localhost:8000/api/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        email: email,
        password: password,
        device_imei: deviceImei
      })
    });

    const data = await response.json();
    console.log('Status:', response.status);
    console.log('Response:', data);
    
    return data;
  } catch (error) {
    console.error('Error:', error);
  }
}

// Test cases
testLogin('admin@example.com', 'password123', '123456789012345');
testLogin('admin@example.com', 'password123', '987654321098765'); // Should fail
```

## 6. Testing dengan PHP (Laravel Tinker)

```php
// Test login endpoint
use Illuminate\Support\Facades\Http;

// Test Case 1: Login pertama
$response1 = Http::post('http://localhost:8000/api/login', [
    'email' => 'admin@example.com',
    'password' => 'password123',
    'device_imei' => '123456789012345'
]);

echo "Status: " . $response1->status() . "\n";
echo "Response: " . $response1->body() . "\n";

// Test Case 2: Login dengan device berbeda
$response2 = Http::post('http://localhost:8000/api/login', [
    'email' => 'admin@example.com',
    'password' => 'password123',
    'device_imei' => '987654321098765'
]);

echo "Status: " . $response2->status() . "\n";
echo "Response: " . $response2->body() . "\n";
```

## 7. Verifikasi Database

Setelah testing, verifikasi data di database:

```sql
-- Cek status user setelah login
SELECT id, name, email, imei_device, is_locked, last_login 
FROM users 
WHERE email = 'admin@example.com';

-- Cek token yang dibuat
SELECT * FROM personal_access_tokens 
WHERE tokenable_id = (SELECT id FROM users WHERE email = 'admin@example.com');
```

## 8. Checklist Testing

- [ ] Login pertama kali berhasil dan device terikat
- [ ] Login dengan device yang sama berhasil
- [ ] Login dengan device berbeda ditolak (403)
- [ ] Login dengan email salah ditolak (404)
- [ ] Login dengan password salah ditolak (401)
- [ ] Login tanpa device_imei ditolak (422)
- [ ] Reset device berhasil (admin only)
- [ ] Token Sanctum dibuat dengan benar
- [ ] Data user terupdate (imei_device, is_locked, last_login)

## 9. Troubleshooting

### Error "Route not found"
- Pastikan server Laravel berjalan: `php artisan serve`
- Pastikan route terdaftar: `php artisan route:list --name=login`

### Error "Database connection"
- Pastikan database berjalan
- Jalankan migration: `php artisan migrate`

### Error "User not found"
- Pastikan user ada di database
- Buat user test: `php artisan tinker` lalu `User::create([...])`

### Error "Token invalid"
- Pastikan menggunakan token yang benar
- Cek tabel `personal_access_tokens`
