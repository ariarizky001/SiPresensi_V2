<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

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

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'jam_masuk' => 'datetime',
        'jam_pulang' => 'datetime',
        'toleransi' => 'integer'
    ];

    /**
     * Get the formatted jam_masuk.
     */
    public function getJamMasukAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('H:i:s') : null;
    }

    /**
     * Get the formatted jam_pulang.
     */
    public function getJamPulangAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('H:i:s') : null;
    }

    /**
     * Set the jam_masuk.
     */
    public function setJamMasukAttribute($value)
    {
        $this->attributes['jam_masuk'] = $value ? Carbon::parse($value)->format('H:i:s') : null;
    }

    /**
     * Set the jam_pulang.
     */
    public function setJamPulangAttribute($value)
    {
        $this->attributes['jam_pulang'] = $value ? Carbon::parse($value)->format('H:i:s') : null;
    }
}
