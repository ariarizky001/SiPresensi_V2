<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cuti', function (Blueprint $table) {
            // Cek apakah kolom tanggal_mulai belum ada
            if (!Schema::hasColumn('cuti', 'tanggal_mulai')) {
                $table->date('tanggal_mulai')->nullable()->after('tanggal_pengajuan');
            }

            // Cek apakah kolom tanggal_selesai belum ada
            if (!Schema::hasColumn('cuti', 'tanggal_selesai')) {
                $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
            }

            // Cek apakah kolom jumlah_hari belum ada
            if (!Schema::hasColumn('cuti', 'jumlah_hari')) {
                $table->integer('jumlah_hari')->default(1)->after('tanggal_selesai');
            }

            // Cek apakah kolom bukti_file belum ada
            if (!Schema::hasColumn('cuti', 'bukti_file')) {
                $table->string('bukti_file')->nullable()->after('keterangan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cuti', function (Blueprint $table) {
            $table->dropColumn(['tanggal_mulai', 'tanggal_selesai', 'jumlah_hari', 'bukti_file']);
        });
    }
};
