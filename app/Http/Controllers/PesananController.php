<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Menu;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    // ===================================================...20502502=======
    // == PENAMBAHAN: Metode baru untuk halaman pemilihan meja ==
    // ==========================================================
    /**
     * LANGKAH BARU: Menampilkan halaman pemilihan meja untuk memulai pesanan.
     */
    public function pilihMeja()
    {
        $totalMeja = 100; // Sesuai permintaan restoran besar Anda

        // Ambil semua nomor meja unik dari pesanan yang belum dibayar (idtransaksi-nya NULL)
        // Ini adalah daftar meja yang sedang "Terisi"
        $mejaTerisi = Pesanan::whereNull('idtransaksi')
                              ->pluck('nomor_meja')
                              ->unique();

        return view('pesanan.pilih-meja', compact('totalMeja', 'mejaTerisi'));
    }

    /**
     * Menampilkan halaman katalog menu untuk dipilih oleh waiter.
     */
    public function showMenu()
    {
        // Ambil semua menu, mungkin dikelompokkan berdasarkan kategori
        $menus = Menu::orderBy('kategori')->get();
        return view('pesanan.menu', compact('menus'));
    }
    
    /**
     * Menampilkan pesanan yang dibuat oleh waiter yang sedang login.
     */
    public function index()
    {
        // Menggunakan nama kolom 'iduser' yang benar.
        $pesanans = Pesanan::where('iduser', Auth::id())
                           ->with('menu') // Eager load relasi menu
                           ->latest()
                           ->get();
                           
        return view('pesanan.index', compact('pesanans'));
    }

    /**
     * Menampilkan form untuk membuat pesanan baru (halaman finalisasi).
     */
    public function create()
    {
        // Ambil data Menu dan Pelanggan untuk dikirim ke view
        $menus = Menu::orderBy('namamenu', 'asc')->get();
        $pelanggans = Pelanggan::orderBy('namapelanggan', 'asc')->get();

        return view('pesanan.create', compact('menus', 'pelanggans'));
    }
    
    /**
     * Menyimpan banyak pesanan baru dari halaman finalisasi ke dalam database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|string|max:255',
            'idpelanggan' => 'nullable|exists:pelanggan,idpelanggan',
            'pesanans' => 'required|array|min:1',
        ]);

        foreach ($request->pesanans as $item) {
            $menu = Menu::find($item['idmenu']);
            if(!$menu) continue; // Pengaman jika menu tidak ada
            
            Pesanan::create([
                'nomor_meja' => $request->nomor_meja,
                'idmenu' => $item['idmenu'],
                'idpelanggan' => $request->idpelanggan,
                'iduser' => Auth::id(),
                'jumlah' => $item['jumlah'],
                'harga_saat_pesan' => $menu->harga,
                'subtotal' => $menu->harga * $item['jumlah'],
            ]);
        }

        return redirect()->route('pesanan.index')->with('success', 'Pesanan untuk meja ' . $request->nomor_meja . ' berhasil dibuat.');
    }
}