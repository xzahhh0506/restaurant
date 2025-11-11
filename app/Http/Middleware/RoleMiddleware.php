<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles  // Parameter ini akan menangkap semua peran yang diizinkan
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Periksa apakah pengguna sudah login dan memiliki peran
        // 2. Periksa apakah peran pengguna yang sedang login TIDAK ADA di dalam daftar peran yang diizinkan
        if (!Auth::check() || !in_array($request->user()->role, $roles)) {
            // Jika tidak diizinkan, hentikan proses dan tampilkan halaman error 403 (Akses Ditolak)
            abort(403, 'AKSES DITOLAK: ANDA TIDAK MEMILIKI HAK AKSES.');
        }

        // Jika peran pengguna cocok, izinkan permintaan untuk melanjutkan ke tujuan berikutnya
        return $next($request);
    }
}