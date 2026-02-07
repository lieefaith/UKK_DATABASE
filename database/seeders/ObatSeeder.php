<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        Obat::create([
            'nama_obat' => 'Paracetamol',
            'id_jenis' => 1,
            'harga_jual' => 3000,
            'harga_beli' => 1500,
            'deskripsi_obat' => 'Obat penurun panas dan pereda nyeri',
            'foto1' => 'paracetamol1.png',
            'foto2' => null,
            'foto3' => null,
            'stok' => 100,
        ]);
    }
}

