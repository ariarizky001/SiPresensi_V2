<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawais';

    protected $fillable = ['nik', 'nama', 'foto', 'jabatan', 'telepon', 'email', 'kode_unit'];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Ketika pegawai dihapus, hapus juga data user terkait
        static::deleting(function ($pegawai) {
            $user = User::where('username', $pegawai->nik)->first();
            if ($user) {
                $user->delete();
            }
        });
    }

    /**
     * Get the user associated with the pegawai.
     */
    public function user()
    {
        return $this->hasOne(User::class, 'username', 'nik');
    }

    /**
     * Get the unit kerja that this pegawai belongs to.
     */
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'kode_unit', 'kode_unit');
    }
}
