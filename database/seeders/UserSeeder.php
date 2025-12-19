<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Sefina Ayu',
                'email' => 'sefina@student.ub.ac.id',
                'nim' => '225150200111001',
                'fakultas' => 'Sistem Informasi',
                'pr odi' => 'Teknologi Informasi',
                'no_telp' => '081234567890',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@student.ub.ac.id',
                'nim' => '225150200111002',
                'fakultas' => 'Teknik Informatika',
                'prodi' => 'Teknik Komputer',
                'no_telp' => '081234567891',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@student.ub.ac.id',
                'nim' => '225150200111003',
                'fakultas' => 'Sistem Informasi',
                'prodi' => 'Sistem Informasi',
                'no_telp' => '081234567892',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}