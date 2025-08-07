<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama_lengkap' => 'Admin Xyrust',
            'email' => 'admin@gmail.com',
            'nomor_meteran' => 'ADM001',
            'alamat' => 'Kantor PLN',
            'id_daya' => 1,
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}
