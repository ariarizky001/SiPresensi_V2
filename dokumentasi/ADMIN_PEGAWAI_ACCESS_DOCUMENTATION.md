# Dokumentasi Fitur Detail Akses Akun Pegawai

## Overview
Fitur ini memungkinkan admin untuk melihat detail akses akun pegawai dan mengelola device binding untuk sistem login satu perangkat.

## Fitur Utama

### 1. Daftar Pegawai (`/admin/pegawai`)
- Menampilkan daftar semua pegawai dengan informasi dasar
- Filter berdasarkan nama/NIK dan unit kerja
- Status device binding (terikat/belum terikat)
- Informasi terakhir login
- Tombol aksi untuk detail akses akun

### 2. Detail Akses Akun (`/admin/pegawai/{id}/access-detail`)
- Informasi lengkap pegawai dan user account
- Status device binding dengan IMEI
- Informasi terakhir login
- Daftar token aktif
- Tombol reset device binding

### 3. Reset Device Binding (`/admin/pegawai/{id}/reset-device`)
- Mereset device binding untuk pegawai
- Menghapus semua token aktif
- Mengizinkan login dari perangkat baru

## Database Schema

### Tabel Users - Kolom Device Binding
```sql
imei_device VARCHAR(255) NULL     -- IMEI perangkat yang terikat
is_locked BOOLEAN DEFAULT FALSE   -- Status apakah akun terikat
last_login TIMESTAMP NULL         -- Waktu login terakhir
```

## Routes

### Admin Routes (Middleware: auth, isAdmin)
```php
// Daftar pegawai
GET /admin/pegawai
Route::get('/pegawai', [AdminPegawaiController::class, 'index'])
    ->name('admin.pegawai.index');

// Detail akses akun pegawai
GET /admin/pegawai/{id}/access-detail
Route::get('/pegawai/{id}/access-detail', [AdminPegawaiController::class, 'showAccessDetail'])
    ->name('admin.pegawai.access-detail');

// Reset device binding
POST /admin/pegawai/{id}/reset-device
Route::post('/pegawai/{id}/reset-device', [AdminPegawaiController::class, 'resetDevice'])
    ->name('admin.pegawai.reset-device');
```

## Controller Methods

### PegawaiController@index
```php
public function index(Request $request)
{
    $query = Pegawai::with(['unitKerja', 'user']);
    
    // Filter berdasarkan nama/NIK
    if ($request->filled('search')) {
        $query->where('nama', 'like', '%' . $request->search . '%')
              ->orWhere('nik', 'like', '%' . $request->search . '%');
    }
    
    // Filter berdasarkan unit kerja
    if ($request->filled('unit_kerja_id')) {
        // Filter logic
    }
    
    $pegawais = $query->orderBy('nama')->paginate(15);
    $unitKerjas = UnitKerja::aktif()->orderBy('nama_unit')->get();
    
    return view('admin.pegawai.index', compact('pegawais', 'unitKerjas'));
}
```

### PegawaiController@showAccessDetail
```php
public function showAccessDetail($id)
{
    $pegawai = Pegawai::with(['unitKerja', 'user'])->findOrFail($id);
    $user = User::where('username', $pegawai->nik)->first();
    
    if (!$user) {
        return redirect()->back()->with('error', 'User tidak ditemukan untuk pegawai ini.');
    }
    
    $activeTokens = $user->tokens()->get();
    
    return view('admin.pegawai.access_detail', compact('pegawai', 'user', 'activeTokens'));
}
```

### PegawaiController@resetDevice
```php
public function resetDevice($id)
{
    $pegawai = Pegawai::findOrFail($id);
    $user = User::where('username', $pegawai->nik)->first();
    
    if (!$user) {
        return redirect()->back()->with('error', 'User tidak ditemukan untuk pegawai ini.');
    }
    
    // Reset device binding
    $user->update([
        'imei_device' => null,
        'is_locked' => false,
        'last_login' => null
    ]);
    
    // Revoke semua token
    $user->tokens()->delete();
    
    return redirect()->back()->with('success', 'Device binding berhasil direset.');
}
```

## Views

### 1. admin/pegawai/index.blade.php
**Fitur:**
- Filter form dengan Select2
- Tabel data pegawai dengan pagination
- Status device binding dengan badge
- Tombol aksi untuk detail akses akun
- Tombol reset device (jika device terikat)

**Komponen:**
- Filter form (nama/NIK, unit kerja)
- Data table dengan kolom: No, NIK, Nama, Unit Kerja, Status Akun, Terakhir Login, Aksi
- Pagination
- Select2 untuk dropdown unit kerja

### 2. admin/pegawai/access_detail.blade.php
**Fitur:**
- Informasi lengkap pegawai dan user
- Status device binding dengan info box
- Daftar token aktif
- Tombol reset device binding
- Alert untuk status device

**Komponen:**
- Info box untuk status device dan last login
- Tabel token aktif
- Form reset device dengan konfirmasi
- Alert untuk device terikat/belum terikat

## Status Device Binding

### Status "Terikat" (is_locked = true)
- Akun sudah terikat dengan perangkat mobile
- IMEI tersimpan di database
- Tidak bisa login dari perangkat lain
- Badge hijau dengan ikon lock

### Status "Belum Terikat" (is_locked = false)
- Akun belum terikat dengan perangkat
- IMEI kosong/null
- Bisa login dari perangkat manapun
- Badge kuning dengan ikon unlock

### Status "Tidak Ada Akun"
- Pegawai tidak memiliki user account
- Badge merah dengan ikon times

## Menu Navigation

### Sidebar Admin
Menu pegawai berada di bawah Master Data:
```
Master
├── Lokasi
├── Jam Kerja
├── Unit Kerja
└── Pegawai ← Menu baru
```

## Security Features

### 1. Admin Only Access
- Semua route menggunakan middleware `auth` dan `isAdmin`
- Hanya admin yang dapat mengakses fitur ini

### 2. Device Reset Confirmation
- Form reset device menggunakan JavaScript confirmation
- Pesan konfirmasi menjelaskan konsekuensi reset

### 3. Token Management
- Reset device akan menghapus semua token aktif
- User harus login ulang setelah reset

## Usage Flow

### 1. Admin Melihat Daftar Pegawai
1. Login sebagai admin
2. Navigate ke Master > Pegawai
3. Lihat daftar pegawai dengan status device binding
4. Gunakan filter untuk mencari pegawai tertentu

### 2. Admin Melihat Detail Akses Akun
1. Klik tombol "Detail Akses Akun" (ikon mata)
2. Lihat informasi lengkap pegawai dan user
3. Cek status device binding dan token aktif
4. Lihat waktu login terakhir

### 3. Admin Reset Device Binding
1. Dari halaman detail akses akun
2. Klik tombol "Reset Device Binding"
3. Konfirmasi reset
4. Sistem akan menghapus device binding dan token
5. Pegawai dapat login dari perangkat baru

## Error Handling

### 1. User Tidak Ditemukan
```php
if (!$user) {
    return redirect()->back()->with('error', 'User tidak ditemukan untuk pegawai ini.');
}
```

### 2. Pegawai Tidak Ditemukan
```php
$pegawai = Pegawai::findOrFail($id); // 404 jika tidak ditemukan
```

## Dependencies

### Frontend
- AdminLTE template
- Select2 untuk dropdown
- Bootstrap untuk styling
- Font Awesome untuk ikon

### Backend
- Laravel Sanctum untuk token management
- Carbon untuk date formatting
- Eloquent ORM untuk database operations

## Testing

### Manual Testing
1. Login sebagai admin
2. Navigate ke `/admin/pegawai`
3. Test filter functionality
4. Klik detail akses akun
5. Test reset device binding
6. Verify token dihapus setelah reset

### Test Cases
1. **Filter by name**: Cari pegawai berdasarkan nama
2. **Filter by NIK**: Cari pegawai berdasarkan NIK
3. **Filter by unit kerja**: Filter berdasarkan unit kerja
4. **View access detail**: Lihat detail akses akun
5. **Reset device**: Reset device binding dan verify

## Troubleshooting

### 1. Route Not Found
- Pastikan route sudah terdaftar: `php artisan route:list --name=admin.pegawai`
- Check middleware configuration

### 2. View Not Found
- Pastikan file view ada di `resources/views/admin/pegawai/`
- Check view name dan path

### 3. Database Error
- Pastikan migration sudah dijalankan
- Check model relationships

### 4. Permission Denied
- Pastikan user memiliki role admin
- Check middleware `isAdmin`

## Changelog

### Version 1.0.0
- Implementasi fitur detail akses akun pegawai
- Daftar pegawai dengan filter
- Detail akses akun dengan status device binding
- Reset device binding functionality
- Integration dengan sistem login satu perangkat
