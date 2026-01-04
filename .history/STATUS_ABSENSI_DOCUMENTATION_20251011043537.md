# 📊 Status Absensi System Documentation

## Overview
Sistem status absensi yang mengimplementasikan aturan toleransi keterlambatan 30 menit untuk menentukan status kehadiran pegawai.

## 🎯 **Aturan Status Absensi**

### 1. **Status Hadir**
- **Tepat waktu**: Absen masuk sebelum atau sama dengan jam masuk yang dijadwalkan
- **Dalam toleransi**: Absen masuk dalam 30 menit setelah jam masuk yang dijadwalkan

### 2. **Status Terlambat**
- **Melebihi toleransi**: Absen masuk lebih dari 30 menit setelah jam masuk yang dijadwalkan

### 3. **Status Alpha**
- **Tidak ada absen**: Tidak melakukan absen masuk sama sekali

## 🔧 **Implementasi Teknis**

### 1. **Model Absensi**
```php
// Method untuk menentukan status absensi
public function determineStatus()
{
    // Toleransi tetap 30 menit
    $toleransiMenit = 30;
    $batasJamMasuk = $jamMasukJadwal->copy()->addMinutes($toleransiMenit);
    
    if ($jamMasukAktual->lte($jamMasukJadwal)) {
        return 'hadir'; // Tepat waktu
    } elseif ($jamMasukAktual->lte($batasJamMasuk)) {
        return 'hadir'; // Dalam toleransi
    } else {
        return 'terlambat'; // Melebihi toleransi
    }
}

// Method untuk mendapatkan detail status
public function getDetailedStatus()
{
    return [
        'status' => $status,
        'selisih_menit' => $selisihMenit,
        'keterangan' => $keterangan,
        'jam_jadwal' => $jamMasukJadwal->format('H:i:s'),
        'jam_aktual' => $jamMasukAktual->format('H:i:s'),
        'batas_toleransi' => $batasJamMasuk->format('H:i:s'),
        'toleransi_menit' => $toleransiMenit
    ];
}
```

### 2. **Controller API**
```php
// Method validasi absensi dengan toleransi 30 menit
private function validateAttendance($waktuAbsen)
{
    // Fixed tolerance: 30 minutes for all attendance
    $toleransiMenit = 30;
    $batasJamMasuk = (clone $jamMasuk)->addMinutes($toleransiMenit);
    
    // Calculate time difference (positive = late, negative = early)
    $selisih = $waktuAbsen->diffInMinutes($jamMasuk, false);
    
    // Determine status based on new rules
    if ($waktuAbsen->lte($jamMasuk)) {
        return ['status' => 'hadir', 'keterangan' => 'Tepat waktu'];
    } elseif ($waktuAbsen->lte($batasJamMasuk)) {
        return ['status' => 'hadir', 'keterangan' => 'Masih dalam toleransi'];
    } else {
        return ['status' => 'terlambat', 'keterangan' => 'Terlambat'];
    }
}
```

## 📱 **API Endpoints**

### 1. **Clock In**
```http
POST /api/absensi/clock-in
Content-Type: multipart/form-data

{
    "lokasi_masuk": "Kantor Pusat",
    "foto_masuk": [file]
}
```

**Response:**
```json
{
    "message": "Absen masuk berhasil",
    "data": {
        "absensi": {
            "id": 1,
            "user_id": 1,
            "tanggal": "2024-01-15",
            "jam_masuk": "08:35:00",
            "status": "hadir",
            "keterangan": "Masih dalam toleransi (5 menit terlambat)"
        },
        "validation": {
            "status": "hadir",
            "selisih": 5,
            "keterangan": "Masih dalam toleransi (5 menit terlambat)",
            "jam_kerja": {
                "masuk": "08:30:00",
                "toleransi": 30,
                "batas_masuk": "09:00:00"
            }
        }
    }
}
```

### 2. **Get Today's Status**
```http
GET /api/absensi/today
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Berhasil mengambil data absensi hari ini",
    "data": {
        "id": 1,
        "user_id": 1,
        "tanggal": "2024-01-15",
        "jam_masuk": "08:35:00",
        "status": "hadir",
        "keterangan": "Masih dalam toleransi (5 menit terlambat)",
        "detailed_status": {
            "status": "hadir",
            "selisih_menit": 5,
            "keterangan": "Masih dalam toleransi (5 menit terlambat)",
            "jam_jadwal": "08:30:00",
            "jam_aktual": "08:35:00",
            "batas_toleransi": "09:00:00",
            "toleransi_menit": 30
        }
    }
}
```

### 3. **Get Detailed Status**
```http
GET /api/absensi/detailed-status?date=2024-01-15
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Berhasil mengambil detail status absensi",
    "data": {
        "absensi": {
            "id": 1,
            "user_id": 1,
            "tanggal": "2024-01-15",
            "jam_masuk": "08:35:00",
            "status": "hadir"
        },
        "detailed_status": {
            "status": "hadir",
            "selisih_menit": 5,
            "keterangan": "Masih dalam toleransi (5 menit terlambat)",
            "jam_jadwal": "08:30:00",
            "jam_aktual": "08:35:00",
            "batas_toleransi": "09:00:00",
            "toleransi_menit": 30
        }
    }
}
```

## 📋 **Contoh Skenario**

### Skenario 1: Jam Masuk 08:30
- **Absen 08:25** → Status: `hadir` (Tepat waktu)
- **Absen 08:30** → Status: `hadir` (Tepat waktu)
- **Absen 08:45** → Status: `hadir` (Masih dalam toleransi)
- **Absen 09:00** → Status: `hadir` (Masih dalam toleransi)
- **Absen 09:05** → Status: `terlambat` (Melebihi toleransi)

### Skenario 2: Jam Masuk 13:35
- **Absen 13:30** → Status: `hadir` (Tepat waktu)
- **Absen 13:35** → Status: `hadir` (Tepat waktu)
- **Absen 14:00** → Status: `hadir` (Masih dalam toleransi)
- **Absen 14:05** → Status: `terlambat` (Melebihi toleransi)

## 🔄 **Auto Status Update**

Sistem secara otomatis memperbarui status absensi ketika:
1. Pegawai melakukan absen masuk
2. Data absensi diperbarui
3. Jam masuk diubah

```php
// Override save method untuk auto-update status
public function save(array $options = [])
{
    // Only update status if jam_masuk is being set/updated AND status is not already set to leave status
    if ($this->isDirty('jam_masuk') && !in_array($this->status, ['sakit', 'izin', 'cuti'])) {
        $this->status = $this->determineStatus();
    }

    return parent::save($options);
}
```

## 📊 **Monitoring dan Laporan**

### 1. **Monthly Summary**
```http
GET /api/absensi/monthly-summary?year=2024&month=1
```

**Response:**
```json
{
    "message": "Berhasil mengambil ringkasan absensi bulanan",
    "data": {
        "summary": {
            "total_days": 22,
            "present": 18,
            "late": 3,
            "sick": 1,
            "leave": 0,
            "absent": 0,
            "total_late_minutes": 45
        },
        "records": [...]
    }
}
```

### 2. **History dengan Detail**
```http
GET /api/absensi/history?limit=30
```

Setiap record dalam history akan memiliki `validation_details` yang menunjukkan:
- Status absensi
- Selisih waktu dalam menit
- Keterangan detail
- Informasi jam kerja

## ⚙️ **Konfigurasi**

### Toleransi Keterlambatan
- **Default**: 30 menit
- **Konfigurasi**: Hard-coded dalam method `determineStatus()` dan `validateAttendance()`
- **Fleksibilitas**: Dapat diubah dengan memodifikasi nilai `$toleransiMenit`

### Status yang Didukung
- `hadir`: Tepat waktu atau dalam toleransi
- `terlambat`: Melebihi toleransi
- `alpha`: Tidak ada absen masuk
- `sakit`: Status cuti sakit
- `izin`: Status izin
- `cuti`: Status cuti

## 🚀 **Penggunaan**

1. **Pegawai** melakukan absen masuk melalui mobile app
2. **Sistem** otomatis menghitung status berdasarkan waktu absen
3. **Admin** dapat melihat laporan dan monitoring melalui dashboard
4. **API** menyediakan endpoint untuk integrasi dengan sistem lain

## 🔧 **Maintenance**

### Update Toleransi
Untuk mengubah toleransi keterlambatan, ubah nilai `$toleransiMenit` di:
- `app/Models/Absensi.php` (method `determineStatus()` dan `getDetailedStatus()`)
- `app/Http/Controllers/Api/AbsensiController.php` (method `validateAttendance()`)

### Testing
Gunakan endpoint `/api/absensi/detailed-status` untuk testing berbagai skenario waktu absen.


