<?php

namespace App\Http\Controllers;

// Kita tidak lagi membutuhkan Model 'Meja', tetapi membutuhkan Model 'Pesanan'
use App\Models\Pesanan;
use Illuminate\Http\Request;

class MejaController extends Controller
{
    /**
     * Menampilkan halaman status semua meja secara dinamis.
     * Fungsi ini akan menggantikan semua fungsi CRUD lama Anda.
     */
    public function index()
{
    $totalMeja = 100; 

    $mejaTerisiDetails = Pesanan::whereNull('idtransaksi')
                                ->with(['user', 'menu'])
                                ->get()
                                ->groupBy('nomor_meja');

    // PERBAIKAN DI SINI: Gunakan nama variabel yang benar
    return view('meja.index', compact('totalMeja', 'mejaTerisiDetails'));
}

    // Semua metode lain (create, store, edit, update, destroy) bisa dihapus
    // karena tidak lagi digunakan untuk fitur "Status Meja" ini.
}