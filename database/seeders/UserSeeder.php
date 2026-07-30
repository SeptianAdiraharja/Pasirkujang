<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Perguruan',
            'email' => 'admin@pasirkujang.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Pelatih Penguji',
            'email' => 'pelatih@pasirkujang.test',
            'password' => Hash::make('pelatih123'),
            'role' => 'pelatih',
        ]);
    }
}