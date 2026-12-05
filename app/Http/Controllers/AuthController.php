<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('pengumuman.index');
        }

        return view('auth.login');
    }

    // Login khusus Admin
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            if (Auth::user()->role !== 'admin') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'admin_error' => 'Akun ini bukan akun Administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->route('pengumuman.index');
        }

        return back()->withErrors([
            'admin_error' => 'Email atau password Admin salah.',
        ])->onlyInput('email');
    }

    // Masuk Mahasiswa menggunakan Nama Lengkap dan NIM
    public function masukMahasiswa(Request $request)
    {
        $data = $request->validate([
            'nama_mahasiswa' => 'required|string|max:100',
            'nim'            => 'required|string|max:30',
        ]);

        $nimBersih = trim($data['nim']);
        $namaBersih = trim($data['nama_mahasiswa']);
        $remember = $request->boolean('remember');

        $mahasiswa = User::updateOrCreate(
            ['email' => strtolower($nimBersih) . '@mahasiswa.kampus.id'],
            [
                'name'     => $namaBersih,
                'nim'      => $nimBersih,
                'role'     => 'mahasiswa',
                'password' => Hash::make($nimBersih),
            ]
        );

        Auth::login($mahasiswa, $remember);
        $request->session()->regenerate();

        return redirect()->route('pengumuman.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}