<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PelangganController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['dashboard']);
    }

    public function index()
    {
        $pelanggan = Pelanggan::latest()->get();
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|max:255',
            'email' => 'required|email|unique:pelanggan,email',
            'kata_kunci' => 'required|min:6|max:15',
            'no_telp' => 'required|max:15',
            'alamat1' => 'required|max:255',
            'kota1' => 'required|max:255',
            'propinsi1' => 'required|max:255',
            'kodepos1' => 'required|max:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'url_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['foto', 'url_ktp']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pelanggan', 'public');
        } else {
            $data['foto'] = 'default.png';
        }

        if ($request->hasFile('url_ktp')) {
            $data['url_ktp'] = $request->file('url_ktp')->store('ktp', 'public');
        }

        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama_pelanggan' => 'required|max:255',
            'email' => 'required|email|unique:pelanggan,email,' . $pelanggan->id,
            'kata_kunci' => 'required|min:6|max:15',
            'no_telp' => 'required|max:15',
            'alamat1' => 'required|max:255',
            'kota1' => 'required|max:255',
            'propinsi1' => 'required|max:255',
            'kodepos1' => 'required|max:10',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'url_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['foto', 'url_ktp']);

        if ($request->hasFile('foto')) {
            if ($pelanggan->foto && $pelanggan->foto != 'default.png') {
                Storage::disk('public')->delete($pelanggan->foto);
            }
            $data['foto'] = $request->file('foto')->store('pelanggan', 'public');
        }

        if ($request->hasFile('url_ktp')) {
            if ($pelanggan->url_ktp) {
                Storage::disk('public')->delete($pelanggan->url_ktp);
            }
            $data['url_ktp'] = $request->file('url_ktp')->store('ktp', 'public');
        }

        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil diupdate.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->foto && $pelanggan->foto != 'default.png') {
            Storage::disk('public')->delete($pelanggan->foto);
        }
        if ($pelanggan->url_ktp) {
            Storage::disk('public')->delete($pelanggan->url_ktp);
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    public function dashboard()
    {
        return view('pelanggan.dashboard');
    }
}