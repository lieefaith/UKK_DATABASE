<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Distributor;
use App\Models\Obat;
use App\Models\Pembelian;
use App\Models\DetailPembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $pembelian = Pembelian::with(['distributor', 'detailPembelian.obat'])->latest()->get();
        return view('pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        $distributor = Distributor::all();
        $obat = Obat::all();
        return view('pembelian.create', compact('distributor', 'obat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nonota' => 'required|max:100|unique:pembelian,nonota',
            'no_invoice' => 'required|max:255',
            'tgl_pembelian' => 'required|date',
            'id_distributor' => 'required|exists:distributor,id',
            'id_obat' => 'required|array|min:1',
            'id_obat.*' => 'exists:obat,id',
            'jumlah_beli' => 'required|array',
            'jumlah_beli.*' => 'integer|min:1',
            'harga_beli' => 'required|array',
            'harga_beli.*' => 'numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $total_bayar = 0;
            $detail = [];

            foreach ($request->id_obat as $key => $id_obat) {
                $subtotal = $request->jumlah_beli[$key] * $request->harga_beli[$key];
                $total_bayar += $subtotal;

                $detail[] = [
                    'id_obat' => $id_obat,
                    'jumlah_beli' => $request->jumlah_beli[$key],
                    'harga_beli' => $request->harga_beli[$key],
                    'subtotal' => $subtotal,
                ];
            }

            $pembelian = Pembelian::create([
                'nonota' => $request->nonota,
                'no_invoice' => $request->no_invoice,
                'tgl_pembelian' => $request->tgl_pembelian,
                'total_bayar' => $total_bayar,
                'id_distributor' => $request->id_distributor,
            ]);

            foreach ($detail as $item) {
                $item['id_pembelian'] = $pembelian->id;
                DetailPembelian::create($item);

                Obat::where('id', $item['id_obat'])->increment('stok', $item['jumlah_beli']);
            }

            DB::commit();

            return redirect()->route('pembelian.index')->with('success', 'Pembelian berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Pembelian $pembelian)
    {
        $pembelian->load(['distributor', 'detailPembelian.obat']);
        return view('pembelian.show', compact('pembelian'));
    }

    public function destroy(Pembelian $pembelian)
    {
        DB::beginTransaction();
        try {
            $detail = DetailPembelian::where('id_pembelian', $pembelian->id)->get();
            foreach ($detail as $item) {
                Obat::where('id', $item->id_obat)->decrement('stok', $item->jumlah_beli);
                $item->delete();
            }

            $pembelian->delete();
            DB::commit();

            return redirect()->route('pembelian.index')->with('success', 'Pembelian berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}