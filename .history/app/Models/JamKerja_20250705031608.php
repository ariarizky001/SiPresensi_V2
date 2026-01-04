<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JamKerja extends Model
{
    protected $table = 'jam_kerja'; // Sesuaikan dengan nama tabel migrasi kamu
    protected $fillable = [
        'hari',
        'jam_masuk',
        'jam_pulang',
        'status',
        'keterangan'
    ];

    // Cast time fields to proper format
    protected $casts = [
        'jam_masuk' => 'datetime:H:i:s',
        'jam_pulang' => 'datetime:H:i:s',
    ];
}
