# Dokumentasi API Login Satu Perangkat

## Overview
Sistem login satu perangkat memastikan bahwa satu akun hanya dapat digunakan di satu perangkat mobile. Implementasi ini menggunakan Laravel Sanctum untuk autentikasi dan Flutter sebagai frontend mobile.

## Database Schema

### Tabel Users - Kolom Baru
```sql
ALTER TABLE users ADD COLUMN imei_device VARCHAR(255) NULL AFTER remember_token;
ALTER TABLE users ADD COLUMN is_locked BOOLEAN DEFAULT FALSE AFTER imei_device;
ALTER TABLE users ADD COLUMN last_login TIMESTAMP NULL AFTER is_locked;
```

### Penjelasan Kolom:
- **imei_device**: Menyimpan ID unik perangkat (IMEI) yang terikat dengan akun
- **is_locked**: Menandai apakah akun sudah terkunci pada satu perangkat
- **last_login**: Mencatat waktu login terakhir

## API Endpoints

### 1. POST /api/login
Endpoint untuk login dengan validasi device IMEI.

#### Request Body (Format 1 - Email):
```json
{
    "email": "user@example.com",
    "password": "password123",
    "device_imei": "123456789012345"
}
```

#### Request Body (Format 2 - Username/NIK):
```json
{
    "username": "3313092203040003",
    "password": "password123",
    "device_imei": "123456789012345"
}
```

#### Validasi:
- `username`: Required jika email tidak ada, string
- `email`: Required jika username tidak ada, string
- `password`: Required, string
- `device_imei`: Required, string minimal 10 karakter

#### Response Success (200):
```json
{
    "success": true,
    "message": "Login berhasil",
    "access_token": "1|abc123...",
    "token_type": "Bearer",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "username": "johndoe",
        "role": "user",
        "is_locked": true,
        "last_login": "2024-01-15T10:30:00.000000Z",
        "imei_device": "123456789012345"
    }
}
```

#### Response Error - Device Terikat (403):
```json
{
    "success": false,
    "message": "Akun ini sudah digunakan di perangkat lain."
}
```

#### Response Error - Email Tidak Ditemukan (404):
```json
{
    "success": false,
    "message": "Username atau email tidak ditemukan"
}
```

#### Response Error - Password Salah (401):
```json
{
    "success": false,
    "message": "Password salah"
}
```

#### Logika Login:
1. Validasi email dan password
2. Jika valid dan `imei_device` kosong:
   - Simpan `device_imei` dari request
   - Set `is_locked` = true
   - Update `last_login`
3. Jika `imei_device` sudah terisi:
   - Cek apakah `device_imei` sama dengan yang tersimpan
   - Jika tidak sama: return 403 "Akun ini sudah digunakan di perangkat lain"
   - Jika sama: update `last_login` dan lanjutkan login
4. Buat token Sanctum dan return data user

### 2. POST /api/logout
Endpoint untuk logout dan menghapus token.

#### Headers:
```
Authorization: Bearer {access_token}
```

#### Response Success (200):
```json
{
    "success": true,
    "message": "Logout berhasil"
}
```

### 3. POST /api/reset-device
Endpoint untuk admin mereset device binding user.

#### Headers:
```
Authorization: Bearer {admin_access_token}
```

#### Request Body:
```json
{
    "user_id": 1
}
```

#### Validasi:
- `user_id`: Required, exists in users table
- Hanya admin yang dapat mengakses endpoint ini

#### Response Success (200):
```json
{
    "success": true,
    "message": "Device binding berhasil direset. User dapat login dari perangkat baru.",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "is_locked": false,
        "imei_device": null
    }
}
```

#### Response Error - Bukan Admin (403):
```json
{
    "success": false,
    "message": "Akses ditolak. Hanya admin yang dapat menggunakan fitur ini."
}
```

#### Logika Reset Device:
1. Validasi bahwa user yang request adalah admin
2. Validasi `user_id` exists
3. Reset `imei_device` = null
4. Reset `is_locked` = false
5. Reset `last_login` = null
6. Revoke semua token user tersebut
7. Return success response

## Implementasi Flutter

### 1. Mendapatkan Device IMEI
```dart
import 'package:device_info_plus/device_info_plus.dart';

Future<String> getDeviceIMEI() async {
  DeviceInfoPlugin deviceInfo = DeviceInfoPlugin();
  AndroidDeviceInfo androidInfo = await deviceInfo.androidInfo;
  return androidInfo.id; // Android ID sebagai pengganti IMEI
}
```

### 2. Login Request
```dart
Future<Map<String, dynamic>> login(String email, String password) async {
  String deviceIMEI = await getDeviceIMEI();
  
  final response = await http.post(
    Uri.parse('$baseUrl/api/login'),
    headers: {'Content-Type': 'application/json'},
    body: jsonEncode({
      'email': email,
      'password': password,
      'device_imei': deviceIMEI,
    }),
  );
  
  return jsonDecode(response.body);
}
```

### 3. Handle Response
```dart
void handleLoginResponse(Map<String, dynamic> response) {
  if (response['success'] == true) {
    // Simpan token dan data user
    String token = response['access_token'];
    Map<String, dynamic> user = response['user'];
    
    // Navigate to main screen
  } else {
    // Handle error
    String message = response['message'];
    if (message.contains('perangkat lain')) {
      // Show dialog untuk konfirmasi reset device
      showResetDeviceDialog();
    } else {
      // Show error message
      showErrorSnackBar(message);
    }
  }
}
```

## Security Considerations

### 1. Device IMEI Storage
- IMEI disimpan sebagai plain text di database
- Pertimbangkan untuk mengenkripsi IMEI jika diperlukan tingkat keamanan lebih tinggi

### 2. Token Management
- Token Sanctum memiliki masa berlaku
- Token akan di-revoke saat logout atau reset device
- Pertimbangkan implementasi refresh token untuk UX yang lebih baik

### 3. Admin Access Control
- Endpoint reset-device hanya dapat diakses oleh admin
- Pastikan role admin divalidasi dengan benar

## Testing

### 1. Test Login Pertama Kali
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password123",
    "device_imei": "123456789012345"
  }'
```

### 2. Test Login dengan Device Berbeda
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password123",
    "device_imei": "987654321098765"
  }'
```

### 3. Test Reset Device (Admin)
```bash
curl -X POST http://localhost:8000/api/reset-device \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {admin_token}" \
  -d '{
    "user_id": 1
  }'
```

## Troubleshooting

### 1. Error "Akun ini sudah digunakan di perangkat lain"
- **Penyebab**: User mencoba login dari device yang berbeda
- **Solusi**: Admin harus reset device binding menggunakan endpoint `/api/reset-device`

### 2. Error "Akses ditolak" pada reset-device
- **Penyebab**: User yang request bukan admin
- **Solusi**: Pastikan token yang digunakan adalah token admin

### 3. Device IMEI tidak valid
- **Penyebab**: IMEI kurang dari 10 karakter atau format tidak valid
- **Solusi**: Pastikan aplikasi Flutter mengirim IMEI yang valid

## Migration Commands

```bash
# Jalankan migration
php artisan migrate

# Rollback jika diperlukan
php artisan migrate:rollback --step=1
```

## Dependencies

### Laravel Backend:
- Laravel Sanctum (sudah terinstall)
- Carbon (untuk timestamp)

### Flutter Frontend:
```yaml
dependencies:
  device_info_plus: ^9.1.0
  http: ^1.1.0
```

## Changelog

### Version 1.0.0
- Implementasi login satu perangkat
- Device IMEI binding
- Admin reset device functionality
- Laravel Sanctum integration
