<?php

namespace Database\Seeders;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin Portal', 'password' => 'password']
        );

        Biodata::updateOrCreate(
            ['nim' => '21300001'],
            [
                'user_id' => $admin->id,
                'nama_lengkap' => 'Admin Portal',
                'program_studi' => 'D3 Teknik Informatika',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2003-01-15',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Pendidikan No. 1, Kota Bandung',
            ]
        );

        $samples = [
            [
                'name' => 'Rafa Pratama',
                'email' => 'rafa@example.com',
                'nim' => '21300002',
                'program_studi' => 'D3 Sistem Informasi',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2003-05-20',
                'no_hp' => '081298765432',
                'alamat' => 'Jl. Merdeka No. 10, Kota Jakarta',
            ],
            [
                'name' => 'Siti Aisyah',
                'email' => 'siti@example.com',
                'nim' => '21300003',
                'program_studi' => 'D3 Manajemen Informatika',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2003-09-08',
                'no_hp' => '081212345678',
                'alamat' => 'Jl. Diponegoro No. 25, Kota Surabaya',
            ],
        ];

        foreach ($samples as $sample) {
            $user = User::firstOrCreate(
                ['email' => $sample['email']],
                ['name' => $sample['name'], 'password' => 'password']
            );

            Biodata::updateOrCreate(
                ['nim' => $sample['nim']],
                [
                    'user_id' => $user->id,
                    'nama_lengkap' => $sample['name'],
                    'program_studi' => $sample['program_studi'],
                    'jenis_kelamin' => $sample['jenis_kelamin'],
                    'tanggal_lahir' => $sample['tanggal_lahir'],
                    'no_hp' => $sample['no_hp'],
                    'alamat' => $sample['alamat'],
                ]
            );
        }
    }
}
