<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function loginProses(Request $request)
    {
        // Validasi input
        $request->validate(
            [
                'email'    => 'required|email',
                'password' => 'required|min:8',
            ],
            [
                'email.required'    => 'Email Tidak Boleh Kosong',
                'email.email'       => 'Format Email Tidak Valid',
                'password.required' => 'Password Tidak Boleh Kosong',
                'password.min'      => 'Password Minimal 8 Karakter',
            ]
        );

        // Data login
        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        // Cek login
        if (Auth::attempt($credentials)) {
            // Regenerasi session (keamanan)
            $request->session()->regenerate();

            return redirect()->route('dashboard')
                ->with('success', 'Login Berhasil');
        }

        // Login gagal
        return back()
            ->withErrors([
                'login_error' => 'Email atau Password Salah',
            ])
            ->withInput();
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil Logout');
    }
}