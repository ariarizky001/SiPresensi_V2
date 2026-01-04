<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApiToken;

class ApiTokensTableSeeder extends Seeder
{
    public function run()
    {
        ApiToken::updateOrCreate(
            ['service' => 'fonnte'],
            ['token' => 'WP2hJ8zkgXXzkEacHcSd'] // Ganti dengan token yang valid
        );
    }
}
