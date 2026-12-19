<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Master Data Kertas
        $this->call([
            JenisKertasSeeder::class,
        ]);

        // 2. Buat Akun SuperAdmin Utama
        User::firstOrCreate(
            ['email' => 'superadmin_240441100085@gmail.com'],
            [
                'name' => 'SuperAdmin PrintLab',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'status' => 'aktif',
            ]
        );

        // 3. Buat Akun Admin (Kasir / Verifikator)
        User::firstOrCreate(
            ['email' => 'admin_240441100085@gmail.com'],
            [
                'name' => 'Admin PrintLab',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );
    }
}
