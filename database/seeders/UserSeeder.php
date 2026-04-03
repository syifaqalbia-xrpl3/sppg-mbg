<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin SPPG',
            'username' => 'admin_sppg',
            'password' => Hash::make('Admin@SPPG2026'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Gizi',
            'username' => 'gizi_sppg',
            'password' => Hash::make('Gizi@MBG2026'),
            'role' => 'gizi',
        ]);

        User::create([
            'name' => 'Petugas Pengaduan',
            'username' => 'aduan_sppg',
            'password' => Hash::make('Aduan@MBG2026'),
            'role' => 'pengaduan',
        ]);
    }
}
