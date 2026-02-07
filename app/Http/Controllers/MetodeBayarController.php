<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MetodeBayar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MetodeBayarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $metodeBayar = MetodeBayar::latest()->get();
        return view('metode_bayar.index', compact('metodeBayar'));
    }

    public function create()
    {
        return view('metode_bayar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|max:30',
            'tempat_bayar' => 'required|max:50',
            'no_rekening' => 'nullable|max:25',
            'url_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('url_logo')) {
            $data['url_logo'] = $request->file('url_logo')->store('metode_bayar', 'public');
        }

        MetodeBayar::create($data);

        return redirect()->route('metode_bayar.index')->with('success', 'Metode Pembayaran berhasil ditambahkan.');
    }

    public function edit(MetodeBayar $metodeBayar)
    {
        return view('metode_bayar.edit', compact('metodeBayar'));
    }

    public function update(Request $request, MetodeBayar $metodeBayar)
    {
        $request->validate([
            'metode_pembayaran' => 'required|max:30',
            'tempat_bayar' => 'required|max:50',
            'no_rekening' => 'nullable|max:25',
            'url_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('url_logo')) {
            if ($metodeBayar->url_logo) {
                Storage::disk('public')->delete($metodeBayar->url_logo);
            }
            $data['url_logo'] = $request->file('url_logo')->store('metode_bayar', 'public');
        }

        $metodeBayar->update($data);

        return redirect()->route('metode_bayar.index')->with('success', 'Metode Pembayaran berhasil diupdate.');
    }

    public function destroy(MetodeBayar $metodeBayar)
    {
        if ($metodeBayar->url_logo) {
            Storage::disk('public')->delete($metodeBayar->url_logo);
        }

        $metodeBayar->delete();

        return redirect()->route('metode_bayar.index')->with('success', 'Metode Pembayaran berhasil dihapus.');
    }
}