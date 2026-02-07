<?php

namespace Database\Seeders;

use App\Models\MetodeBayar;
use Illuminate\Database\Seeder;

class MetodeBayarSeeder extends Seeder
{
    public function run(): void
    {
        MetodeBayar::insert([
            [
                'metode_pembayaran' => 'Tunai',
                'tempat_bayar' => 'Kasir',
                'no_rekening' => null,
                'url_logo' => 'tunai.png',
            ],
            [
                'metode_pembayaran' => 'Transfer',
                'tempat_bayar' => 'Bank BRI',
                'no_rekening' => '1234567890',
                'url_logo' => 'transfer.png',
            ],
        ]);
    }
}


