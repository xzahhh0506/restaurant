<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari form, termasuk 'role'
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
            'role' => 'required|string', // Pastikan peran dipilih
        ]);

        // 2. Coba untuk melakukan autentikasi
        // Kita menambahkan 'role' ke dalam array kredensial
        if (!Auth::attempt($request->only('email', 'password', 'role'), $request->boolean('remember'))) {
            // Jika gagal, kembalikan dengan pesan error
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        // 3. Jika berhasil, regenerate session
        $request->session()->regenerate();

        // 4. Redirect ke dashboard
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}