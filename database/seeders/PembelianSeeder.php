<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Distributor;
use App\Models\Obat;
use App\Models\Pembelian;
use App\Models\DetailPembelian;

class PembelianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $distributors = Distributor::all();
        $obats = Obat::all();
        
        if ($distributors->isEmpty() || $obats->isEmpty()) {
            $this->command->error('Data distributor atau obat belum ada!');
            return;
        }
        
        for ($i = 1; $i <= 3; $i++) {
            $distributor = $distributors->random();
            $tanggal = now()->subDays(rand(1, 30));
            
            $pembelian = Pembelian::create([
                'nonota' => 'NOTA-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'no_invoice' => 'INV-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'tgl_pembelian' => $tanggal,
                'total_bayar' => 0,
                'id_distributor' => $distributor->id,
            ]);
            
            $total = 0;
            
            $jumlahDetail = rand(2, 4);
            for ($j = 0; $j < $jumlahDetail; $j++) {
                $obat = $obats->random();
                $jumlah = rand(10, 50);
                $harga = $obat->harga_beli;
                $subtotal = $jumlah * $harga;
                
                DetailPembelian::create([
                    'id_pembelian' => $pembelian->id,
                    'id_obat' => $obat->id,
                    'jumlah_beli' => $jumlah,
                    'harga_beli' => $harga,
                    'subtotal' => $subtotal,
                ]);
                
                $total += $subtotal;
                
                $obat->increment('stok', $jumlah);
            }
            

            $pembelian->update(['total_bayar' => $total]);
        }
        
        $this->command->info('Seeder Pembelian berhasil dijalankan!');
    }
}