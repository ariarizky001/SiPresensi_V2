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
        'keterangan',
        'toleransi'
    ];

    // Cast time fields to string format to avoid Carbon object issues
    protected $casts = [
        'jam_masuk' => 'string',
        'jam_pulang' => 'string',
        'toleransi' => 'integer'
    ];

    // Ensure time values are properly formatted when setting
    public function setJamMasukAttribute($value)
    {
        if ($value instanceof \Carbon\Carbon) {
            $this->attributes['jam_masuk'] = $value->format('H:i:s');
        } else {
            $this->attributes['jam_masuk'] = $value;
        }
    }

    public function setJamPulangAttribute($value)
    {
        if ($value instanceof \Carbon\Carbon) {
            $this->attributes['jam_pulang'] = $value->format('H:i:s');
        } else {
            $this->attributes['jam_pulang'] = $value;
        }
    }
}
