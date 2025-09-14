<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm() {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('dashboard')->with('sukses', 'Selamat datang Admin.');
            } elseif ($user->role === 'anggota') {
                return redirect()->route('anggota.dashboard')->with('sukses', 'Selamat datang Anggota.');
            } else {
                return redirect('/')->with('sukses', 'Berhasil login.');
            }
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.']);
    }

    public function showRegisterForm() {
        return view('auth.register');
    }

    public function register(RegisterRequest $request) {
        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        return redirect()->route('login')->with('sukses', 'Registrasi berhasil, silakan login.');
    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        return redirect()->route('dashboard')->with('sukses', 'Berhasil logout.');
    }
}
