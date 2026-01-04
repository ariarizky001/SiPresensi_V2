<?php

namespace Database\Seeders;

use App\Models\LokasiKantor;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        LokasiKantoriKantor::create([
            'kota' => 'Tenetur Nostrum',
            'alamat' => 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Accusantium, vero.',
            'latitude' => -7.313151173243561,
            'longitude' => 112.72715491471567,
            'radius' => 33,
            'is_used' => true,
        ]);
    }
}
