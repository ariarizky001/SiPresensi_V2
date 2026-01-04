# 🤖 Auto Absensi System Documentation

## Overview
Sistem otomatis yang membuat rekaman absensi ketika permohonan cuti disetujui. Sistem ini memastikan bahwa setiap hari dalam periode cuti memiliki rekaman absensi dengan status yang sesuai.

## 🎯 **Fitur Utama**

### 1. **Auto Generation**
- Otomatis membuat rekaman absensi saat cuti disetujui
- Satu rekaman absensi per hari dalam periode cuti
- Status absensi sesuai dengan jenis cuti

### 2. **Status Mapping**
| Jenis Pengajuan | Status Absensi |
|-----------------|----------------|
| Izin | `izin` |
| Sakit | `sakit` |
| Cuti Tahunan | `cuti` |
| Cuti Melahirkan | `cuti` |
| Cuti Khusus | `cuti` |

**Fleksibilitas Mapping:**
- Case insensitive (Izin/izin/IZIN → `izin`)
- Pattern matching (berisi "izin" → `izin`, berisi "sakit" → `sakit`, berisi "cuti" → `cuti`)
- Fallback default ke `izin` jika tidak ditemukan mapping

### 3. **Auto Cleanup**
- Menghapus rekaman absensi saat cuti ditolak
- Memperbarui rekaman saat cuti diubah
- Mencegah duplikasi rekaman

## 🔧 **Komponen Sistem**

### 1. **AutoAbsensiService**
```php
// Generate absensi untuk cuti yang disetujui
$service->generateAbsensiForCuti($cuti);

// Hapus absensi saat cuti ditolak
$service->removeAbsensiForCuti($cuti);

// Update absensi saat cuti diubah
$service->updateAbsensiForCuti($oldCuti, $newCuti);
```

### 2. **Integration Points**
- **CutiController**: Auto generate saat approve/reject
- **CutiApiController**: API endpoints untuk admin
- **Artisan Command**: Manual generation untuk migration

### 3. **Database Structure**
```sql
-- Tabel absensi dengan status untuk cuti
CREATE TABLE absensi (
    id BIGINT PRIMARY KEY,
    user_id BIGINT,
    tanggal DATE,
    jam_masuk TIME NULL,
    jam_pulang TIME NULL,
    status ENUM('hadir', 'terlambat', 'sakit', 'izin', 'cuti', 'alpha'),
    keterangan TEXT,
    -- ... other fields
);
```

## 📱 **Mobile Integration**

### 1. **Admin API Endpoints**
```http
# Approve cuti dan generate absensi
POST /api/cuti/{id}/approve
Authorization: Bearer {admin_token}

# Reject cuti dan hapus absensi
POST /api/cuti/{id}/reject
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "alasan_penolakan": "Jadwal tidak memungkinkan"
}
```

### 2. **User API Endpoints**
```http
# Lihat absensi untuk cuti tertentu
GET /api/cuti/{id}/absensi
Authorization: Bearer {user_token}
```

### 3. **Response Format**
```json
{
    "success": true,
    "message": "Permohonan cuti berhasil disetujui dan absensi otomatis telah dibuat",
    "data": {
        "id": 1,
        "status": "disetujui",
        "status_label": "Disetujui",
        "updated_at": "2024-01-16 14:20:00",
        "absensi_generated": true
    }
}
```

## 🛠️ **Implementation Details**

### 1. **Auto-Generated Absensi Fields**
```php
$absensi = new Absensi([
    'user_id' => $user->id,
    'tanggal' => $currentDate->format('Y-m-d'),
    'jam_masuk' => null,
    'jam_pulang' => null,
    'status' => $mappedStatus, // izin/sakit/cuti
    'keterangan' => "Auto-generated absensi untuk {$cuti->jenis_pengajuan} - {$cuti->keterangan} (Cuti ID: {$cuti->id})",
    'lokasi_masuk' => null,
    'lokasi_pulang' => null,
]);
```

### 2. **Date Range Processing**
```php
$startDate = Carbon::parse($cuti->tanggal_mulai);
$endDate = Carbon::parse($cuti->tanggal_selesai);
$currentDate = $startDate->copy();

while ($currentDate->lte($endDate)) {
    // Generate absensi for each day
    $currentDate->addDay();
}
```

### 3. **Duplicate Prevention**
```php
$existingAbsensi = Absensi::where('user_id', $user->id)
    ->whereDate('tanggal', $currentDate->format('Y-m-d'))
    ->first();

if (!$existingAbsensi) {
    // Create new record
} else {
    // Update existing record if needed
}
```

## 🚀 **Usage Examples**

### 1. **Web Admin Panel**
```php
// Di CutiController::acc()
$cuti->status = 'disetujui';
$cuti->save();

$autoAbsensiService = new AutoAbsensiService();
$autoAbsensiService->generateAbsensiForCuti($cuti);
```

### 2. **Mobile Admin App**
```dart
// Approve cuti dari mobile admin
Future<Map<String, dynamic>> approveCuti(int cutiId) async {
  var response = await http.post(
    Uri.parse('$baseUrl/api/cuti/$cutiId/approve'),
    headers: {
      'Authorization': 'Bearer $adminToken',
      'Content-Type': 'application/json',
    },
  );
  
  return json.decode(response.body);
}
```

### 3. **Artisan Command**
```bash
# Generate absensi untuk semua cuti yang sudah disetujui
php artisan cuti:generate-absensi

# Force regenerate (overwrite existing)
php artisan cuti:generate-absensi --force
```

## 📊 **Monitoring & Logging**

### 1. **Log Messages**
```php
Log::info("Auto absensi created for user {$user->id} on {$date} with status {$status}");
Log::warning("Failed to generate auto absensi for cuti {$cuti->id}, but cuti was approved");
Log::error("Failed to generate auto absensi for cuti {$cuti->id}: " . $e->getMessage());
```

### 2. **Error Handling**
- Transaction rollback pada error
- Logging untuk debugging
- Graceful degradation (cuti tetap disetujui meski absensi gagal)

## 🔒 **Security Considerations**

### 1. **Access Control**
- Hanya admin yang dapat approve/reject cuti
- User hanya dapat melihat absensi miliknya
- Validasi token untuk semua operasi

### 2. **Data Integrity**
- Database transactions untuk konsistensi
- Validasi status cuti sebelum operasi
- Prevention of duplicate records

## 📈 **Performance Optimization**

### 1. **Database Queries**
- Batch operations untuk multiple records
- Efficient date range queries
- Index pada user_id dan tanggal

### 2. **Memory Usage**
- Process cuti satu per satu untuk large datasets
- Pagination untuk API responses
- Efficient Carbon date operations

## 🧪 **Testing Scenarios**

### 1. **Happy Path**
- Cuti disetujui → Absensi dibuat
- Cuti ditolak → Absensi dihapus
- Cuti diubah → Absensi diperbarui

### 2. **Edge Cases**
- Cuti periode panjang (bulanan)
- Cuti yang overlap dengan absensi existing
- Cuti dengan tanggal weekend
- Multiple cuti untuk user yang sama

### 3. **Error Scenarios**
- Database connection error
- Invalid cuti data
- Permission denied
- Concurrent modifications

## 🔄 **Migration Strategy**

### 1. **Existing Data**
```bash
# Generate absensi untuk cuti yang sudah disetujui
php artisan cuti:generate-absensi
```

### 2. **Backward Compatibility**
- Existing absensi records tidak terpengaruh
- System dapat berjalan tanpa auto-absensi
- Graceful fallback pada error

## 📝 **Configuration**

### 1. **Environment Variables**
```env
# Optional: Customize auto-absensi behavior
AUTO_ABSENSI_ENABLED=true
AUTO_ABSENSI_SKIP_WEEKENDS=false
AUTO_ABSENSI_DEFAULT_STATUS=izin
```

### 2. **Service Configuration**
```php
// Di AutoAbsensiService
private $skipWeekends = false;
private $defaultStatus = 'izin';
private $maxDaysPerCuti = 365;
```

## 🎯 **Future Enhancements**

### 1. **Advanced Features**
- Notification ke mobile app saat absensi dibuat
- Integration dengan payroll system
- Advanced reporting dan analytics
- Bulk operations untuk admin

### 2. **Performance Improvements**
- Queue jobs untuk large operations
- Caching untuk frequently accessed data
- Database optimization
- API rate limiting

---

**Last Updated**: January 2024  
**Version**: 1.0  
**Maintainer**: Development Team
