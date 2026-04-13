<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman dashboard admin
    public function dashboard()
    {
        return view('page.admin.dashboard');
    }

    // Menampilkan halaman login
    public function index()
    {
        return view('page.login'); // Sesuaikan dengan web.php kamu (page.login)
    }

    // Menangani proses login
    public function Login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Cek Role
            if ($user->role == 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            if ($user->role == 'siswa') {
                return redirect()->intended('/siswa/dashboard');
            }
        }

        // Jika login gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    // Menangani Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/Login');
    }

    public function landingpage()
    {
        return view('layouts.landingpage');
    }
}
