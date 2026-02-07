<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'id_jenis',
        'harga_jual',
        'harga_beli',
        'deskripsi_obat',
        'foto1',
        'foto2',
        'foto3',
        'stok',
    ];

    protected $casts = [
        'harga_jual' => 'integer',
        'harga_beli' => 'double',
        'stok' => 'integer',
    ];

    public function jenisObat()
    {
        return $this->belongsTo(JenisObat::class, 'id_jenis');
    }

    public function detailPembelian()
    {
        return $this->hasMany(DetailPembelian::class, 'id_obat');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_obat');
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'id_obat');
    }
}