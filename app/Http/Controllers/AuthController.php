<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class AuthController extends Controller
{
    public function loginPage()
    {
        return view('auth.login'); // pastikan nanti buat view login.blade.php
    }

    // Proses login
    public function authenticate(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Set session kasir aktif
            if ($user->role == 'kasir') {
                Session::put('active_kasir', $user->name);
                return redirect()->route('kasir.dashboard'); 
            }

            // Redirect admin ke dashboard
            if ($user->role == 'admin') {
                return redirect()->route('admin.dashboard');
            }
        }

        // Jika gagal login
        return back()->withErrors(['email' => 'Email atau Password salah!']);
    }

    // Logout
    public function logout()
    {
        if(Auth::user()->role == 'kasir'){
            Session::forget('active_kasir');
        }
        Auth::logout();
        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}
