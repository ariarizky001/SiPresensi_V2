<?php

// app/Models/PesanWhatsapp.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanWhatsapp extends Model
{
    protected $table = 'pesan_whatsapp';
    protected $fillable = ['pegawai_id', 'pesan', 'status'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}
