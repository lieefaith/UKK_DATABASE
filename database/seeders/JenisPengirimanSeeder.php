<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisPengirimanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jenis_pengiriman')->insert([
            [
                'jenis_kirim' => 'ekonomi',
                'nama_ekspedisi' => 'JNE',
                'logo_ekspedisi' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_kirim' => 'regular',
                'nama_ekspedisi' => 'SiCepat',
                'logo_ekspedisi' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_kirim' => 'same day',
                'nama_ekspedisi' => 'GoSend',
                'logo_ekspedisi' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_kirim' => 'standard',
                'nama_ekspedisi' => 'Antar Sendiri',
                'logo_ekspedisi' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}