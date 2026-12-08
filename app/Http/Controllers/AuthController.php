<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Audit;
use App\Support\Notify;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials + ['is_active' => true], $request->boolean('remember'))) {
            $request->session()->regenerate();
            Audit::log('login', 'Pengguna masuk ke sistem.');

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah, atau akun dinonaktifkan.'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($data + ['role' => 'customer', 'is_active' => true]);

        Auth::login($user);
        $request->session()->regenerate();

        Audit::log('register', 'Pelanggan baru mendaftar: '.$user->email);
        Notify::admins('Pelanggan baru', $user->name.' mendaftar sebagai pelanggan.', route('users.index'));

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat. Selamat datang di CargoTrace!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Audit::log('logout', 'Pengguna keluar dari sistem.');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
