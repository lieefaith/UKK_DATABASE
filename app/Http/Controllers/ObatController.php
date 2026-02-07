<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JenisObat;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $obat = Obat::with('jenisObat')->latest()->get();
        return view('obat.index', compact('obat'));
    }

    public function create()
    {
        $jenisObat = JenisObat::all();
        return view('obat.create', compact('jenisObat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|max:100',
            'id_jenis' => 'required|exists:jenis_obat,id',
            'harga_jual' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'deskripsi_obat' => 'required',
            'foto1' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'stok' => 'required|integer|min:0',
        ]);

        $data = $request->except(['foto1', 'foto2', 'foto3']);
        $data['foto1'] = $request->file('foto1')->store('obat', 'public');

        if ($request->hasFile('foto2')) {
            $data['foto2'] = $request->file('foto2')->store('obat', 'public');
        }

        if ($request->hasFile('foto3')) {
            $data['foto3'] = $request->file('foto3')->store('obat', 'public');
        }

        Obat::create($data);

        return redirect()->route('obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        $jenisObat = JenisObat::all();
        return view('obat.edit', compact('obat', 'jenisObat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'nama_obat' => 'required|max:100',
            'id_jenis' => 'required|exists:jenis_obat,id',
            'harga_jual' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'deskripsi_obat' => 'required',
            'foto1' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'stok' => 'required|integer|min:0',
        ]);

        $data = $request->except(['foto1', 'foto2', 'foto3']);

        if ($request->hasFile('foto1')) {
            if ($obat->foto1) Storage::disk('public')->delete($obat->foto1);
            $data['foto1'] = $request->file('foto1')->store('obat', 'public');
        }

        if ($request->hasFile('foto2')) {
            if ($obat->foto2) Storage::disk('public')->delete($obat->foto2);
            $data['foto2'] = $request->file('foto2')->store('obat', 'public');
        } else {
            $data['foto2'] = $obat->foto2;
        }

        if ($request->hasFile('foto3')) {
            if ($obat->foto3) Storage::disk('public')->delete($obat->foto3);
            $data['foto3'] = $request->file('foto3')->store('obat', 'public');
        } else {
            $data['foto3'] = $obat->foto3;
        }

        $obat->update($data);

        return redirect()->route('obat.index')->with('success', 'Obat berhasil diupdate.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->foto1) Storage::disk('public')->delete($obat->foto1);
        if ($obat->foto2) Storage::disk('public')->delete($obat->foto2);
        if ($obat->foto3) Storage::disk('public')->delete($obat->foto3);

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Obat berhasil dihapus.');
    }
}