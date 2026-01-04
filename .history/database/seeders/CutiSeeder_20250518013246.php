<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cuti;
use App\Models\User;

class CutiSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil beberapa user dengan role "user"
        $users = User::where('role', 'user')->get();

        foreach ($users as $user) {
            Cuti::create([
                'user_id' => $user->id,
                'jenis_pengajuan' => 'Izin',
                'tanggal_pengajuan' => now()->subDays(rand(1, 10))->format('Y-m-d'),
                'keterangan' => 'Cuti karena urusan keluarga.',
                'status' => 'pending',
            ]);
        }
    }
}
