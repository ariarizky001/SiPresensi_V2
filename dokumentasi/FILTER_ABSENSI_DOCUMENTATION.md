# 🔍 Filter Absensi System Documentation

## Overview
Sistem filter absensi yang memungkinkan admin untuk mencari dan memfilter data absensi berdasarkan berbagai kriteria seperti pegawai, unit kerja, rentang tanggal, dan status.

## 🎯 **Fitur Filter**

### 1. **Filter Pegawai**
- Dropdown pencarian dengan Select2
- Pencarian berdasarkan nama dan NIK
- Opsi "Semua Pegawai" untuk menampilkan semua data

### 2. **Filter Unit Kerja**
- Dropdown unit kerja yang aktif
- Filter berdasarkan unit kerja pegawai
- Opsi "Semua Unit Kerja" untuk menampilkan semua data

### 3. **Filter Status**
- Filter berdasarkan status absensi:
  - `hadir` - Hadir tepat waktu atau dalam toleransi
  - `terlambat` - Terlambat lebih dari toleransi
  - `alpha` - Tidak ada absen masuk
  - `izin` - Status izin
  - `sakit` - Status sakit
  - `cuti` - Status cuti

### 4. **Filter Rentang Tanggal**
- **Tanggal Mulai**: Filter data dari tanggal tertentu
- **Tanggal Selesai**: Filter data sampai tanggal tertentu
- Validasi otomatis untuk memastikan tanggal mulai tidak lebih besar dari tanggal selesai
- Default value: Tanggal mulai = hari pertama bulan ini, Tanggal selesai = hari ini

## 🔧 **Implementasi Teknis**

### 1. **Controller Logic**
```php
public function index(Request $request)
{
    // Query dasar dengan eager loading
    $query = Absensi::with(['user', 'user.pegawai', 'user.pegawai.unitKerja'])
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

    // Filter berdasarkan rentang tanggal
    if ($request->filled('tanggal_mulai')) {
        $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
    }

    if ($request->filled('tanggal_selesai')) {
        $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
    }

    // Filter berdasarkan status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Pagination dengan parameter filter
    $absensi = $query->paginate(15)->appends($request->query());
}
```

### 2. **View Structure**
```html
<!-- Filter Toggle Button -->
<button class="btn btn-outline-primary btn-sm" type="button" data-toggle="collapse" data-target="#filterCollapse">
    <i class="fas fa-filter"></i> Filter
</button>

<!-- Filter Form -->
<div class="collapse" id="filterCollapse">
    <form action="{{ route('admin.absensi') }}" method="GET" id="filterForm">
        <div class="row">
            <!-- Filter Pegawai -->
            <div class="col-md-3 mb-3">
                <label for="employee_id">Pilih Pegawai</label>
                <select class="form-control select2" name="employee_id" id="employee_id">
                    <option value="">Semua Pegawai</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->nama }} - {{ $employee->nik }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Unit Kerja -->
            <div class="col-md-3 mb-3">
                <label for="unit_kerja_id">Unit Kerja</label>
                <select class="form-control select2" name="unit_kerja_id" id="unit_kerja_id">
                    <option value="">Semua Unit Kerja</option>
                    @foreach($unitKerjas as $unitKerja)
                        <option value="{{ $unitKerja->id }}">{{ $unitKerja->nama_unit }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div class="col-md-2 mb-3">
                <label for="status">Status</label>
                <select class="form-control" name="status" id="status">
                    <option value="">Semua Status</option>
                    @foreach($statusOptions as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Tanggal -->
            <div class="col-md-2 mb-3">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input type="date" class="form-control" name="tanggal_mulai" id="tanggal_mulai">
            </div>

            <div class="col-md-2 mb-3">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input type="date" class="form-control" name="tanggal_selesai" id="tanggal_selesai">
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Cari
                </button>
                <button type="button" class="btn btn-secondary" onclick="resetFilter()">
                    <i class="fas fa-undo"></i> Reset
                </button>
            </div>
        </div>
    </form>
</div>
```

### 3. **JavaScript Functionality**
```javascript
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        allowClear: true,
        width: '100%'
    });

    // Set default date values
    if (!$('#tanggal_mulai').val()) {
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        $('#tanggal_mulai').val(firstDay.toISOString().split('T')[0]);
    }

    if (!$('#tanggal_selesai').val()) {
        const today = new Date();
        $('#tanggal_selesai').val(today.toISOString().split('T')[0]);
    }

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
});

// Function to reset filter
function resetFilter() {
    $('#filterForm')[0].reset();
    $('.select2').val(null).trigger('change');
    
    // Set default dates
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    $('#tanggal_mulai').val(firstDay.toISOString().split('T')[0]);
    $('#tanggal_selesai').val(today.toISOString().split('T')[0]);
    
    // Submit form to reload page
    $('#filterForm').submit();
}
```

## 📊 **Tabel Data Absensi**

### Kolom Tabel
1. **No** - Nomor urut
2. **Nama** - Nama pegawai
3. **Unit Kerja** - Unit kerja pegawai
4. **Tanggal** - Tanggal absensi
5. **Jam Masuk** - Jam masuk aktual
6. **Jam Pulang** - Jam pulang aktual
7. **Status** - Status absensi dengan badge warna
8. **Jadwal Masuk** - Jadwal masuk yang dijadwalkan
9. **Action** - Tombol detail, edit, hapus

### Badge Status
- **Hadir**: Badge hijau (`badge-success`)
- **Terlambat**: Badge kuning (`badge-warning`)
- **Izin**: Badge biru (`badge-info`)
- **Alpha/Sakit/Cuti**: Badge merah (`badge-danger`)

## 🔄 **Filter Summary**

Sistem menampilkan ringkasan filter aktif:
```html
@if(request()->hasAny(['employee_id', 'unit_kerja_id', 'tanggal_mulai', 'tanggal_selesai', 'status']))
    <div class="alert alert-info">
        <strong>Filter Aktif:</strong>
        @if(request('employee_id'))
            Pegawai: <strong>{{ $employees->find(request('employee_id'))->nama }}</strong>
        @endif
        @if(request('unit_kerja_id'))
            Unit Kerja: <strong>{{ $unitKerjas->find(request('unit_kerja_id'))->nama_unit }}</strong>
        @endif
        @if(request('status'))
            Status: <strong>{{ $statusOptions[request('status')] }}</strong>
        @endif
        @if(request('tanggal_mulai') || request('tanggal_selesai'))
            Periode: <strong>{{ request('tanggal_mulai') ?? 'Awal' }} s/d {{ request('tanggal_selesai') ?? 'Sekarang' }}</strong>
        @endif
    </div>
@endif
```

## 📱 **User Experience**

### 1. **Filter Toggle**
- Tombol "Filter" untuk menampilkan/menyembunyikan form filter
- Otomatis terbuka jika ada filter aktif
- Tombol "Reset" muncul jika ada filter aktif

### 2. **Default Values**
- Tanggal mulai: Hari pertama bulan ini
- Tanggal selesai: Hari ini
- Select2 dengan placeholder yang jelas

### 3. **Validation**
- Validasi tanggal: Tanggal mulai tidak boleh lebih besar dari tanggal selesai
- Alert otomatis jika validasi gagal

### 4. **Responsive Design**
- Layout responsive dengan Bootstrap grid
- Select2 yang mobile-friendly
- Tabel dengan horizontal scroll pada layar kecil

## 🚀 **Penggunaan**

### 1. **Akses Menu**
1. Login sebagai admin
2. Navigasi ke menu "Absensi"
3. Klik tombol "Filter" untuk menampilkan form filter

### 2. **Menggunakan Filter**
1. **Pilih Pegawai**: Gunakan dropdown untuk memilih pegawai tertentu
2. **Pilih Unit Kerja**: Filter berdasarkan unit kerja
3. **Pilih Status**: Filter berdasarkan status absensi
4. **Set Tanggal**: Tentukan rentang tanggal
5. **Klik Cari**: Submit filter dan tampilkan hasil

### 3. **Reset Filter**
- Klik tombol "Reset" untuk menghapus semua filter
- Atau klik tombol "Reset" di header untuk kembali ke halaman tanpa filter

## 🔧 **Maintenance**

### 1. **Menambah Filter Baru**
Untuk menambah filter baru:
1. Tambahkan field di form filter
2. Tambahkan logic di controller
3. Update query dengan kondisi baru
4. Update filter summary

### 2. **Mengubah Default Values**
Ubah default values di JavaScript:
```javascript
// Ubah default tanggal mulai
const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
$('#tanggal_mulai').val(firstDay.toISOString().split('T')[0]);
```

### 3. **Menambah Status Baru**
Tambahkan status baru di controller:
```php
$statusOptions = [
    'hadir' => 'Hadir',
    'terlambat' => 'Terlambat',
    'alpha' => 'Alpha',
    'izin' => 'Izin',
    'sakit' => 'Sakit',
    'cuti' => 'Cuti',
    'status_baru' => 'Status Baru' // Tambahkan di sini
];
```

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

### 3. **Pagination**
```php
$absensi = $query->paginate(15)->appends($request->query());
```

## 🐛 **Troubleshooting**

### 1. **Filter Tidak Berfungsi**
- Periksa nama parameter di form dan controller
- Pastikan method `filled()` digunakan dengan benar
- Cek relasi model sudah benar

### 2. **Select2 Tidak Muncul**
- Pastikan CSS dan JS Select2 sudah dimuat
- Cek konflik dengan library lain
- Pastikan elemen memiliki class `select2`

### 3. **Date Validation Error**
- Pastikan format tanggal sesuai dengan input type="date"
- Cek JavaScript date validation
- Pastikan timezone sudah benar

## 📋 **Checklist Implementasi**

- [x] Controller dengan logic filter
- [x] View dengan form filter
- [x] JavaScript untuk Select2 dan validasi
- [x] CSS untuk styling
- [x] Filter summary
- [x] Reset functionality
- [x] Responsive design
- [x] Error handling
- [x] Documentation
- [x] Testing


