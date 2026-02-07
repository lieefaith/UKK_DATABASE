<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Pelanggan;
use App\Models\Pembelian;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $data = [
            'total_obat' => Obat::count(),
            'total_pelanggan' => Pelanggan::count(),
            'total_pembelian' => Pembelian::count(),
            'total_penjualan' => Penjualan::count(),
            'stok_habis' => Obat::where('stok', 0)->count(),
            'stok_menipis' => Obat::whereBetween('stok', [1, 5])->count(),
            'penjualan_baru' => Penjualan::where('status_order', 'Menunggu Konfirmasi')->count(),
        ];

        return view('dashboard.index', compact('data'));
    }
}