<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index()
    {
        return view('sesi.index'); // View login
    }

    public function login(Request $request)
    {
        // Simpan email ke session supaya tetap tampil kalau ada error
        Session::flash('email', $request->email);

        // Validasi input
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        $infologin = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        // Check jika checkbox remember diaktifkan
        $remember = $request->has('remember');

        if (Auth::attempt($infologin, $remember)) {
            // ✅ Simpan ke session supaya dikenali oleh middleware 'iniLogin'
            Session::put('login', true);

            return redirect('dashboard')->with('success', 'Berhasil login');
        } else {
            return redirect('sesi')->with('success', 'Username atau password salah');
        }
    }

    public function logout()
    {
        Auth::logout();

        // ✅ Hapus session 'login'
        Session::forget('login');

        return redirect('sesi')->with('success', 'Berhasil logout');
    }
}
