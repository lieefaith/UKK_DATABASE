<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use App\Models\MetodeBayar;
use App\Models\JenisPengiriman;
use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelanggans = Pelanggan::all();
        $metodeBayars = MetodeBayar::all();
        $jenisPengirimans = JenisPengiriman::all();
        $obats = Obat::all();

        if (
            $pelanggans->isEmpty() || $metodeBayars->isEmpty() ||
            $jenisPengirimans->isEmpty() || $obats->isEmpty()
        ) {
            $this->command->error('Data pelanggan, metode bayar, jenis pengiriman, atau obat belum ada!');
            return;
        }

        for ($i = 1; $i <= 5; $i++) {
            $pelanggan = $pelanggans->random();
            $metodeBayar = $metodeBayars->random();
            $jenisPengiriman = $jenisPengirimans->random();
            $tanggal = now()->subDays(rand(1, 15));

            $penjualan = Penjualan::create([
                'id_metode_bayar' => $metodeBayar->id,
                'tgl_penjualan' => $tanggal,
                'no_invoice' => 'INV-JUAL-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'url_resep' => null,
                'ongkos_kirim' => rand(10000, 50000),
                'biaya_app' => 5000,
                'total_bayar' => 0,
                'status_order' => collect(['Menunggu Konfirmasi', 'Diproses', 'Selesai'])->random(),
                'keterangan_status' => 'Pesanan baru',
                'id_jenis_kirim' => $jenisPengiriman->id,
                'id_pelanggan' => $pelanggan->id,
            ]);

            $total = $penjualan->ongkos_kirim + $penjualan->biaya_app;

            $jumlahDetail = rand(1, 3);
            for ($j = 0; $j < $jumlahDetail; $j++) {
                $obat = $obats->random();

                if ($obat->stok < 1)
                    continue;

                $jumlah = min(rand(1, 5), $obat->stok);
                $harga = $obat->harga_jual;
                $subtotal = $jumlah * $harga;

                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id,
                    'id_obat' => $obat->id,
                    'jumlah_beli' => $jumlah,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;

                $obat->decrement('stok', $jumlah);
            }


            $penjualan->update(['total_bayar' => $total]);
        }

        $this->command->info('Seeder Penjualan berhasil dijalankan!');
    }
}