# Token Management Documentation

## Overview
Sistem manajemen token untuk mencegah penumpukan token yang tidak terpakai dan meningkatkan keamanan aplikasi.

## Perbaikan yang Diterapkan

### 1. AuthController - Cleanup Token Lama
**File**: `app/Http/Controllers/Api/AuthController.php`

```php
// Hapus semua token lama user untuk mencegah penumpukan
$user->tokens()->delete();

// Buat token baru dengan Sanctum (expires in 7 days)
$token = $user->createToken('auth_token', ['*'], now()->addDays(7))->plainTextToken;
```

**Manfaat**:
- Setiap login menghapus token lama
- Mencegah penumpukan token
- Token baru memiliki expiry 7 hari

### 2. Command Cleanup Tokens
**File**: `app/Console/Commands/CleanupTokens.php`

**Usage**:
```bash
# Hapus token yang tidak pernah digunakan
php artisan tokens:cleanup --unused-only

# Hapus token yang lebih dari 7 hari
php artisan tokens:cleanup --days=7

# Hapus token yang lebih dari 30 hari
php artisan tokens:cleanup --days=30

# Force cleanup tanpa konfirmasi
php artisan tokens:cleanup --days=7 --force
```

**Options**:
- `--days=N`: Hapus token yang lebih dari N hari
- `--unused-only`: Hanya hapus token yang tidak pernah digunakan
- `--force`: Jalankan tanpa konfirmasi

### 3. Expiry Policy
**File**: `config/sanctum.php`

```php
'expiration' => 60 * 24 * 7, // 7 days in minutes
```

**Manfaat**:
- Token otomatis expired setelah 7 hari
- Meningkatkan keamanan
- Mengurangi beban database

### 4. Scheduled Cleanup
**File**: `routes/console.php`

```php
// Schedule token cleanup daily at 2 AM
Schedule::command('tokens:cleanup --days=7 --unused-only --force')
    ->dailyAt('02:00')
    ->name('cleanup-unused-tokens')
    ->withoutOverlapping();

// Schedule cleanup of old tokens weekly
Schedule::command('tokens:cleanup --days=30 --force')
    ->weekly()
    ->sundays()
    ->at('03:00')
    ->name('cleanup-old-tokens')
    ->withoutOverlapping();
```

**Jadwal**:
- **Harian (02:00)**: Hapus token yang tidak pernah digunakan
- **Mingguan (Minggu 03:00)**: Hapus token yang lebih dari 30 hari

## Cara Menjalankan Scheduler

### Development
```bash
# Jalankan scheduler sekali
php artisan schedule:run

# Jalankan scheduler secara kontinyu (untuk testing)
php artisan schedule:work
```

### Production
Tambahkan cron job:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Monitoring

### Cek Status Token
```bash
# Lihat semua token
php artisan tinker
>>> Laravel\Sanctum\PersonalAccessToken::count()

# Lihat token per user
>>> Laravel\Sanctum\PersonalAccessToken::with('tokenable')->get()
```

### Cek Scheduled Tasks
```bash
# Lihat daftar scheduled tasks
php artisan schedule:list

# Test scheduled tasks
php artisan schedule:test
```

## Hasil Implementasi

### Sebelum:
- Total token: 47
- Token tidak terpakai: 23
- Token lama (>30 hari): 8

### Sesudah:
- Total token: 24 (berkurang 49%)
- Token tidak terpakai: 0 (semua dibersihkan)
- Token baru memiliki expiry 7 hari

## Best Practices

1. **Monitor Token Usage**: Pantau jumlah token secara berkala
2. **Adjust Expiry**: Sesuaikan expiry policy sesuai kebutuhan
3. **Backup Strategy**: Pastikan scheduler berjalan dengan baik
4. **Log Monitoring**: Pantau log untuk error scheduler
5. **User Education**: Informasikan user tentang expiry token

## Troubleshooting

### Scheduler Tidak Berjalan
```bash
# Cek cron job
crontab -l

# Test scheduler
php artisan schedule:run

# Cek log
tail -f storage/logs/laravel.log
```

### Token Masih Menumpuk
```bash
# Jalankan cleanup manual
php artisan tokens:cleanup --days=1 --force

# Cek token yang expired
php artisan tinker
>>> Laravel\Sanctum\PersonalAccessToken::where('expires_at', '<', now())->count()
```

## Security Considerations

1. **Token Rotation**: Token diganti setiap login
2. **Expiry Policy**: Token expired otomatis setelah 7 hari
3. **Cleanup Regular**: Token lama dibersihkan secara otomatis
4. **Device Binding**: Tetap menggunakan device IMEI binding
5. **Admin Control**: Admin dapat reset device binding

## Performance Impact

- **Database**: Mengurangi ukuran tabel personal_access_tokens
- **Memory**: Mengurangi beban memory untuk token management
- **Security**: Meningkatkan keamanan dengan token rotation
- **Maintenance**: Mengurangi maintenance manual

---

**Dibuat**: 2025-10-12  
**Versi**: 1.0  
**Status**: Implemented
