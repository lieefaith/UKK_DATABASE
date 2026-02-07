<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Pelanggan;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('laporan.index');
    }

    // Laporan Stok Obat
    public function laporanStok()
    {
        $obat = Obat::with('jenisObat')->get();
        return view('laporan.stok', compact('obat'));
    }

    // Laporan Penjualan
    public function laporanPenjualan(Request $request)
    {
        $query = Penjualan::with(['pelanggan', 'metodeBayar', 'detailPenjualan.obat']);

        if ($request->filled('tgl_awal')) {
            $query->whereDate('tgl_penjualan', '>=', $request->tgl_awal);
        }

        if ($request->filled('tgl_akhir')) {
            $query->whereDate('tgl_penjualan', '<=', $request->tgl_akhir);
        }

        if ($request->filled('status_order')) {
            $query->where('status_order', $request->status_order);
        }

        $penjualan = $query->latest()->get();

        $total_pendapatan = $penjualan->sum('total_bayar');

        return view('laporan.penjualan', compact('penjualan', 'total_pendapatan'));
    }

    // Laporan Pembelian
    public function laporanPembelian(Request $request)
    {
        $query = Pembelian::with(['distributor', 'detailPembelian.obat']);

        if ($request->filled('tgl_awal')) {
            $query->whereDate('tgl_pembelian', '>=', $request->tgl_awal);
        }

        if ($request->filled('tgl_akhir')) {
            $query->whereDate('tgl_pembelian', '<=', $request->tgl_akhir);
        }

        $pembelian = $query->latest()->get();

        $total_pengeluaran = $pembelian->sum('total_bayar');

        return view('laporan.pembelian', compact('pembelian', 'total_pengeluaran'));
    }

    // Laporan Pelanggan
    public function laporanPelanggan()
    {
        $pelanggan = Pelanggan::withCount('penjualan')->latest()->get();
        return view('laporan.pelanggan', compact('pelanggan'));
    }

    // Laporan Obat Terlaris
    public function laporanObatTerlaris(Request $request)
    {
        $query = DetailPenjualan::select(
            'id_obat',
            DB::raw('SUM(jumlah_beli) as total_terjual'),
            DB::raw('SUM(subtotal) as total_pendapatan')
        )
        ->with('obat.jenisObat')
        ->groupBy('id_obat')
        ->orderBy('total_terjual', 'desc');

        if ($request->filled('tgl_awal') && $request->filled('tgl_akhir')) {
            $query->whereHas('penjualan', function($q) use ($request) {
                $q->whereBetween('tgl_penjualan', [$request->tgl_awal, $request->tgl_akhir]);
            });
        }

        $obatTerlaris = $query->get();

        return view('laporan.obat_terlaris', compact('obatTerlaris'));
    }

    // Export PDF (Opsional - butuh package dompdf)
    public function exportPDF($type, Request $request)
    {
        // Implementasi export PDF bisa ditambahkan jika diperlukan
        return back()->with('info', 'Fitur export PDF belum diimplementasikan.');
    }
}