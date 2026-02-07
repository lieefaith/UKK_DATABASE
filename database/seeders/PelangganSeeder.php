<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pelanggan')->insert([
            [
                'nama_pelanggan' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'kata_kunci' => 'budi123', // ✅ Password biasa, maksimal 15 karakter
                'no_telp' => '08123456789',
                'alamat1' => 'Jl. Mawar No. 10',
                'kota1' => 'Bogor',
                'propinsi1' => 'Jawa Barat',
                'kodepos1' => '16111',
                'alamat2' => null,
                'kota2' => null,
                'propinsi2' => null,
                'kodepos2' => null,
                'alamat3' => null,
                'kota3' => null,
                'propinsi3' => null,
                'kodepos3' => null,
                'foto' => 'default.png',
                'url_ktp' => 'ktp_budi.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pelanggan' => 'Siti Aminah',
                'email' => 'siti@gmail.com',
                'kata_kunci' => 'siti123', // ✅ Password biasa
                'no_telp' => '08234567890',
                'alamat1' => 'Jl. Melati No. 5',
                'kota1' => 'Jakarta',
                'propinsi1' => 'DKI Jakarta',
                'kodepos1' => '10110',
                'alamat2' => null,
                'kota2' => null,
                'propinsi2' => null,
                'kodepos2' => null,
                'alamat3' => null,
                'kota3' => null,
                'propinsi3' => null,
                'kodepos3' => null,
                'foto' => 'default.png',
                'url_ktp' => 'ktp_siti.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pelanggan' => 'Ahmad Rizki',
                'email' => 'ahmad@gmail.com',
                'kata_kunci' => 'ahmad123', // ✅ Password biasa
                'no_telp' => '08345678901',
                'alamat1' => 'Jl. Kenanga No. 15',
                'kota1' => 'Bandung',
                'propinsi1' => 'Jawa Barat',
                'kodepos1' => '40111',
                'alamat2' => null,
                'kota2' => null,
                'propinsi2' => null,
                'kodepos2' => null,
                'alamat3' => null,
                'kota3' => null,
                'propinsi3' => null,
                'kodepos3' => null,
                'foto' => 'default.png',
                'url_ktp' => 'ktp_ahmad.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}