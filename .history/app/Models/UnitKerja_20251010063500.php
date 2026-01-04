<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasFactory;

    protected $table = 'unit_kerjas';

    protected $fillable = [
        'kode_unit',
        'nama_unit',
        'deskripsi',
        'status'
    ];

    protected $casts = [
        'status' => 'string'
    ];

    /**
     * Get the pegawai that belong to this unit kerja.
     */
    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'kode_unit', 'kode_unit');
    }

    /**
     * Scope untuk unit kerja yang aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
