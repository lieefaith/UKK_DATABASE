<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JenisPengiriman;
use App\Models\Penjualan;
use App\Models\Pengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengirimanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $pengiriman = Pengiriman::with(['penjualan', 'jenisPengiriman'])->latest()->get();
        return view('pengiriman.index', compact('pengiriman'));
    }

    public function create()
    {
        $penjualan = Penjualan::where('status_order', 'Diproses')->get();
        $jenisPengiriman = JenisPengiriman::all();
        return view('pengiriman.create', compact('penjualan', 'jenisPengiriman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_penjualan' => 'required|exists:penjualan,id',
            'id_jenis_kirim' => 'required|exists:jenis_pengiriman,id',
            'no_invoice' => 'required|max:255',
            'tgl_kirim' => 'required|date',
            'tgl_tiba' => 'nullable|date|after_or_equal:tgl_kirim',
            'status_kirim' => 'required|in:Sedang Dikirim,Tiba Di Tujuan',
            'nama_kurir' => 'required|max:30',
            'telpon_kurir' => 'required|max:15',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'nullable',
        ]);

        $data = $request->all();

        if ($request->hasFile('bukti_foto')) {
            $data['bukti_foto'] = $request->file('bukti_foto')->store('bukti_kirim', 'public');
        }

        Pengiriman::create($data);

        Penjualan::where('id', $request->id_penjualan)->update([
            'status_order' => 'Menunggu Kurir',
        ]);

        return redirect()->route('pengiriman.index')->with('success', 'Data pengiriman berhasil ditambahkan.');
    }

    public function show(Pengiriman $pengiriman)
    {
        $pengiriman->load(['penjualan', 'jenisPengiriman']);
        return view('pengiriman.show', compact('pengiriman'));
    }

    public function edit(Pengiriman $pengiriman)
    {
        $penjualan = Penjualan::all();
        $jenisPengiriman = JenisPengiriman::all();
        return view('pengiriman.edit', compact('pengiriman', 'penjualan', 'jenisPengiriman'));
    }

    public function update(Request $request, Pengiriman $pengiriman)
    {
        $request->validate([
            'id_penjualan' => 'required|exists:penjualan,id',
            'id_jenis_kirim' => 'required|exists:jenis_pengiriman,id',
            'no_invoice' => 'required|max:255',
            'tgl_kirim' => 'required|date',
            'tgl_tiba' => 'nullable|date|after_or_equal:tgl_kirim',
            'status_kirim' => 'required|in:Sedang Dikirim,Tiba Di Tujuan',
            'nama_kurir' => 'required|max:30',
            'telpon_kurir' => 'required|max:15',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan' => 'nullable',
        ]);

        $data = $request->all();

        if ($request->hasFile('bukti_foto')) {
            if ($pengiriman->bukti_foto) {
                Storage::disk('public')->delete($pengiriman->bukti_foto);
            }
            $data['bukti_foto'] = $request->file('bukti_foto')->store('bukti_kirim', 'public');
        }

        $pengiriman->update($data);

        if ($request->status_kirim == 'Tiba Di Tujuan') {
            Penjualan::where('id', $request->id_penjualan)->update([
                'status_order' => 'Selesai',
            ]);
        }

        return redirect()->route('pengiriman.index')->with('success', 'Data pengiriman berhasil diupdate.');
    }

    public function destroy(Pengiriman $pengiriman)
    {
        if ($pengiriman->bukti_foto) {
            Storage::disk('public')->delete($pengiriman->bukti_foto);
        }

        $pengiriman->delete();

        return redirect()->route('pengiriman.index')->with('success', 'Data pengiriman berhasil dihapus.');
    }
}