<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pegawai extends Model
{
     protected $table = 'pegawais'; // <- Tambahkan baris ini
    use HasFactory;
    protected $fillable = ['nik', 'nama', 'foto', 'jabatan', 'telepon', 'email'];

}
