<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrationController extends Controller
{
    public function addMissingColumns()
    {
        try {
            // Tambahkan kolom tanggal_mulai jika belum ada
            if (!Schema::hasColumn('cuti', 'tanggal_mulai')) {
                DB::statement('ALTER TABLE cuti ADD COLUMN tanggal_mulai DATE NULL AFTER tanggal_pengajuan');
                echo "Kolom tanggal_mulai berhasil ditambahkan.<br>";
            } else {
                echo "Kolom tanggal_mulai sudah ada.<br>";
            }

            // Tambahkan kolom tanggal_selesai jika belum ada
            if (!Schema::hasColumn('cuti', 'tanggal_selesai')) {
                DB::statement('ALTER TABLE cuti ADD COLUMN tanggal_selesai DATE NULL AFTER tanggal_mulai');
                echo "Kolom tanggal_selesai berhasil ditambahkan.<br>";
            } else {
                echo "Kolom tanggal_selesai sudah ada.<br>";
            }

            // Tambahkan kolom jumlah_hari jika belum ada
            if (!Schema::hasColumn('cuti', 'jumlah_hari')) {
                DB::statement('ALTER TABLE cuti ADD COLUMN jumlah_hari INT DEFAULT 1 AFTER tanggal_selesai');
                echo "Kolom jumlah_hari berhasil ditambahkan.<br>";
            } else {
                echo "Kolom jumlah_hari sudah ada.<br>";
            }

            // Tambahkan kolom bukti_file jika belum ada
            if (!Schema::hasColumn('cuti', 'bukti_file')) {
                DB::statement('ALTER TABLE cuti ADD COLUMN bukti_file VARCHAR(255) NULL AFTER keterangan');
                echo "Kolom bukti_file berhasil ditambahkan.<br>";
            } else {
                echo "Kolom bukti_file sudah ada.<br>";
            }

            return "Migrasi berhasil dijalankan!";
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
}
