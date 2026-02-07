<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distributor;

class DistributorSeeder extends Seeder
{
    public function run()
    {
        // ✅ NAMA KOLOM HARUS SESUAI TABEL
        Distributor::create([
            'nama_distributor' => 'PT. Farmasi Jaya',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Kesehatan No. 10, Jakarta',
        ]);

        Distributor::create([
            'nama_distributor' => 'CV. Obat Sehat',
            'telepon' => '08234567890',
            'alamat' => 'Jl. Medika No. 5, Bandung',
        ]);

        $this->command->info('Seeder Distributor berhasil dijalankan!');
    }
}