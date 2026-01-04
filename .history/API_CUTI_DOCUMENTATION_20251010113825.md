# API Cuti (Leave Request) Documentation

## Base URL
```
https://your-domain.com/api/cuti
```

## Authentication
All endpoints require authentication using Bearer token in the Authorization header:
```
Authorization: Bearer {your_token}
```

---

## 📋 **1. GET /api/cuti** - Get All Leave Requests

### Description
Mengambil daftar semua permohonan cuti pengguna yang sedang login. **Hanya menampilkan data cuti milik user yang sedang login.**

### Request Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `status` | string | No | Filter berdasarkan status: `pending`, `disetujui`, `ditolak` |
| `start_date` | date (Y-m-d) | No | Filter mulai dari tanggal pengajuan |
| `end_date` | date (Y-m-d) | No | Filter sampai tanggal pengajuan |
| `per_page` | integer | No | Jumlah data per halaman (default: 10) |
| `page` | integer | No | Nomor halaman (default: 1) |

### Example Request
```http
GET /api/cuti?status=pending&start_date=2024-01-01&end_date=2024-12-31&per_page=20
```

### Response
```json
{
    "success": true,
    "message": "Data cuti berhasil diambil",
    "data": {
        "cuti": [
            {
                "id": 1,
                "jenis_pengajuan": "Izin",
                "tanggal_pengajuan": "2024-01-15",
                "tanggal_mulai": "2024-01-20",
                "tanggal_selesai": "2024-01-22",
                "jumlah_hari": 3,
                "keterangan": "Izin untuk keperluan keluarga",
                "status": "pending",
                "status_label": "Menunggu Persetujuan",
                "alasan_penolakan": null,
                "bukti_file": "https://your-domain.com/storage/cuti/cuti_1234567890_1.pdf",
                "created_at": "2024-01-15 10:30:00",
                "updated_at": "2024-01-15 10:30:00"
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 5,
            "per_page": 20,
            "total": 100,
            "from": 1,
            "to": 20
        }
    }
}
```

---

## 📜 **2. GET /api/cuti/history** - Get Leave History with Summary

### Description
Mengambil riwayat permohonan cuti pengguna yang sedang login beserta ringkasan statistik. **Hanya menampilkan data cuti milik user yang sedang login.**

### Request Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `status` | string | No | Filter berdasarkan status: `pending`, `disetujui`, `ditolak` |
| `year` | integer | No | Filter berdasarkan tahun pengajuan (contoh: 2024) |
| `month` | integer | No | Filter berdasarkan bulan pengajuan (1-12) |
| `start_date` | date (Y-m-d) | No | Filter mulai dari tanggal pengajuan |
| `end_date` | date (Y-m-d) | No | Filter sampai tanggal pengajuan |
| `per_page` | integer | No | Jumlah data per halaman (default: 15) |
| `page` | integer | No | Nomor halaman (default: 1) |

### Example Request
```http
GET /api/cuti/history?year=2024&status=disetujui&per_page=20
```

### Response
```json
{
    "success": true,
    "message": "Riwayat cuti berhasil diambil",
    "data": {
        "history": [
            {
                "id": 1,
                "jenis_pengajuan": "Izin",
                "tanggal_pengajuan": "2024-01-15",
                "tanggal_mulai": "2024-01-20",
                "tanggal_selesai": "2024-01-22",
                "jumlah_hari": 3,
                "keterangan": "Izin untuk keperluan keluarga",
                "status": "disetujui",
                "status_label": "Disetujui",
                "alasan_penolakan": null,
                "bukti_file": "https://your-domain.com/storage/cuti/cuti_1234567890_1.pdf",
                "created_at": "2024-01-15 10:30:00",
                "updated_at": "2024-01-16 14:20:00"
            }
        ],
        "summary": {
            "total_requests": 15,
            "pending_requests": 3,
            "approved_requests": 10,
            "rejected_requests": 2,
            "total_days_approved": 25
        },
        "pagination": {
            "current_page": 1,
            "last_page": 3,
            "per_page": 15,
            "total": 45,
            "from": 1,
            "to": 15
        }
    }
}
```

---

## 📄 **3. GET /api/cuti/{id}** - Get Specific Leave Request

### Description
Mengambil detail permohonan cuti berdasarkan ID. **Hanya menampilkan data cuti milik user yang sedang login.**

### URL Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID permohonan cuti (harus milik user yang login) |

### Example Request
```http
GET /api/cuti/1
```

### Response
```json
{
    "success": true,
    "message": "Detail cuti berhasil diambil",
    "data": {
        "id": 1,
        "jenis_pengajuan": "Izin",
        "tanggal_pengajuan": "2024-01-15",
        "tanggal_mulai": "2024-01-20",
        "tanggal_selesai": "2024-01-22",
        "jumlah_hari": 3,
        "keterangan": "Izin untuk keperluan keluarga",
        "status": "pending",
        "status_label": "Menunggu Persetujuan",
        "alasan_penolakan": null,
        "bukti_file": "https://your-domain.com/storage/cuti/cuti_1234567890_1.pdf",
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00",
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        }
    }
}
```

---

## ➕ **4. POST /api/cuti** - Create New Leave Request

### Description
Membuat permohonan cuti baru.

### Request Body (Form Data)
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `jenis_pengajuan` | string | Yes | Jenis cuti: `Izin`, `Sakit`, `Cuti Tahunan`, `Cuti Melahirkan`, `Cuti Khusus` |
| `tanggal_mulai` | date (Y-m-d) | Yes | Tanggal mulai cuti (tidak boleh sebelum hari ini) |
| `tanggal_selesai` | date (Y-m-d) | Yes | Tanggal selesai cuti (tidak boleh sebelum tanggal mulai) |
| `keterangan` | string | Yes | Keterangan/alasan cuti (maksimal 500 karakter) |
| `bukti_file` | file | No | File bukti pendukung (PDF, JPG, JPEG, PNG, maksimal 2MB) |

### Example Request
```http
POST /api/cuti
Content-Type: multipart/form-data

jenis_pengajuan=Izin
tanggal_mulai=2024-01-20
tanggal_selesai=2024-01-22
keterangan=Izin untuk keperluan keluarga
bukti_file=[FILE]
```

### Response
```json
{
    "success": true,
    "message": "Permohonan cuti berhasil dibuat",
    "data": {
        "id": 1,
        "jenis_pengajuan": "Izin",
        "tanggal_pengajuan": "2024-01-15",
        "tanggal_mulai": "2024-01-20",
        "tanggal_selesai": "2024-01-22",
        "jumlah_hari": 3,
        "keterangan": "Izin untuk keperluan keluarga",
        "status": "pending",
        "status_label": "Menunggu Persetujuan",
        "bukti_file": "https://your-domain.com/storage/cuti/cuti_1234567890_1.pdf",
        "created_at": "2024-01-15 10:30:00"
    }
}
```

---

## ✏️ **5. PUT /api/cuti/{id}** - Update Leave Request

### Description
Mengupdate permohonan cuti (hanya jika status masih "pending").

### URL Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID permohonan cuti |

### Request Body (Form Data)
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `jenis_pengajuan` | string | No | Jenis cuti: `Izin`, `Sakit`, `Cuti Tahunan`, `Cuti Melahirkan`, `Cuti Khusus` |
| `tanggal_mulai` | date (Y-m-d) | No | Tanggal mulai cuti |
| `tanggal_selesai` | date (Y-m-d) | No | Tanggal selesai cuti |
| `keterangan` | string | No | Keterangan/alasan cuti |
| `bukti_file` | file | No | File bukti pendukung baru |

### Example Request
```http
PUT /api/cuti/1
Content-Type: multipart/form-data

jenis_pengajuan=Sakit
tanggal_mulai=2024-01-21
tanggal_selesai=2024-01-23
keterangan=Sakit demam
bukti_file=[NEW_FILE]
```

### Response
```json
{
    "success": true,
    "message": "Permohonan cuti berhasil diperbarui",
    "data": {
        "id": 1,
        "jenis_pengajuan": "Sakit",
        "tanggal_pengajuan": "2024-01-15",
        "tanggal_mulai": "2024-01-21",
        "tanggal_selesai": "2024-01-23",
        "jumlah_hari": 3,
        "keterangan": "Sakit demam",
        "status": "pending",
        "status_label": "Menunggu Persetujuan",
        "bukti_file": "https://your-domain.com/storage/cuti/cuti_1234567890_1.pdf",
        "updated_at": "2024-01-16 14:20:00"
    }
}
```

---

## 🗑️ **6. DELETE /api/cuti/{id}** - Delete Leave Request

### Description
Menghapus permohonan cuti (hanya jika status masih "pending").

### URL Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID permohonan cuti |

### Example Request
```http
DELETE /api/cuti/1
```

### Response
```json
{
    "success": true,
    "message": "Permohonan cuti berhasil dihapus",
    "data": null
}
```

---

## 📊 **7. GET /api/cuti/statistics** - Get Leave Statistics

### Description
Mengambil statistik permohonan cuti pengguna.

### Example Request
```http
GET /api/cuti/statistics
```

### Response
```json
{
    "success": true,
    "message": "Statistik cuti berhasil diambil",
    "data": {
        "total": 15,
        "pending": 3,
        "disetujui": 10,
        "ditolak": 2,
        "total_hari_cuti": 25
    }
}
```

---

## 📝 **Status Values**

| Status | Label | Description |
|--------|-------|-------------|
| `pending` | Menunggu Persetujuan | Permohonan sedang menunggu persetujuan admin |
| `disetujui` | Disetujui | Permohonan telah disetujui |
| `ditolak` | Ditolak | Permohonan ditolak |

---

## 📋 **Jenis Pengajuan Values**

| Value | Description |
|-------|-------------|
| `Izin` | Izin untuk keperluan pribadi |
| `Sakit` | Cuti sakit |
| `Cuti Tahunan` | Cuti tahunan |
| `Cuti Melahirkan` | Cuti melahirkan |
| `Cuti Khusus` | Cuti khusus lainnya |

---

## ⚠️ **Error Responses**

### 401 Unauthorized
```json
{
    "success": false,
    "message": "Unauthorized",
    "data": null
}
```

### 404 Not Found
```json
{
    "success": false,
    "message": "Data cuti tidak ditemukan",
    "data": null
}
```

### 422 Validation Error
```json
{
    "success": false,
    "message": "Validasi gagal",
    "data": {
        "errors": {
            "tanggal_mulai": ["Tanggal mulai wajib diisi"],
            "keterangan": ["Keterangan maksimal 500 karakter"]
        }
    }
}
```

### 500 Server Error
```json
{
    "success": false,
    "message": "Terjadi kesalahan: [error message]",
    "data": null
}
```

---

## 🔧 **Implementation Notes for Mobile**

### 1. Authentication
- Gunakan token yang didapat dari login API
- Simpan token di secure storage (Keychain/Keystore)
- Refresh token jika expired

### 2. File Upload
- Untuk upload file bukti, gunakan multipart/form-data
- Validasi file size dan type di client sebelum upload
- Tampilkan progress indicator saat upload

### 3. Date Format
- Selalu gunakan format Y-m-d untuk tanggal
- Validasi tanggal di client sebelum kirim ke server

### 4. Error Handling
- Handle semua response code dengan proper error message
- Tampilkan user-friendly error messages
- Implement retry mechanism untuk network errors

### 5. Offline Support
- Cache data cuti untuk offline viewing
- Queue requests saat offline dan sync saat online

### 6. UI/UX Recommendations
- Tampilkan loading indicator saat request
- Implement pull-to-refresh untuk list
- Gunakan pagination untuk list yang panjang
- Tampilkan status dengan color coding
- Implement search/filter functionality

---

## 📱 **Mobile Implementation Examples**

### **1. Get User's Leave History**
```dart
// Get leave history with filters
Future<Map<String, dynamic>> getLeaveHistory({
  String? status,
  int? year,
  int? month,
  int page = 1,
  int perPage = 15,
}) async {
  var queryParams = <String, String>{
    'page': page.toString(),
    'per_page': perPage.toString(),
  };
  
  if (status != null) queryParams['status'] = status;
  if (year != null) queryParams['year'] = year.toString();
  if (month != null) queryParams['month'] = month.toString();
  
  var uri = Uri.parse('$baseUrl/api/cuti/history').replace(
    queryParameters: queryParams,
  );
  
  var response = await http.get(
    uri,
    headers: {
      'Authorization': 'Bearer $token',
      'Content-Type': 'application/json',
    },
  );
  
  return json.decode(response.body);
}
```

### **2. Get Specific Leave Request**
```dart
// Get detail of specific leave request
Future<Map<String, dynamic>> getLeaveDetail(int leaveId) async {
  var response = await http.get(
    Uri.parse('$baseUrl/api/cuti/$leaveId'),
    headers: {
      'Authorization': 'Bearer $token',
      'Content-Type': 'application/json',
    },
  );
  
  return json.decode(response.body);
}
```

### **3. Create New Leave Request**
```dart
// Create new leave request
Future<Map<String, dynamic>> createLeaveRequest({
  required String jenisPengajuan,
  required DateTime tanggalMulai,
  required DateTime tanggalSelesai,
  required String keterangan,
  File? buktiFile,
}) async {
  var request = http.MultipartRequest(
    'POST',
    Uri.parse('$baseUrl/api/cuti'),
  );
  
  // Add headers
  request.headers['Authorization'] = 'Bearer $token';
  
  // Add fields
  request.fields['jenis_pengajuan'] = jenisPengajuan;
  request.fields['tanggal_mulai'] = tanggalMulai.toIso8601String().split('T')[0];
  request.fields['tanggal_selesai'] = tanggalSelesai.toIso8601String().split('T')[0];
  request.fields['keterangan'] = keterangan;
  
  // Add file if exists
  if (buktiFile != null) {
    request.files.add(await http.MultipartFile.fromPath('bukti_file', buktiFile.path));
  }
  
  var response = await request.send();
  var responseBody = await response.stream.bytesToString();
  
  return json.decode(responseBody);
}
```

### **4. Update Leave Request**
```dart
// Update existing leave request
Future<Map<String, dynamic>> updateLeaveRequest({
  required int leaveId,
  String? jenisPengajuan,
  DateTime? tanggalMulai,
  DateTime? tanggalSelesai,
  String? keterangan,
  File? buktiFile,
}) async {
  var request = http.MultipartRequest(
    'PUT',
    Uri.parse('$baseUrl/api/cuti/$leaveId'),
  );
  
  // Add headers
  request.headers['Authorization'] = 'Bearer $token';
  
  // Add fields only if provided
  if (jenisPengajuan != null) request.fields['jenis_pengajuan'] = jenisPengajuan;
  if (tanggalMulai != null) request.fields['tanggal_mulai'] = tanggalMulai.toIso8601String().split('T')[0];
  if (tanggalSelesai != null) request.fields['tanggal_selesai'] = tanggalSelesai.toIso8601String().split('T')[0];
  if (keterangan != null) request.fields['keterangan'] = keterangan;
  
  // Add file if exists
  if (buktiFile != null) {
    request.files.add(await http.MultipartFile.fromPath('bukti_file', buktiFile.path));
  }
  
  var response = await request.send();
  var responseBody = await response.stream.bytesToString();
  
  return json.decode(responseBody);
}
```

### **5. Delete Leave Request**
```dart
// Delete leave request
Future<Map<String, dynamic>> deleteLeaveRequest(int leaveId) async {
  var response = await http.delete(
    Uri.parse('$baseUrl/api/cuti/$leaveId'),
    headers: {
      'Authorization': 'Bearer $token',
      'Content-Type': 'application/json',
    },
  );
  
  return json.decode(response.body);
}
```

### **6. Get Leave Statistics**
```dart
// Get leave statistics
Future<Map<String, dynamic>> getLeaveStatistics() async {
  var response = await http.get(
    Uri.parse('$baseUrl/api/cuti/statistics'),
    headers: {
      'Authorization': 'Bearer $token',
      'Content-Type': 'application/json',
    },
  );
  
  return json.decode(response.body);
}
```

---

## 🔄 **8. POST /api/cuti/{id}/approve** - Approve Leave Request (Admin Only)

### Description
Menyetujui permohonan cuti dan otomatis membuat absensi untuk periode cuti. **Hanya dapat diakses oleh admin.**

### URL Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID permohonan cuti |

### Example Request
```http
POST /api/cuti/1/approve
Authorization: Bearer {admin_token}
```

### Response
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

---

## ❌ **9. POST /api/cuti/{id}/reject** - Reject Leave Request (Admin Only)

### Description
Menolak permohonan cuti dan menghapus absensi otomatis jika ada. **Hanya dapat diakses oleh admin.**

### URL Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID permohonan cuti |

### Request Body (JSON)
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `alasan_penolakan` | string | Yes | Alasan penolakan (maksimal 500 karakter) |

### Example Request
```http
POST /api/cuti/1/reject
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "alasan_penolakan": "Jadwal kerja tidak memungkinkan untuk periode tersebut"
}
```

### Response
```json
{
    "success": true,
    "message": "Permohonan cuti berhasil ditolak",
    "data": {
        "id": 1,
        "status": "ditolak",
        "status_label": "Ditolak",
        "alasan_penolakan": "Jadwal kerja tidak memungkinkan untuk periode tersebut",
        "updated_at": "2024-01-16 14:20:00"
    }
}
```

---

## 📊 **10. GET /api/cuti/{id}/absensi** - Get Attendance Records for Leave

### Description
Mengambil data absensi yang otomatis dibuat untuk permohonan cuti tertentu.

### URL Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID permohonan cuti |

### Example Request
```http
GET /api/cuti/1/absensi
Authorization: Bearer {user_token}
```

### Response
```json
{
    "success": true,
    "message": "Data absensi untuk cuti berhasil diambil",
    "data": {
        "cuti_id": 1,
        "cuti_status": "disetujui",
        "absensi_records": [
            {
                "id": 10,
                "tanggal": "2024-01-20",
                "status": "cuti",
                "keterangan": "Auto-generated absensi untuk Cuti Tahunan - Liburan keluarga (Cuti ID: 1, Tanggal: 20/01/2024)",
                "created_at": "2024-01-15 10:30:00"
            },
            {
                "id": 11,
                "tanggal": "2024-01-21",
                "status": "cuti",
                "keterangan": "Auto-generated absensi untuk Cuti Tahunan - Liburan keluarga (Cuti ID: 1, Tanggal: 21/01/2024)",
                "created_at": "2024-01-15 10:30:00"
            }
        ],
        "total_records": 2
    }
}
```

---

## 🤖 **Auto Absensi System**

### Description
Sistem otomatis yang membuat rekaman absensi ketika permohonan cuti disetujui.

### How It Works
1. **When Leave Approved**: Otomatis membuat rekaman absensi untuk setiap hari dalam periode cuti
2. **Status Mapping**: Jenis pengajuan dipetakan ke status absensi:
   - `Izin` → `izin` (case insensitive)
   - `Sakit` → `sakit` (case insensitive)
   - `Cuti Tahunan/Melahirkan/Khusus` → `cuti` (case insensitive)
   - Pattern matching untuk fleksibilitas (berisi "izin" → `izin`, dll)
3. **When Leave Rejected**: Menghapus rekaman absensi otomatis yang sudah dibuat
4. **When Leave Updated**: Memperbarui rekaman absensi sesuai perubahan

### Auto-Generated Attendance Fields
| Field | Value | Description |
|-------|-------|-------------|
| `user_id` | From cuti | ID user pemohon cuti |
| `tanggal` | Each day in period | Tanggal dalam periode cuti |
| `jam_masuk` | `null` | Tidak ada jam masuk |
| `jam_pulang` | `null` | Tidak ada jam pulang |
| `status` | Mapped from cuti type | Status sesuai jenis cuti |
| `keterangan` | Auto-generated | Keterangan dengan referensi cuti ID |
| `lokasi_masuk` | `null` | Tidak ada lokasi |
| `lokasi_pulang` | `null` | Tidak ada lokasi |

### Example Auto-Generated Keterangan
```
"Auto-generated absensi untuk Cuti Tahunan - Liburan keluarga (Cuti ID: 1, Tanggal: 20/01/2024)"
```

---

## 🔗 **Related Endpoints**

- **Login**: `POST /api/login`
- **Profile**: `GET /api/me`
- **Absensi**: `GET /api/absensi/history`
- **Izin**: `GET /api/izin/`

---

**Last Updated**: January 2024
**Version**: 1.0
