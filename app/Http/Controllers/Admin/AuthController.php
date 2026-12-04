<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.index');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string', 'max:150'],
        ], [
            'login.required' => 'Email / Username Admin wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = mb_strtolower(trim($validated['login']));

        $pengguna = Pengguna::whereRaw('LOWER(email) = ?', [$identifier])
            ->orWhereRaw('LOWER(nama_pengguna) = ?', [$identifier])
            ->first();

        if (! $pengguna || ! Hash::check($validated['password'], $pengguna->kata_sandi)) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Email / Username atau Password salah.']);
        }

        Auth::login($pengguna, $request->boolean('remember'));
        $request->session()->regenerate();
        ActivityLogger::record('Login ke Dashboard Admin', $pengguna->email, 'autentikasi');

        return redirect()->intended(route('admin.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'Anda telah keluar dari Dashboard Admin.');
    }
}
