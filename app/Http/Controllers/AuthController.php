<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'Username' => 'required',
            'Password' => 'required',
        ]);

        $credentials = [
            'Username' => $request->Username,
            'password' => $request->Password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->Role;
            if ($role === 'administrator') {
                return redirect()->route('dashboard.admin');
            } else if ($role === 'peminjam') {
                return redirect()->route('dashboard.peminjam');
            } else if ($role === 'petugas') {
                return redirect()->route('dashboard.petugas');
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['Username' => 'Login gagal, cek Username atau Password']);
    }

    // Tampilkan form register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'NamaLengkap' => 'required',
            'Username' => 'required|unique:users,Username',
            'Email' => 'required|email|unique:users,Email',
            'Password' => 'required|min:6|confirmed',
            'Role' => 'required|in:administrator,peminjam',
        ]);

        $user = User::create([
            'NamaLengkap' => $request->NamaLengkap,
            'Username' => $request->Username,
            'Email' => $request->Email,
            'Password' => Hash::make($request->Password),
            'Role' => $request->Role,
        ]);

        Auth::login($user);

        if ($user->Role === 'administrator') {
            return redirect()->route('dashboard.admin');
        } else {
            return redirect()->route('dashboard.peminjam');
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
