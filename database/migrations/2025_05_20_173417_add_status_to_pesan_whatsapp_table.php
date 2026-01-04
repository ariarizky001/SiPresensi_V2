<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pesan_whatsapp', function (Blueprint $table) {
            if (!Schema::hasColumn('pesan_whatsapp', 'status')) {
                $table->string('status')->default('tertunda')->after('pesan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesan_whatsapp', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
