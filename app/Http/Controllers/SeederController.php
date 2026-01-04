<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class SeederController extends Controller
{
    public function runCutiWithFileSeeder()
    {
        try {
            // Pastikan direktori uploads/cuti ada
            if (!File::exists(storage_path('app/public/uploads/cuti'))) {
                File::makeDirectory(storage_path('app/public/uploads/cuti'), 0755, true);
            }

            // Buat file PDF contoh
            $pdfContent = '%PDF-1.4
1 0 obj
<< /Type /Catalog
/Outlines 2 0 R
/Pages 3 0 R
>>
endobj

2 0 obj
<< /Type /Outlines
/Count 0
>>
endobj

3 0 obj
<< /Type /Pages
/Kids [4 0 R]
/Count 1
>>
endobj

4 0 obj
<< /Type /Page
/Parent 3 0 R
/MediaBox [0 0 612 792]
/Contents 5 0 R
/Resources << /ProcSet 6 0 R
/Font << /F1 7 0 R >>
>>
>>
endobj

5 0 obj
<< /Length 73 >>
stream
BT
/F1 24 Tf
100 700 Td
(Bukti Cuti - Dokumen Contoh) Tj
ET
endstream
endobj

6 0 obj
[/PDF /Text]
endobj

7 0 obj
<< /Type /Font
/Subtype /Type1
/Name /F1
/BaseFont /Helvetica
/Encoding /MacRomanEncoding
>>
endobj

xref
0 8
0000000000 65535 f
0000000009 00000 n
0000000074 00000 n
0000000120 00000 n
0000000179 00000 n
0000000364 00000 n
0000000466 00000 n
0000000496 00000 n
trailer
<< /Size 8
/Root 1 0 R
>>
startxref
625
%%EOF';

            // Simpan file PDF contoh
            $fileName1 = 'contoh_bukti_cuti_1.pdf';
            $fileName2 = 'contoh_bukti_cuti_2.pdf';

            Storage::disk('public')->put('uploads/cuti/' . $fileName1, $pdfContent);
            Storage::disk('public')->put('uploads/cuti/' . $fileName2, $pdfContent);

            // Ambil user dengan role "user"
            $users = User::where('role', 'user')->take(2)->get();

            if ($users->count() > 0) {
                // Data cuti pertama
                DB::table('cuti')->insert([
                    'user_id' => $users[0]->id,
                    'jenis_pengajuan' => 'Cuti Tahunan',
                    'tanggal_pengajuan' => now()->subDays(5)->format('Y-m-d'),
                    'tanggal_mulai' => now()->addDays(2)->format('Y-m-d'),
                    'tanggal_selesai' => now()->addDays(6)->format('Y-m-d'),
                    'jumlah_hari' => 5,
                    'keterangan' => 'Cuti liburan keluarga',
                    'bukti_file' => 'uploads/cuti/' . $fileName1,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Data cuti kedua jika ada user kedua
                if ($users->count() > 1) {
                    DB::table('cuti')->insert([
                        'user_id' => $users[1]->id,
                        'jenis_pengajuan' => 'Cuti Sakit',
                        'tanggal_pengajuan' => now()->subDays(3)->format('Y-m-d'),
                        'tanggal_mulai' => now()->format('Y-m-d'),
                        'tanggal_selesai' => now()->addDays(3)->format('Y-m-d'),
                        'jumlah_hari' => 4,
                        'keterangan' => 'Cuti sakit dengan surat dokter',
                        'bukti_file' => 'uploads/cuti/' . $fileName2,
                        'status' => 'pending',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                return "Data cuti dengan bukti file berhasil dibuat!";
            } else {
                return "Tidak ada user dengan role 'user'. Tambahkan user terlebih dahulu.";
            }
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
}
