<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ini adalah contoh best pratice  b
class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }
// ini jawaban tentang if 
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect berdasarkan role 
            if (auth()->user()->role === 'admin') {
                return redirect('/dashboard');
            } else {
                // Staff langsung ke form input aset
                return redirect('/form-aset');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
