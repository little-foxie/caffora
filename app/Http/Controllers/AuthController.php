<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $req)
    {
        $req->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $req->only('username','password');

        // kita pakai Auth::attempt — provider default user/username harus cocok
        // Pastikan config/auth.php 'providers' menggunakan 'users' yang default (model App\Models\User).
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            $req->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput($req->only('username'));
    }

    public function logout(Request $req)
    {
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return redirect()->route('login');
    }
}
