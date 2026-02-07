<?php

namespace Database\Seeders;

use App\Models\JenisObat;
use Illuminate\Database\Seeder;

class JenisObatSeeder extends Seeder
{
    public function run(): void
    {
        JenisObat::insert([
            [
                'jenis' => 'Tablet',
                'deskripsi_jenis' => 'Obat berbentuk tablet',
                'image_url' => 'tablet.png',
            ],
            [
                'jenis' => 'Sirup',
                'deskripsi_jenis' => 'Obat berbentuk cair',
                'image_url' => 'sirup.png',
            ],
        ]);
    }
}


