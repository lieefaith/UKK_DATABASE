<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Apotek',
            'email' => 'admin@apotek.com',
            'password' => bcrypt('admin123'),
            'jabatan' => 'admin',
        ]);

        // Apoteker
        User::create([
            'name' => 'Apoteker Apotek',
            'email' => 'apoteker@apotek.com',
            'password' => bcrypt('apoteker123'),
            'jabatan' => 'apoteker',
        ]);

        // Kasir
        User::create([
            'name' => 'Kasir Apotek',
            'email' => 'kasir@apotek.com',
            'password' => bcrypt('kasir123'),
            'jabatan' => 'kasir',
        ]);

        // Karyawan
        User::create([
            'name' => 'Karyawan Apotek',
            'email' => 'karyawan@apotek.com',
            'password' => bcrypt('karyawan123'),
            'jabatan' => 'karyawan',
        ]);

        // Pemilik
        User::create([
            'name' => 'Pemilik Apotek',
            'email' => 'pemilik@apotek.com',
            'password' => bcrypt('pemilik123'),
            'jabatan' => 'pemilik',
        ]);

        $this->command->info('Seeder User berhasil dijalankan!');
        $this->command->info('Admin: admin@apotek.com / admin123');
        $this->command->info('Apoteker: apoteker@apotek.com / apoteker123');
        $this->command->info('Kasir: kasir@apotek.com / kasir123');
        $this->command->info('Karyawan: karyawan@apotek.com / karyawan123');
        $this->command->info('Pemilik: pemilik@apotek.com / pemilik123');
    }
}