# Dokumentasi Fitur Rekap Absensi

## Overview
Fitur rekap absensi memungkinkan admin untuk melihat dan mengunduh data absensi dalam format PDF dan Excel. Fitur ini terbagi menjadi dua bagian:

1. **Rekap Per Pegawai** - Menampilkan data absensi untuk pegawai tertentu
2. **Rekap Per Unit Kerja** - Menampilkan data absensi untuk semua pegawai dalam unit kerja tertentu

## Fitur Utama

### 1. Filter Data
- **Tanggal Mulai** dan **Tanggal Selesai** - Periode data yang akan direkap
- **Status** - Filter berdasarkan status absensi (Hadir, Terlambat, Alpha, Izin, Sakit, Cuti)
- **Reset** - Mengembalikan filter ke default (bulan berjalan)

### 2. Rekap Per Pegawai
- **Pilih Pegawai** - Dropdown berisi semua pegawai yang tersedia
- **Tampilkan Data** - Menampilkan tabel data absensi pegawai yang dipilih
- **Download Per Pegawai** - Menu dropdown untuk mengunduh dalam format PDF atau Excel

#### Format Data Per Pegawai:
- NIK
- NAMA
- TANGGAL
- STATUS
- LOKASI

### 3. Rekap Per Unit Kerja
- **Pilih Unit Kerja** - Dropdown berisi semua unit kerja yang aktif
- **Tampilkan Data** - Menampilkan tabel data absensi semua pegawai dalam unit kerja
- **Download Per Unit Kerja** - Menu dropdown untuk mengunduh dalam format PDF atau Excel

#### Format Data Per Unit Kerja:
- NIK
- NAMA
- UNIT KERJA
- TANGGAL
- STATUS
- LOKASI

## Teknologi yang Digunakan

### Backend
- **Laravel Framework** - PHP framework
- **DomPDF** - Generate PDF files
- **Laravel Excel** - Generate Excel files
- **AJAX** - Dynamic data loading

### Frontend
- **AdminLTE** - Admin dashboard template
- **Select2** - Enhanced dropdown
- **Bootstrap** - CSS framework
- **jQuery** - JavaScript library

## File Structure

```
app/
├── Http/Controllers/Admin/
│   └── RekapAbsensiController.php
├── Exports/
│   └── RekapAbsensiExport.php
└── Models/
    ├── Absensi.php
    ├── Pegawai.php
    └── UnitKerja.php

resources/views/admin/rekap-absensi/
├── index.blade.php
└── pdf.blade.php

routes/
└── web.php
```

## API Endpoints

### 1. GET /admin/rekap-absensi
Menampilkan halaman utama rekap absensi.

### 2. GET /admin/rekap-absensi/get-data
Mengambil data absensi per pegawai via AJAX.

**Parameters:**
- `tanggal_mulai` (required) - Tanggal mulai periode
- `tanggal_selesai` (required) - Tanggal selesai periode
- `pegawai_id` (required) - ID pegawai
- `status` (optional) - Filter status

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "nik": "3313092203040003",
            "nama": "RAKA MEFANO RADITYA",
            "tanggal": "10/10/2025",
            "status": "Hadir",
            "lokasi": "Kantor Pusat"
        }
    ],
    "count": 1
}
```

### 3. GET /admin/rekap-absensi/get-data-opd
Mengambil data absensi per unit kerja via AJAX.

**Parameters:**
- `tanggal_mulai` (required) - Tanggal mulai periode
- `tanggal_selesai` (required) - Tanggal selesai periode
- `unit_kerja_id` (required) - ID unit kerja
- `status` (optional) - Filter status

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "nik": "3313092203040003",
            "nama": "RAKA MEFANO RADITYA",
            "unit_kerja": "IT",
            "tanggal": "10/10/2025",
            "status": "Hadir",
            "lokasi": "Kantor Pusat"
        }
    ],
    "count": 1
}
```

### 4. POST /admin/rekap-absensi/generate-per-pegawai
Generate dan download rekap per pegawai.

**Parameters:**
- `tanggal_mulai` (required) - Tanggal mulai periode
- `tanggal_selesai` (required) - Tanggal selesai periode
- `pegawai_id` (required) - ID pegawai
- `status` (optional) - Filter status
- `format` (required) - Format file (pdf/excel)

### 5. POST /admin/rekap-absensi/generate-per-opd
Generate dan download rekap per unit kerja.

**Parameters:**
- `tanggal_mulai` (required) - Tanggal mulai periode
- `tanggal_selesai` (required) - Tanggal selesai periode
- `unit_kerja_id` (required) - ID unit kerja
- `status` (optional) - Filter status
- `format` (required) - Format file (pdf/excel)

## Cara Penggunaan

### 1. Akses Menu
1. Login sebagai admin
2. Klik menu **Absensi** → **Rekap Absensi**

### 2. Set Filter
1. Pilih **Tanggal Mulai** dan **Tanggal Selesai**
2. Pilih **Status** (opsional)
3. Klik **Reset** untuk mengembalikan ke default

### 3. Rekap Per Pegawai
1. Pilih pegawai dari dropdown **Pilih Pegawai**
2. Klik **Tampilkan Data**
3. Data akan muncul dalam tabel
4. Klik **Download Per Pegawai** → pilih format (PDF/Excel)

### 4. Rekap Per Unit Kerja
1. Pilih unit kerja dari dropdown **Pilih Unit Kerja**
2. Klik **Tampilkan Data**
3. Data akan muncul dalam tabel
4. Klik **Download Per Unit Kerja** → pilih format (PDF/Excel)

## Format File Output

### PDF
- Header dengan judul dan informasi filter
- Tabel data dengan styling
- Ringkasan statistik
- Footer dengan tanggal cetak

### Excel
- Header dengan styling
- Data dalam format tabel
- Auto-sizing columns
- Border dan alignment

## Validasi

### Frontend
- Tanggal mulai tidak boleh lebih besar dari tanggal selesai
- Pegawai/Unit Kerja harus dipilih sebelum menampilkan data
- Format file harus dipilih sebelum download

### Backend
- Validasi tanggal dengan `after_or_equal`
- Validasi keberadaan pegawai/unit kerja
- Validasi format file (pdf/excel)

## Error Handling

### Common Errors
1. **Data tidak ditemukan** - Pegawai/unit kerja tidak memiliki data absensi
2. **Tanggal tidak valid** - Format tanggal salah atau periode tidak valid
3. **File generation error** - Error saat generate PDF/Excel

### Error Messages
- "Pilih pegawai terlebih dahulu"
- "Pilih unit kerja terlebih dahulu"
- "Tanggal mulai tidak boleh lebih besar dari tanggal selesai"
- "Gagal memuat data absensi"

## Performance Considerations

### Database Optimization
- Menggunakan `with()` untuk eager loading relationships
- Index pada kolom `tanggal` dan `user_id`
- Pagination untuk data besar (jika diperlukan)

### Memory Management
- Streaming untuk file Excel besar
- Chunking untuk data processing
- Cleanup temporary files

## Security

### Access Control
- Hanya admin yang dapat mengakses
- CSRF protection pada form
- Input validation dan sanitization

### Data Privacy
- Tidak menampilkan data sensitif
- Logging untuk audit trail
- Secure file download

## Troubleshooting

### Common Issues

1. **Select2 tidak berfungsi**
   - Pastikan jQuery dan Select2 library ter-load
   - Check console untuk JavaScript errors

2. **AJAX request gagal**
   - Check network tab di browser
   - Verify route dan parameter
   - Check Laravel logs

3. **PDF/Excel tidak ter-download**
   - Check file permissions
   - Verify DomPDF/Laravel Excel installation
   - Check PHP memory limit

4. **Data tidak muncul**
   - Verify database connection
   - Check relationship models
   - Verify data exists

### Debug Steps

1. **Check Laravel Logs**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Verify Routes**
   ```bash
   php artisan route:list --name=rekap-absensi
   ```

3. **Test Database**
   ```bash
   php artisan tinker
   App\Models\Absensi::count()
   ```

## Future Enhancements

### Planned Features
1. **Email Report** - Kirim laporan via email
2. **Scheduled Reports** - Generate laporan otomatis
3. **Custom Date Range** - Preset periode (mingguan, bulanan, tahunan)
4. **Export Multiple Formats** - CSV, JSON, XML
5. **Report Templates** - Custom template untuk PDF
6. **Dashboard Analytics** - Grafik dan statistik
7. **Bulk Operations** - Generate multiple reports sekaligus

### Performance Improvements
1. **Caching** - Cache data yang sering diakses
2. **Queue Jobs** - Background processing untuk file besar
3. **CDN** - Content delivery untuk static assets
4. **Database Optimization** - Query optimization dan indexing

## Dependencies

### Composer Packages
```json
{
    "barryvdh/laravel-dompdf": "^2.0",
    "maatwebsite/excel": "^3.1"
}
```

### NPM Packages (jika menggunakan)
```json
{
    "select2": "^4.1.0"
}
```

## Installation

### 1. Install Dependencies
```bash
composer install
```

### 2. Publish Config (jika diperlukan)
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider"
```

### 3. Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## Testing

### Manual Testing
1. Test filter functionality
2. Test data display
3. Test PDF generation
4. Test Excel generation
5. Test error handling

### Automated Testing
```bash
php artisan test --filter=RekapAbsensiTest
```

## Maintenance

### Regular Tasks
1. **Log Rotation** - Rotate Laravel logs
2. **Cache Cleanup** - Clear expired cache
3. **File Cleanup** - Remove temporary files
4. **Database Maintenance** - Optimize tables

### Monitoring
1. **Performance Monitoring** - Track response times
2. **Error Monitoring** - Track error rates
3. **Usage Analytics** - Track feature usage
4. **Resource Monitoring** - Monitor memory and CPU usage
