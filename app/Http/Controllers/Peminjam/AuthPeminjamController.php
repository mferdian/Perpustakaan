<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthPeminjamController extends Controller
{
    public function showRegister()
    {
        return view('peminjam.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required|string|max:150',
            'user_peminjam' => 'required|string|max:50|unique:peminjams',
            'pass_peminjam' => 'required|string|min:6',
            'foto_peminjam' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_peminjam')) {
            $fotoPath = $request->file('foto_peminjam')->store('foto_peminjam', 'public');
        }

        $peminjam = Peminjam::create([
            'nama_peminjam' => $request->nama_peminjam,
            'user_peminjam' => $request->user_peminjam,
            'pass_peminjam' => Hash::make($request->pass_peminjam),
            'foto_peminjam' => $fotoPath,
            'tgl_daftar' => now(),
            'status_peminjam' => true,
        ]);

        Auth::guard('peminjam')->login($peminjam);

        return redirect()->route('peminjam.dashboard')->with('success', 'Registrasi berhasil!');
    }

    public function showLogin()
    {
        return view('peminjam.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'user_peminjam' => 'required|string',
            'pass_peminjam' => 'required|string',
        ]);

        $credentials = [
            'user_peminjam' => $request->user_peminjam,
            'password' => $request->pass_peminjam,
            'status_peminjam' => true
        ];

        if (Auth::guard('peminjam')->attempt($credentials)) {
            return redirect()->route('peminjam.dashboard')->with('success', 'Login berhasil!');
        }

        return back()->withErrors(['login' => 'Username atau password salah.']);
    }

    public function logout()
    {
        Auth::guard('peminjam')->logout();
        return redirect()->route('peminjam.login')->with('success', 'Logout berhasil!');
    }
}
