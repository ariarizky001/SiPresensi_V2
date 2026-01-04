# 📊 Rekap Absensi System Documentation

## Overview
Sistem rekap absensi yang memungkinkan admin untuk menghasilkan laporan absensi dalam format PDF dan Excel berdasarkan berbagai filter seperti pegawai, unit kerja, rentang tanggal, dan status.

## 🎯 **Fitur Utama**

### 1. **Filter Rekap**
- **Periode Tanggal**: Rentang tanggal mulai dan selesai
- **Pegawai**: Filter berdasarkan pegawai tertentu
- **Unit Kerja**: Filter berdasarkan unit kerja
- **Status**: Filter berdasarkan status absensi (hadir, terlambat, alpha, izin, sakit, cuti)

### 2. **Format Export**
- **PDF**: Laporan yang mudah dibaca dan dicetak
- **Excel**: Data yang mudah diolah dan dianalisis

### 3. **Preview Data**
- Tampilkan data sebelum download
- Summary statistik
- Pagination untuk data besar

## 🔧 **Implementasi Teknis**

### 1. **Controller (RekapAbsensiController)**
```php
class RekapAbsensiController extends Controller
{
    // Tampilkan halaman rekap
    public function index(Request $request)
    
    // Generate rekap dengan filter
    public function generateRekap(Request $request)
    
    // Preview data tanpa download
    public function preview(Request $request)
    
    // Generate PDF
    public function generatePDF($reportData)
    
    // Generate Excel
    public function generateExcel($reportData)
    
    // Hitung summary data
    public function calculateSummary($data)
}
```

### 2. **Export Excel (RekapAbsensiExport)**
```php
class RekapAbsensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    // Data collection
    public function collection()
    
    // Header kolom
    public function headings(): array
    
    // Mapping data per row
    public function map($absensi): array
    
    // Styling tabel
    public function styles(Worksheet $sheet)
    
    // Lebar kolom
    public function columnWidths(): array
    
    // Judul sheet
    public function title(): string
    
    // Event setelah sheet dibuat
    public function registerEvents(): array
}
```

### 3. **Query Filter Logic**
```php
// Query dasar dengan eager loading
$query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
    ->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_selesai])
    ->orderBy('tanggal', 'desc')
    ->orderBy('jam_masuk', 'desc');

// Filter berdasarkan pegawai
if ($request->filled('employee_id')) {
    $pegawai = Pegawai::find($request->employee_id);
    if ($pegawai) {
        $user = User::where('username', $pegawai->nik)->first();
        if ($user) {
            $query->where('user_id', $user->id);
        }
    }
}

// Filter berdasarkan unit kerja
if ($request->filled('unit_kerja_id')) {
    $unitKerja = UnitKerja::find($request->unit_kerja_id);
    if ($unitKerja) {
        $pegawaiIds = Pegawai::where('kode_unit', $unitKerja->kode_unit)->pluck('nik');
        $userIds = User::whereIn('username', $pegawaiIds)->pluck('id');
        $query->whereIn('user_id', $userIds);
    }
}

// Filter berdasarkan status
if ($request->filled('status')) {
    $query->where('status', $request->status);
}
```

## 📱 **User Interface**

### 1. **Halaman Rekap (index.blade.php)**
- Form filter dengan validasi
- Select2 untuk dropdown pegawai dan unit kerja
- Validasi tanggal otomatis
- Tombol Preview dan Generate

### 2. **Halaman Preview (preview.blade.php)**
- Summary cards dengan statistik
- Tabel data dengan pagination
- Tombol download PDF dan Excel
- Responsive design

### 3. **Template PDF (pdf.blade.php)**
- Header dengan informasi periode
- Ringkasan filter aktif
- Summary statistik
- Tabel data dengan styling
- Footer dengan timestamp

## 📊 **Data Structure**

### 1. **Summary Data**
```php
$summary = [
    'total_records' => $data->count(),
    'hadir' => $data->where('status', 'hadir')->count(),
    'terlambat' => $data->where('status', 'terlambat')->count(),
    'alpha' => $data->where('status', 'alpha')->count(),
    'izin' => $data->where('status', 'izin')->count(),
    'sakit' => $data->where('status', 'sakit')->count(),
    'cuti' => $data->where('status', 'cuti')->count(),
    'total_pegawai' => $data->pluck('user_id')->unique()->count(),
    'total_unit_kerja' => $data->pluck('user.pegawai.kode_unit')->unique()->filter()->count(),
    'total_late_minutes' => $totalLateMinutes
];
```

### 2. **Report Data Structure**
```php
$reportData = [
    'data' => $absensiData,
    'periode' => [
        'mulai' => Carbon::parse($request->tanggal_mulai)->format('d F Y'),
        'selesai' => Carbon::parse($request->tanggal_selesai)->format('d F Y'),
        'mulai_raw' => $request->tanggal_mulai,
        'selesai_raw' => $request->tanggal_selesai
    ],
    'filter' => [
        'pegawai' => $request->filled('employee_id') ? Pegawai::find($request->employee_id) : null,
        'unit_kerja' => $request->filled('unit_kerja_id') ? UnitKerja::find($request->unit_kerja_id) : null,
        'status' => $request->status
    ],
    'summary' => $this->calculateSummary($absensiData)
];
```

## 🚀 **Routes**

### 1. **Web Routes**
```php
// rekap absensi
Route::get('/rekap-absensi', [RekapAbsensiController::class, 'index'])->name('admin.rekap-absensi.index');
Route::post('/rekap-absensi/generate', [RekapAbsensiController::class, 'generateRekap'])->name('admin.rekap-absensi.generate');
Route::get('/rekap-absensi/preview', [RekapAbsensiController::class, 'preview'])->name('admin.rekap-absensi.preview');
```

### 2. **Menu Navigation**
```html
<li class="nav-item has-treeview">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-check-circle"></i>
        <p>
            Absensi
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview pl-3">
        <li class="nav-item">
            <a href="{{ route('admin.absensi') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Data Absensi</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.rekap-absensi.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>Rekap Absensi</p>
            </a>
        </li>
    </ul>
</li>
```

## 📋 **Validasi Form**

### 1. **Server-side Validation**
```php
$request->validate([
    'tanggal_mulai' => 'required|date',
    'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
    'employee_id' => 'nullable|exists:pegawais,id',
    'unit_kerja_id' => 'nullable|exists:unit_kerjas,id',
    'status' => 'nullable|in:hadir,terlambat,alpha,izin,sakit,cuti',
    'format' => 'required|in:pdf,excel'
]);
```

### 2. **Client-side Validation**
```javascript
// Validate date range
$('#tanggal_mulai, #tanggal_selesai').change(function() {
    const tanggalMulai = $('#tanggal_mulai').val();
    const tanggalSelesai = $('#tanggal_selesai').val();
    
    if (tanggalMulai && tanggalSelesai && tanggalMulai > tanggalSelesai) {
        alert('Tanggal mulai tidak boleh lebih besar dari tanggal selesai');
        $('#tanggal_mulai').val('');
        $('#tanggal_selesai').val('');
    }
});
```

## 🎨 **Styling dan UI**

### 1. **PDF Styling**
- CSS untuk layout landscape
- Header dengan informasi perusahaan
- Tabel dengan border dan styling
- Status badges dengan warna berbeda
- Summary cards dengan grid layout

### 2. **Excel Styling**
- Header dengan background biru
- Border untuk semua sel
- Auto column width
- Summary section di bawah data
- Footer dengan timestamp

### 3. **Web UI**
- Bootstrap 4 components
- Select2 untuk dropdown
- Responsive design
- Loading states
- Alert notifications

## 📈 **Performance Optimization**

### 1. **Eager Loading**
```php
$query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
```

### 2. **Indexed Columns**
Pastikan kolom berikut memiliki index:
- `absensi.user_id`
- `absensi.tanggal`
- `absensi.status`
- `pegawais.kode_unit`

### 3. **Pagination untuk Preview**
```php
$absensiData = $query->paginate(20);
```

## 🔧 **Dependencies**

### 1. **Required Packages**
```json
{
    "require": {
        "barryvdh/laravel-dompdf": "^3.1",
        "maatwebsite/excel": "^3.1"
    }
}
```

### 2. **Service Providers**
```php
// config/app.php
Barryvdh\DomPDF\ServiceProvider::class,
Maatwebsite\Excel\ExcelServiceProvider::class,
```

### 3. **Facades**
```php
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
```

## 🚀 **Penggunaan**

### 1. **Akses Menu**
1. Login sebagai admin
2. Navigasi ke menu "Absensi" > "Rekap Absensi"
3. Atur filter yang diinginkan

### 2. **Generate Rekap**
1. **Set Periode**: Tentukan tanggal mulai dan selesai
2. **Pilih Filter**: Pegawai, unit kerja, atau status (opsional)
3. **Pilih Format**: PDF atau Excel
4. **Preview**: Klik "Preview" untuk melihat data
5. **Download**: Klik "Generate & Download" untuk mengunduh

### 3. **Filter Combinations**
- **Semua Data**: Kosongkan semua filter
- **Per Pegawai**: Pilih pegawai tertentu
- **Per Unit Kerja**: Pilih unit kerja tertentu
- **Per Status**: Pilih status tertentu
- **Kombinasi**: Gabungkan beberapa filter

## 📊 **Contoh Output**

### 1. **PDF Output**
- Header dengan logo dan informasi
- Ringkasan filter aktif
- Summary statistik dalam grid
- Tabel data dengan styling
- Footer dengan timestamp

### 2. **Excel Output**
- Sheet "Rekap Absensi"
- Header dengan styling
- Data dalam format tabel
- Summary section di bawah
- Auto column width

## 🐛 **Troubleshooting**

### 1. **PDF Tidak Terbentuk**
- Pastikan DomPDF sudah terinstall
- Cek konfigurasi PDF di config/dompdf.php
- Pastikan view template valid

### 2. **Excel Error**
- Pastikan Laravel Excel sudah terinstall
- Cek method export class
- Pastikan data collection valid

### 3. **Filter Tidak Berfungsi**
- Periksa nama parameter di form dan controller
- Pastikan relasi model sudah benar
- Cek validasi request

### 4. **Performance Issue**
- Gunakan pagination untuk data besar
- Optimasi query dengan eager loading
- Pertimbangkan caching untuk data statis

## 📋 **Checklist Implementasi**

- [x] Controller dengan logic filter
- [x] Export class untuk Excel
- [x] PDF template dengan styling
- [x] Web interface dengan form
- [x] Preview functionality
- [x] Routes dan navigation
- [x] Validation (server & client)
- [x] Error handling
- [x] Documentation
- [x] Testing

## 🔄 **Future Enhancements**

### 1. **Fitur Tambahan**
- Export ke format lain (CSV, JSON)
- Scheduled reports
- Email reports
- Custom templates

### 2. **Optimasi**
- Caching untuk data besar
- Background job untuk export
- Compression untuk file besar
- Progress indicator

### 3. **Analytics**
- Charts dan graphs
- Trend analysis
- Comparative reports
- Dashboard integration


