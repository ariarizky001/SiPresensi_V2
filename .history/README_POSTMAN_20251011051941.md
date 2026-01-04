# Setup Postman untuk Testing Login API

## File yang Dibutuhkan:
1. `Login_API_Tests.postman_collection.json` - Collection request
2. `Login_API_Test.postman_environment.json` - Environment variables

## Cara Import ke Postman:

### 1. Import Collection:
1. Buka Postman
2. Klik **Import** di kiri atas
3. Drag & drop file `Login_API_Tests.postman_collection.json`
4. Klik **Import**

### 2. Import Environment:
1. Klik **Environments** di sidebar kiri
2. Klik **Import**
3. Drag & drop file `Login_API_Test.postman_environment.json`
4. Klik **Import**

### 3. Setup Environment Variables:
Setelah import, pastikan environment variables sudah benar:
- `base_url`: `http://localhost:8000/api`
- `admin_email`: `admin@example.com`
- `admin_nik`: `3313092203040003`
- `admin_password`: `password123`
- `device_imei_1`: `123456789012345`
- `device_imei_2`: `987654321098765`

## Cara Testing:

### 1. Pastikan Server Laravel Berjalan:
```bash
php artisan serve
```

### 2. Pilih Environment:
- Klik dropdown environment di kanan atas
- Pilih **Login API Test**

### 3. Jalankan Request Secara Berurutan:
1. **Login - First Time** (harus berhasil, token akan tersimpan)
2. **Login - Same Device** (harus berhasil)
3. **Login - Different Device** (harus gagal 403)
4. **Login - Wrong Email** (harus gagal 404)
5. **Login - Wrong Password** (harus gagal 401)
6. **Login - No Device IMEI** (harus gagal 422)
7. **Reset Device** (harus berhasil)
8. **Logout** (harus berhasil)

### 4. Verifikasi Hasil:
- ✅ Status code sesuai expected
- ✅ Response body sesuai expected
- ✅ Token tersimpan di environment variable `access_token`
- ✅ User ID tersimpan di environment variable `user_id`

## Expected Results:

### Login - First Time (200):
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

### Login - Different Device (403):
```json
{
    "success": false,
    "message": "Akun ini sudah digunakan di perangkat lain."
}
```

### Login - Wrong Email (404):
```json
{
    "success": false,
    "message": "Email tidak ditemukan"
}
```

### Login - Wrong Password (401):
```json
{
    "success": false,
    "message": "Password salah"
}
```

### Login - No Device IMEI (422):
```json
{
    "message": "The device imei field is required.",
    "errors": {
        "device_imei": ["The device imei field is required."]
    }
}
```

### Reset Device (200):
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

### Logout (200):
```json
{
    "success": true,
    "message": "Logout berhasil"
}
```

## Troubleshooting:

### Error "Connection refused":
- Pastikan server Laravel berjalan: `php artisan serve`
- Cek port 8000 tidak digunakan aplikasi lain

### Error "Route not found":
- Pastikan route terdaftar: `php artisan route:list --name=login`
- Pastikan URL benar: `http://localhost:8000/api/login`

### Error "User not found":
- Pastikan user admin ada di database
- Buat user test jika belum ada:
  ```php
  php artisan tinker
  User::create([
      'name' => 'Admin',
      'email' => 'admin@example.com',
      'password' => bcrypt('password123'),
      'username' => 'admin',
      'role' => 'admin'
  ]);
  ```

### Error "Token invalid":
- Pastikan login berhasil dan token tersimpan
- Cek environment variable `access_token` tidak kosong
- Pastikan Authorization header menggunakan Bearer token

### Error "Access denied":
- Pastikan user yang login memiliki role admin untuk reset device
- Cek user role di database

## Collection Runner:

### Untuk menjalankan semua test sekaligus:
1. Klik **Collections** → **Login API Tests**
2. Klik **Run** (tombol play)
3. Pilih environment: **Login API Test**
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

## Tips:

1. **Simpan token otomatis**: Request "Login - First Time" akan menyimpan token ke environment variable
2. **Gunakan environment variables**: Semua nilai yang bisa berubah disimpan di environment
3. **Test script**: Request pertama memiliki test script untuk menyimpan token
4. **Collection runner**: Gunakan untuk menjalankan semua test sekaligus
5. **Export/Import**: Collection dan environment bisa diekspor untuk berbagi dengan tim
