<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JenisObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JenisObatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $jenisObat = JenisObat::latest()->get();
        return view('jenis_obat.index', compact('jenisObat'));
    }

    public function create()
    {
        return view('jenis_obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|max:50|unique:jenis_obat,jenis',
            'deskripsi_jenis' => 'required|max:255',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image_url')) {
            $data['image_url'] = $request->file('image_url')->store('jenis_obat', 'public');
        }

        JenisObat::create($data);

        return redirect()->route('jenis_obat.index')->with('success', 'Jenis Obat berhasil ditambahkan.');
    }

    public function edit(JenisObat $jenisObat)
    {
        return view('jenis_obat.edit', compact('jenisObat'));
    }

    public function update(Request $request, JenisObat $jenisObat)
    {
        $request->validate([
            'jenis' => 'required|max:50|unique:jenis_obat,jenis,' . $jenisObat->id,
            'deskripsi_jenis' => 'required|max:255',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image_url')) {
            if ($jenisObat->image_url) {
                Storage::disk('public')->delete($jenisObat->image_url);
            }
            $data['image_url'] = $request->file('image_url')->store('jenis_obat', 'public');
        }

        $jenisObat->update($data);

        return redirect()->route('jenis_obat.index')->with('success', 'Jenis Obat berhasil diupdate.');
    }

    public function destroy(JenisObat $jenisObat)
    {
        if ($jenisObat->image_url) {
            Storage::disk('public')->delete($jenisObat->image_url);
        }

        $jenisObat->delete();

        return redirect()->route('jenis_obat.index')->with('success', 'Jenis Obat berhasil dihapus.');
    }
}