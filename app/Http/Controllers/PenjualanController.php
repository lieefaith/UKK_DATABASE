<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JenisPengiriman;
use App\Models\MetodeBayar;
use App\Models\Obat;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PenjualanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['indexPelanggan', 'createPelanggan', 'storePelanggan']);
    }

    // ============ ADMIN ============

    public function index()
    {
        $penjualan = Penjualan::with([
            'pelanggan',
            'metodeBayar',
            'jenisPengiriman',
            'detailPenjualan.obat'
        ])->latest()->get();

        return view('penjualan.index', compact('penjualan'));
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load([
            'pelanggan',
            'metodeBayar',
            'jenisPengiriman',
            'detailPenjualan.obat'
        ]);
        return view('penjualan.show', compact('penjualan'));
    }

    public function edit(Penjualan $penjualan)
    {
        $metodeBayar = MetodeBayar::all();
        $jenisPengiriman = JenisPengiriman::all();
        return view('penjualan.edit', compact('penjualan', 'metodeBayar', 'jenisPengiriman'));
    }

    public function update(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'id_metode_bayar' => 'required|exists:metode_bayar,id',
            'tgl_penjualan' => 'required|date',
            'no_invoice' => 'required|max:255',
            'url_resep' => 'nullable|max:255',
            'ongkos_kirim' => 'required|numeric|min:0',
            'biaya_app' => 'required|numeric|min:0',
            'total_bayar' => 'required|numeric|min:0',
            'status_order' => 'required|in:Menunggu Konfirmasi,Diproses,Menunggu Kurir,Dibatalkan Pembeli,Dibatalkan Penjual,Bermasalah,Selesai',
            'keterangan_status' => 'nullable|max:255',
            'id_jenis_kirim' => 'required|exists:jenis_pengiriman,id',
        ]);

        $data = $request->all();

        if ($request->hasFile('url_resep')) {
            $data['url_resep'] = $request->file('url_resep')->store('resep', 'public');
        }

        $penjualan->update($data);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diupdate.');
    }

    public function destroy(Penjualan $penjualan)
    {
        DB::beginTransaction();
        try {
            $detail = DetailPenjualan::where('id_penjualan', $penjualan->id)->get();
            foreach ($detail as $item) {
                Obat::where('id', $item->id_obat)->increment('stok', $item->jumlah_beli);
                $item->delete();
            }

            $penjualan->delete();
            DB::commit();

            return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    // ============ PELANGGAN ============

    public function indexPelanggan()
    {
        if (!Session::has('pelanggan')) {
            return redirect()->route('login.pelanggan');
        }

        $pelanggan = Session::get('pelanggan');
        $penjualan = Penjualan::where('id_pelanggan', $pelanggan->id)
            ->with(['detailPenjualan.obat'])
            ->latest()
            ->get();

        return view('pelanggan.penjualan.index', compact('penjualan'));
    }

    public function createPelanggan()
    {
        if (!Session::has('pelanggan')) {
            return redirect()->route('login.pelanggan');
        }

        $metodeBayar = MetodeBayar::all();
        $jenisPengiriman = JenisPengiriman::all();
        $keranjang = Keranjang::where('id_pelanggan', Session::get('pelanggan')->id)
            ->with('obat')
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang belanja kosong.');
        }

        return view('pelanggan.penjualan.create', compact('metodeBayar', 'jenisPengiriman', 'keranjang'));
    }

    public function storePelanggan(Request $request)
    {
        if (!Session::has('pelanggan')) {
            return redirect()->route('login.pelanggan');
        }

        $request->validate([
            'id_metode_bayar' => 'required|exists:metode_bayar,id',
            'tgl_penjualan' => 'required|date',
            'no_invoice' => 'required|max:255',
            'url_resep' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'ongkos_kirim' => 'required|numeric|min:0',
            'biaya_app' => 'required|numeric|min:0',
            'total_bayar' => 'required|numeric|min:0',
            'id_jenis_kirim' => 'required|exists:jenis_pengiriman,id',
        ]);

        $pelanggan = Session::get('pelanggan');

        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['id_pelanggan'] = $pelanggan->id;
            $data['status_order'] = 'Menunggu Konfirmasi';
            $data['keterangan_status'] = 'Pesanan baru dibuat';

            if ($request->hasFile('url_resep')) {
                $data['url_resep'] = $request->file('url_resep')->store('resep', 'public');
            }

            $penjualan = Penjualan::create($data);

            $keranjang = Keranjang::where('id_pelanggan', $pelanggan->id)->get();

            foreach ($keranjang as $item) {
                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id,
                    'id_obat' => $item->id_obat,
                    'jumlah_beli' => $item->jumlah_order,
                    'harga' => $item->harga,
                    'subtotal' => $item->subtotal,
                ]);

                Obat::where('id', $item->id_obat)->decrement('stok', $item->jumlah_order);
                $item->delete();
            }

            DB::commit();

            return redirect()->route('pelanggan.penjualan.index')->with('success', 'Pesanan berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }
}