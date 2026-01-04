# Panduan Testing Login Endpoint dengan Device IMEI di Postman

## 1. Setup Environment di Postman

### Buat Environment Baru:
1. Klik **Environments** di sidebar kiri
2. Klik **+** untuk membuat environment baru
3. Nama: `Login API Test`

### Environment Variables:
```
base_url: http://localhost:8000/api
admin_email: admin@example.com
admin_nik: 3313092203040003
admin_password: password123
device_imei_1: 123456789012345
device_imei_2: 987654321098765
```

## 2. Buat Collection Baru

### Buat Collection:
1. Klik **Collections** di sidebar kiri
2. Klik **+** untuk membuat collection baru
3. Nama: `Login API Tests`

## 3. Setup Request Login

### Request 1: Login Pertama Kali
1. Klik **+** di collection untuk menambah request
2. Nama: `Login - First Time`
3. Method: `POST`
4. URL: `{{base_url}}/login`

### Headers:
```
Content-Type: application/json
Accept: application/json
```

### Body (raw JSON):
```json
{
    "email": "{{admin_email}}",
    "password": "{{admin_password}}",
    "device_imei": "{{device_imei_1}}"
}
```

### Tests Script (untuk menyimpan token):
```javascript
if (pm.response.code === 200) {
    const response = pm.response.json();
    if (response.success && response.access_token) {
        pm.environment.set("access_token", response.access_token);
        pm.environment.set("user_id", response.user.id);
        console.log("Token saved:", response.access_token);
    }
}
```

## 4. Setup Request Login dengan Device Sama

### Request 2: Login dengan Device yang Sama
1. Duplicate request pertama
2. Nama: `Login - Same Device`
3. URL: `{{base_url}}/login`
4. Body tetap sama (device_imei_1)

## 5. Setup Request Login dengan Device Berbeda

### Request 3: Login dengan Device Berbeda
1. Duplicate request pertama
2. Nama: `Login - Different Device`
3. URL: `{{base_url}}/login`
4. Body:
```json
{
    "email": "{{admin_email}}",
    "password": "{{admin_password}}",
    "device_imei": "{{device_imei_2}}"
}
```

### Expected Response (403):
```json
{
    "success": false,
    "message": "Akun ini sudah digunakan di perangkat lain."
}
```

## 6. Setup Request Login dengan Email Salah

### Request 4: Login dengan Email Salah
1. Duplicate request pertama
2. Nama: `Login - Wrong Email`
3. URL: `{{base_url}}/login`
4. Body:
```json
{
    "email": "wrong@example.com",
    "password": "{{admin_password}}",
    "device_imei": "{{device_imei_1}}"
}
```

### Expected Response (404):
```json
{
    "success": false,
    "message": "Email tidak ditemukan"
}
```

## 7. Setup Request Login dengan Password Salah

### Request 5: Login dengan Password Salah
1. Duplicate request pertama
2. Nama: `Login - Wrong Password`
3. URL: `{{base_url}}/login`
4. Body:
```json
{
    "email": "{{admin_email}}",
    "password": "wrongpassword",
    "device_imei": "{{device_imei_1}}"
}
```

### Expected Response (401):
```json
{
    "success": false,
    "message": "Password salah"
}
```

## 8. Setup Request Login tanpa Device IMEI

### Request 6: Login tanpa Device IMEI
1. Duplicate request pertama
2. Nama: `Login - No Device IMEI`
3. URL: `{{base_url}}/login`
4. Body:
```json
{
    "email": "{{admin_email}}",
    "password": "{{admin_password}}"
}
```

### Expected Response (422):
```json
{
    "message": "The device imei field is required.",
    "errors": {
        "device_imei": ["The device imei field is required."]
    }
}
```

## 9. Setup Request Reset Device

### Request 7: Login dengan NIK
1. Klik **+** di collection untuk menambah request
2. Nama: `Login - With NIK`
3. Method: `POST`
4. URL: `{{base_url}}/login`

### Headers:
```
Content-Type: application/json
Accept: application/json
```

### Body (raw JSON):
```json
{
    "username": "{{admin_nik}}",
    "password": "{{admin_password}}",
    "device_imei": "{{device_imei_1}}"
}
```

### Expected Response (200):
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
        "username": "3313092203040003",
        "role": "admin",
        "is_locked": true,
        "last_login": "2024-01-15T10:30:00.000000Z"
    }
}
```

### Request 8: Reset Device Binding
1. Klik **+** di collection untuk menambah request
2. Nama: `Reset Device`
3. Method: `POST`
4. URL: `{{base_url}}/reset-device`

### Headers:
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {{access_token}}
```

### Body (raw JSON):
```json
{
    "user_id": "{{user_id}}"
}
```

### Expected Response (200):
```json
{
    "success": true,
    "message": "Device binding berhasil direset. User dapat login dari perangkat baru.",
    "user": {
        "id": 1,
        "name": "Admin",
        "email": "admin@example.com",
        "is_locked": false,
        "imei_device": null
    }
}
```

## 10. Setup Request Logout

### Request 9: Logout
1. Klik **+** di collection untuk menambah request
2. Nama: `Logout`
3. Method: `POST`
4. URL: `{{base_url}}/logout`

### Headers:
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {{access_token}}
```

### Expected Response (200):
```json
{
    "success": true,
    "message": "Logout berhasil"
}
```

## 11. Cara Testing

### Langkah-langkah:
1. **Pastikan server Laravel berjalan**: `php artisan serve`
2. **Pilih environment**: `Login API Test`
3. **Jalankan request secara berurutan**:
   - `Login - First Time` (harus berhasil, token tersimpan)
   - `Login - Same Device` (harus berhasil)
   - `Login - Different Device` (harus gagal 403)
   - `Login - Wrong Email` (harus gagal 404)
   - `Login - Wrong Password` (harus gagal 401)
   - `Login - No Device IMEI` (harus gagal 422)
   - `Login - With NIK` (harus berhasil dengan NIK)
   - `Reset Device` (harus berhasil)
   - `Logout` (harus berhasil)

### Verifikasi Hasil:
- ✅ Status code sesuai expected
- ✅ Response body sesuai expected
- ✅ Token tersimpan di environment
- ✅ Device binding berfungsi dengan benar

## 12. Troubleshooting

### Error "Connection refused":
- Pastikan server Laravel berjalan di port 8000
- Cek dengan: `php artisan serve`

### Error "Route not found":
- Pastikan route terdaftar: `php artisan route:list --name=login`

### Error "User not found":
- Pastikan user admin ada di database
- Buat user test jika belum ada

### Error "Token invalid":
- Pastikan login berhasil dan token tersimpan
- Cek environment variable `access_token`

## 13. Collection Runner

### Untuk menjalankan semua test sekaligus:
1. Klik **Collections** → **Login API Tests**
2. Klik **Run** (tombol play)
3. Pilih environment: `Login API Test`
4. Klik **Run Login API Tests**

### Expected Results:
- ✅ Login - First Time: PASS
- ✅ Login - Same Device: PASS
- ✅ Login - Different Device: PASS (403)
- ✅ Login - Wrong Email: PASS (404)
- ✅ Login - Wrong Password: PASS (401)
- ✅ Login - No Device IMEI: PASS (422)
- ✅ Login - With NIK: PASS
- ✅ Reset Device: PASS
- ✅ Logout: PASS

## 14. Export Collection

### Untuk berbagi collection:
1. Klik **Collections** → **Login API Tests**
2. Klik **...** → **Export**
3. Pilih format: `Collection v2.1`
4. Download file JSON

### Import collection:
1. Klik **Import** di Postman
2. Upload file JSON yang sudah didownload
3. Collection akan tersedia di sidebar
  