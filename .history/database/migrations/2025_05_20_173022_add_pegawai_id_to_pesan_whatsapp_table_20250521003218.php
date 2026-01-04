<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pesan_whatsapp', function (Blueprint $table) {
            if (!Schema::hasColumn('pesan_whatsapp', 'pegawai_id')) {
                $table->unsignedBigInteger('pegawai_id')->after('id');
            }

            // Pastikan hanya menambahkan foreign key kalau kolom sudah ada
            $table->foreign('pegawai_id')->references('id')->on('pegawais')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('pesan_whatsapp', function (Blueprint $table) {
            $table->dropForeign(['pegawai_id']);
            $table->dropColumn('pegawai_id');
        });
    }
};
