<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummySeederUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData=[
            [
                'name'=> 'mas admin',
                'email'=> 'admin@gmail.com',
                'role'=> 'admin',
                'password'=> bcrypt('12345678')
            ],
            [
                'name'=> 'mas admin',
                'email'=> 'admin@gmail.com',
                'role'=> 'admin',
                'password'=> bcrypt('12345678')
            ],
        ];
    }
}
