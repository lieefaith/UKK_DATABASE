<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class KeranjangController extends Controller
{
    public function index()
    {
        if (!Session::has('pelanggan')) {
            return redirect()->route('login.pelanggan');
        }

        $pelanggan = Session::get('pelanggan');
        $keranjang = Keranjang::where('id_pelanggan', $pelanggan->id)
            ->with('obat')
            ->get();

        $total = $keranjang->sum('subtotal');

        return view('pelanggan.keranjang.index', compact('keranjang', 'total'));
    }

    public function store(Request $request)
    {
        if (!Session::has('pelanggan')) {
            return response()->json(['error' => 'Silakan login terlebih dahulu'], 401);
        }

        $request->validate([
            'id_obat' => 'required|exists:obat,id',
            'jumlah_order' => 'required|integer|min:1',
        ]);

        $pelanggan = Session::get('pelanggan');
        $obat = Obat::findOrFail($request->id_obat);

        if ($obat->stok < $request->jumlah_order) {
            return response()->json(['error' => 'Stok tidak mencukupi'], 422);
        }

        $subtotal = $obat->harga_jual * $request->jumlah_order;

        $existing = Keranjang::where('id_pelanggan', $pelanggan->id)
            ->where('id_obat', $request->id_obat)
            ->first();

        if ($existing) {
            $existing->update([
                'jumlah_order' => $existing->jumlah_order + $request->jumlah_order,
                'subtotal' => $existing->subtotal + $subtotal,
            ]);
        } else {
            Keranjang::create([
                'id_pelanggan' => $pelanggan->id,
                'id_obat' => $request->id_obat,
                'jumlah_order' => $request->jumlah_order,
                'harga' => $obat->harga_jual,
                'subtotal' => $subtotal,
            ]);
        }

        return response()->json(['success' => 'Obat berhasil ditambahkan ke keranjang']);
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        $request->validate([
            'jumlah_order' => 'required|integer|min:1',
        ]);

        $obat = Obat::findOrFail($keranjang->id_obat);

        if ($obat->stok < $request->jumlah_order) {
            return back()->withErrors(['error' => 'Stok tidak mencukupi']);
        }

        $keranjang->update([
            'jumlah_order' => $request->jumlah_order,
            'subtotal' => $keranjang->harga * $request->jumlah_order,
        ]);

        return redirect()->route('keranjang.index')->with('success', 'Keranjang berhasil diupdate.');
    }

    public function destroy(Keranjang $keranjang)
    {
        $keranjang->delete();
        return redirect()->route('keranjang.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function emptyCart()
    {
        if (!Session::has('pelanggan')) {
            return redirect()->route('login.pelanggan');
        }

        $pelanggan = Session::get('pelanggan');
        Keranjang::where('id_pelanggan', $pelanggan->id)->delete();

        return redirect()->route('keranjang.index')->with('success', 'Keranjang berhasil dikosongkan.');
    }
}