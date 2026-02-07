<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JenisPengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JenisPengirimanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $jenisPengiriman = JenisPengiriman::latest()->get();
        return view('jenis_pengiriman.index', compact('jenisPengiriman'));
    }

    public function create()
    {
        return view('jenis_pengiriman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_kirim' => 'required|in:ekonomi,kargo,regular,same day,standard|unique:jenis_pengiriman,jenis_kirim',
            'nama_ekspedisi' => 'required|max:255',
            'logo_ekspedisi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo_ekspedisi')) {
            $data['logo_ekspedisi'] = $request->file('logo_ekspedisi')->store('ekspedisi', 'public');
        }

        JenisPengiriman::create($data);

        return redirect()->route('jenis_pengiriman.index')->with('success', 'Jenis Pengiriman berhasil ditambahkan.');
    }

    public function edit(JenisPengiriman $jenisPengiriman)
    {
        return view('jenis_pengiriman.edit', compact('jenisPengiriman'));
    }

    public function update(Request $request, JenisPengiriman $jenisPengiriman)
    {
        $request->validate([
            'jenis_kirim' => 'required|in:ekonomi,kargo,regular,same day,standard|unique:jenis_pengiriman,jenis_kirim,' . $jenisPengiriman->id,
            'nama_ekspedisi' => 'required|max:255',
            'logo_ekspedisi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo_ekspedisi')) {
            if ($jenisPengiriman->logo_ekspedisi) {
                Storage::disk('public')->delete($jenisPengiriman->logo_ekspedisi);
            }
            $data['logo_ekspedisi'] = $request->file('logo_ekspedisi')->store('ekspedisi', 'public');
        }

        $jenisPengiriman->update($data);

        return redirect()->route('jenis_pengiriman.index')->with('success', 'Jenis Pengiriman berhasil diupdate.');
    }

    public function destroy(JenisPengiriman $jenisPengiriman)
    {
        if ($jenisPengiriman->logo_ekspedisi) {
            Storage::disk('public')->delete($jenisPengiriman->logo_ekspedisi);
        }

        $jenisPengiriman->delete();

        return redirect()->route('jenis_pengiriman.index')->with('success', 'Jenis Pengiriman berhasil dihapus.');
    }
}