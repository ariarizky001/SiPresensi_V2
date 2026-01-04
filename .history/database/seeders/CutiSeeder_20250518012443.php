<?php

use Illuminate\Database\Seeder;
use App\Models\Cuti;
use App\Models\User;

class CutiSeeder extends Seeder
{
    public function run()
    {
        $user1 = User::where('email', 'andi@example.com')->first();
        $user2 = User::where('email', 'siti@example.com')->first();

        Cuti::create([
            'user_id' => $user1->id,
            'jenis' => 'Izin',
            'tanggal_pengajuan' => now()->toDateString(),
            'keterangan' => 'Menghadiri acara keluarga',
            'status' => 'Menunggu'
        ]);

        Cuti::create([
            'user_id' => $user2->id,
            'jenis' => 'Sakit',
            'tanggal_pengajuan' => now()->subDay()->toDateString(),
            'keterangan' => 'Demam tinggi',
            'status' => 'Menunggu'
        ]);
    }
}
