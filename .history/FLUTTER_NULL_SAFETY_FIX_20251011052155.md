# Perbaikan Null Safety untuk Flutter

## Masalah yang Ditemukan:
```
I/flutter (15557): Login error: type 'Null' is not a subtype of type 'String'
```

Error ini terjadi karena backend mengirimkan nilai `null` untuk field yang diharapkan sebagai `String` di Flutter.

## Perbaikan yang Dilakukan:

### 1. AuthController.php - Endpoint Login
**Sebelum:**
```php
'user' => [
    'id' => $user->id,
    'name' => $user->name,
    'email' => $user->email,
    'username' => $user->username,
    'role' => $user->role,
    'is_locked' => $user->is_locked,
    'last_login' => $user->last_login
]
```

**Sesudah:**
```php
'user' => [
    'id' => $user->id,
    'name' => $user->name ?? '',
    'email' => $user->email ?? '',
    'username' => $user->username ?? '',
    'role' => $user->role ?? 'user',
    'is_locked' => $user->is_locked ?? false,
    'last_login' => $user->last_login ? $user->last_login->toISOString() : null,
    'imei_device' => $user->imei_device ?? ''
]
```

### 2. AuthController.php - Endpoint Reset Device
**Sebelum:**
```php
'user' => [
    'id' => $user->id,
    'name' => $user->name,
    'email' => $user->email,
    'is_locked' => $user->is_locked,
    'imei_device' => $user->imei_device
]
```

**Sesudah:**
```php
'user' => [
    'id' => $user->id,
    'name' => $user->name ?? '',
    'email' => $user->email ?? '',
    'username' => $user->username ?? '',
    'role' => $user->role ?? 'user',
    'is_locked' => $user->is_locked ?? false,
    'imei_device' => $user->imei_device ?? ''
]
```

### 3. ProfileController.php - Endpoint Profile
**Sebelum:**
```php
$profileData = [
    'id' => $user->id,
    'name' => $pegawai ? $pegawai->nama : $user->name,
    'email' => $user->email,
    'username' => $user->username,
    'role' => $user->role,
    'pegawai_data' => $pegawai ? [
        'nik' => $pegawai->nik,
        'jabatan' => $pegawai->jabatan,
        'telepon' => $pegawai->telepon,
        'foto' => $pegawai->foto
    ] : null
];
```

**Sesudah:**
```php
$profileData = [
    'id' => $user->id,
    'name' => $pegawai ? ($pegawai->nama ?? '') : ($user->name ?? ''),
    'email' => $user->email ?? '',
    'username' => $user->username ?? '',
    'role' => $user->role ?? 'user',
    'is_locked' => $user->is_locked ?? false,
    'imei_device' => $user->imei_device ?? '',
    'last_login' => $user->last_login ? $user->last_login->toISOString() : null,
    'pegawai_data' => $pegawai ? [
        'nik' => $pegawai->nik ?? '',
        'jabatan' => $pegawai->jabatan ?? '',
        'telepon' => $pegawai->telepon ?? '',
        'foto' => $pegawai->foto ?? ''
    ] : null
];
```

## Field yang Diperbaiki:

### String Fields (Null → Empty String):
- `name`: `null` → `''`
- `email`: `null` → `''`
- `username`: `null` → `''`
- `imei_device`: `null` → `''`
- `nik`: `null` → `''`
- `jabatan`: `null` → `''`
- `telepon`: `null` → `''`
- `foto`: `null` → `''`

### Boolean Fields (Null → Default):
- `is_locked`: `null` → `false`

### Enum Fields (Null → Default):
- `role`: `null` → `'user'`

### DateTime Fields (Null → Null atau ISO String):
- `last_login`: `null` → `null` atau ISO string jika ada

## Response Format yang Konsisten:

### Login Response:
```json
{
    "success": true,
    "message": "Login berhasil",
    "access_token": "282|vz0DZGVAK7cliGqY5FlkNU1o9twGA65l6iM1ONvu6fb1e032",
    "token_type": "Bearer",
    "user": {
        "id": 10,
        "name": "RAKA MEFANO RADITYA",
        "email": "rakamefano@gmail.com",
        "username": "3313092203040003",
        "role": "user",
        "is_locked": true,
        "last_login": "2025-10-10T22:20:14.000000Z",
        "imei_device": "SP1A.210812.016"
    }
}
```

### Profile Response:
```json
{
    "message": "Berhasil mengambil data profil",
    "data": {
        "id": 10,
        "name": "RAKA MEFANO RADITYA",
        "email": "rakamefano@gmail.com",
        "username": "3313092203040003",
        "role": "user",
        "is_locked": true,
        "imei_device": "SP1A.210812.016",
        "last_login": "2025-10-10T22:20:14.000000Z",
        "pegawai_data": {
            "nik": "3313092203040003",
            "jabatan": "Staff",
            "telepon": "081234567890",
            "foto": "foto_pegawai.jpg"
        }
    }
}
```

## Testing:

### 1. Test Login dengan Postman:
```bash
POST /api/login
{
    "username": "3313092203040003",
    "password": "password123",
    "device_imei": "SP1A.210812.016"
}
```

### 2. Test Profile dengan Postman:
```bash
GET /api/profile
Authorization: Bearer {access_token}
```

### 3. Verifikasi Response:
- Semua field string tidak boleh `null`
- Field boolean memiliki nilai default
- Field datetime dalam format ISO string atau `null`

## Hasil:
- ✅ Error "type 'Null' is not a subtype of type 'String'" teratasi
- ✅ Flutter app dapat memproses response tanpa error
- ✅ Semua field memiliki nilai default yang aman
- ✅ Response format konsisten di semua endpoint

## Catatan untuk Developer Flutter:
1. **String Fields**: Selalu gunakan `?? ''` untuk memberikan default empty string
2. **Boolean Fields**: Selalu gunakan `?? false` untuk memberikan default false
3. **DateTime Fields**: Periksa null sebelum parsing, gunakan `?.toIso8601String()`
4. **Optional Fields**: Gunakan nullable types (`String?`, `bool?`) jika field bisa null

## Contoh Flutter Code:
```dart
// Safe parsing untuk response
final user = response.data['user'];
final name = user['name'] ?? '';
final email = user['email'] ?? '';
final isLocked = user['is_locked'] ?? false;
final lastLogin = user['last_login'] != null 
    ? DateTime.parse(user['last_login']) 
    : null;
```
