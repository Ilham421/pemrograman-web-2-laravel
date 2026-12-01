<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PerpusAuthController extends Controller
{
    public function register()
    {
        return view('perpus_register');
    }

    public function simpanRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:pustakawan,anggota',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect('/perpus/login')->with('sukses', 'Registrasi berhasil. Silakan login.');
    }

    public function login()
    {
        return view('perpus_login');
    }

    public function cekLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        foreach (['anggota', 'pustakawan'] as $role) {
            if (Auth::attempt($credentials + ['role' => $role])) {
                $request->session()->regenerate();

                return redirect('/perpus/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Kombinasi Email dan Password tidak ditemukan',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/perpus/login')->with('sukses', 'Anda berhasil logout.');
    }
}
