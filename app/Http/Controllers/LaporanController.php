<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Carbon\Carbon;
// 'use PDF;' bisa dikomentari sementara saat debug HTML
// use PDF;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman utama Laporan dengan form filter tanggal.
     */
    public function index()
    {
        return view('laporan.index');
    }

    /**
     * Menghasilkan dan menampilkan laporan berdasarkan rentang tanggal.
     */
    public function generate(Request $request)
    {
        // ... (kode generate Anda sudah benar, tidak perlu diubah) ...
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();
        $transaksis = Transaksi::whereBetween('created_at', [$startDate, $endDate])->with('user', 'pelanggan')->latest()->get();
        $totalPendapatan = $transaksis->sum('total_harga');
        return view('laporan.show', compact('transaksis', 'totalPendapatan', 'startDate', 'endDate'));
    }

    /**
     * Menampilkan laporan keseluruhan sebagai halaman HTML biasa untuk debugging.
     */
    public function cetakSemua()
    {
        // 1. Ambil SEMUA data transaksi                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             
        $transaksis = Transaksi::with(['user', 'pelanggan'])->latest()->get();
        $totalPendapatan = $transaksis->sum('total_harga');
        $jumlahTransaksi = $transaksis->count();

        // ==========================================================
        // == MODE DEBUG: Tampilkan sebagai HTML biasa ==
        // ==========================================================
        return view('laporan.pdf', compact('transaksis', 'totalPendapatan', 'jumlahTransaksi'));

        // Kode PDF di bawah ini tidak akan dijalankan untuk sementara
        /*
        $pdf = PDF::loadView('laporan.pdf', compact('transaksis', 'totalPendapatan', 'jumlahTransaksi'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('laporan-penjualan-keseluruhan.pdf');
        */
    }
}