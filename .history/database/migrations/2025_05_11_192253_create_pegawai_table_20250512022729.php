<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->unique();
            $table->string('nama');
            $table->string('foto')->nullable();
            $table->string('jabatan');
            $table->string('telepon');
            $table->string('email')->unique();
            $table->string('departemen_kode');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down()
{
    Schema::table('pegawai', function (Blueprint $table) {
        $table->dropColumn('departemen_kode');
    });
}
};
