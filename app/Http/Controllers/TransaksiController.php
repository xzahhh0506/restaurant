<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class TransaksiController extends Controller
{

    public function index()
    {
        // Menampilkan transaksi yang dibuat hari ini saja
        $transaksis = Transaksi::whereDate('created_at', today())
                               ->with('user') // Eager load relasi kasir
                               ->latest()
                               ->get();
                               
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        // Ambil pesanan yang belum memiliki transaksi
        $pesananBelumBayar = Pesanan::whereNull('idtransaksi')->with('menu')->get();
        // Ambil semua data pelanggan
        $pelanggans = Pelanggan::all();
        return view('transaksi.create', compact('pesananBelumBayar', 'pelanggans'));
    }

    public function store(Request $request)
    {
        // ... (kode store Anda sudah benar, tidak perlu diubah) ...
        $request->validate([
            'idpesanan' => 'required|array|min:1',
            'idpesanan.*' => 'exists:pesanan,idpesanan',
            'total_bayar' => 'required|integer|min:0',
            'idpelanggan' => 'nullable|exists:pelanggan,idpelanggan',
        ], ['idpesanan.required' => 'Anda harus memilih setidaknya satu item pesanan untuk dibayar.']);
        $pesanans = Pesanan::findMany($request->idpesanan);
        $totalHarga = $pesanans->sum('subtotal') ?? 0;
        if ($request->total_bayar < $totalHarga) {
            return back()->withErrors(['total_bayar' => 'Jumlah bayar tidak mencupi.'])->withInput();
        }
        $kembalian = $request->total_bayar - $totalHarga;
        $transaksi = Transaksi::create(['iduser' => Auth::id(),'idpelanggan' => $request->idpelanggan,'total_harga' => $totalHarga,'total_bayar' => $request->total_bayar,'kembalian' => $kembalian,'status' => 'completed',]);
        foreach ($pesanans as $pesanan) {
            $pesanan->idtransaksi = $transaksi->idtransaksi;
            $pesanan->save();
        }
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan. Kembalian: Rp ' . number_format($kembalian));
    }

public function cetakStruk(Transaksi $transaksi)
{
    $transaksi->load(['user', 'pelanggan', 'pesanan.menu']);

    // ==========================================================
    // == LANGKAH DEBUGGING 2: Tampilkan sebagai HTML biasa ==
    // ==========================================================
    return view('transaksi.struk', compact('transaksi'));

    // Kode PDF di bawah ini tidak akan dijalankan
    // $pdf = PDF::loadView('transaksi.struk', compact('transaksi'));
    // $pdf->setPaper('a7', 'portrait');
    // return $pdf->stream('struk-' . $transaksi->idtransaksi . '.pdf');
}
}