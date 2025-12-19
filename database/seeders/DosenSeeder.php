<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $dosens = [
            // FILKOM
            [
                'nip' => '197805042005011001',
                'nama' => 'Aditya Rachmat',
                'email' => 'rachmadi.aditya@ub.ac.id',
                'no_hp' => '081234567891',
                'departemen' => 'Sistem Informasi',
                'prodi' => 'Pendidikan Teknologi Informasi',
                'gelar_depan' => 'Ir.',
                'gelar_belakang' => 'S.ST., M.TI.',
                'status' => 'aktif',
            ],
            [
                'nip' => '198203152008012002',
                'nama' => 'Admaja Dwi Herlambang',
                'email' => 'herlambang@ub.ac.id',
                'no_hp' => '081234567892',
                'departemen' => 'Sistem Informasi',
                'prodi' => 'Pendidikan Teknologi Informasii',
                'gelar_depan' => 'Ir.',
                'gelar_belakang' => ' S.Pd., M.Pd.',
                'status' => 'aktif',
            ],
            [
                'nip' => '198907102012031003',
                'nama' => 'Admaja Dwi Herlamba',
                'email' => 'alfi.nurrusydi@ub.ac.id',
                'no_hp' => '081234567893',
                'departemen' => 'Sistem Informasi',
                'prodi' => 'Sistem Informasi',
                'gelar_depan' => null,
                'gelar_belakang' => ' S.Si., M.Sc.',
                'status' => 'aktif',
            ],
            
        ];

        foreach ($dosens as $dosen) {
            Dosen::create($dosen);
        }
    }
}