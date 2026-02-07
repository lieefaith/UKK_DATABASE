<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Halaman Login Admin
    public function login()
    {
        return view('auth.login');
    }

    // Proses Login Admin
    public function postLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Logout Admin
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // Halaman Login Pelanggan
    public function loginPelanggan()
    {
        return view('auth.login_pelanggan');
    }

    // Proses Login Pelanggan
    public function postLoginPelanggan(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'kata_kunci' => 'required',
        ]);

        $pelanggan = Pelanggan::where('email', $request->email)
            ->where('kata_kunci', $request->kata_kunci)
            ->first();

        if ($pelanggan) {
            session(['pelanggan' => $pelanggan]);

            // ✅ FIX: Redirect ke route PELANGGAN, BUKAN admin
            return redirect()->route('pelanggan.dashboard')
                ->with('success', 'Login berhasil! Selamat datang, ' . $pelanggan->nama_pelanggan);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Logout Pelanggan
    public function logoutPelanggan(Request $request)
    {
        $request->session()->forget('pelanggan');
        return redirect('/');
    }

    // Halaman Register Pelanggan
    public function register()
    {
        return view('auth.register');
    }

    // Proses Register Pelanggan
    public function postRegister(Request $request)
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
        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'email' => $request->email,
            'kata_kunci' => $request->kata_kunci,
            'no_telp' => $request->no_telp,
            'alamat1' => $request->alamat1,
            'kota1' => $request->kota1,
            'propinsi1' => $request->propinsi1,
            'kodepos1' => $request->kodepos1,
            'foto' => 'default.png',
        ]);

        return redirect()->route('login.pelanggan')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}