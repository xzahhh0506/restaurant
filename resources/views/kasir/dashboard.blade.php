@extends('layouts.admin')

@section('title', 'Kasir Dashboard')
@section('header-title', 'Dasbor Kasir')

@section('content')
<style>
    .grid-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 25px;
    }
    .cta-card {
        background-color: var(--accent-primary);
        color: var(--text-primary);
        padding: 30px;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
        transition: background-color 0.3s ease;
    }
    .cta-card:hover {
        background-color: var(--accent-secondary);
    }
    .cta-card i {
        font-size: 3rem;
        margin-bottom: 15px;
    }
    .cta-card h2 {
        margin: 0;
        font-family: 'Montserrat', sans-serif;
    }
    .stat-card {
        background-color: var(--bg-sidebar);
        padding: 20px;
        border-radius: 8px;
        border-left: 5px solid var(--accent-primary);
    }
    .stat-card h3 {
        margin: 0 0 5px 0;
        font-size: 2rem;
        font-family: 'Montserrat', sans-serif;
    }
    .stat-card p {
        margin: 0;
        color: var(--text-secondary);
    }
    .content-box {
        background-color: var(--bg-sidebar);
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 25px;
    }
    .content-box h3 {
        margin-top: 0;
        font-family: 'Montserrat', sans-serif;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 10px;
    }
    .content-table {
        width: 100%;
        border-collapse: collapse;
    }
    .content-table th, .content-table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
    }
    .content-table th {
        background-color: var(--bg-main);
    }
    .content-table tbody tr:hover {
        background-color: var(--bg-content);
    }
    .btn-action {
        background-color: var(--accent-primary);
        color: white;
        padding: 8px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.3s;
    }
    .btn-action:hover {
        background-color: var(--accent-secondary);
    }
    .empty-state {
        text-align: center;
        padding: 40px;
        color: var(--text-secondary);
    }
</style>

<div class="grid-container">
    <a href="{{ route('transaksi.create') }}" style="text-decoration: none;">
        <div class="cta-card">
            <i class="fas fa-cash-register"></i>
            <h2>Buat Transaksi Baru</h2>
        </div>
    </a>
    <div class="stat-card">
        <h3>{{ $transaksiHariIni ?? '0' }}</h3>
        <p>Transaksi Hari Ini</p>
    </div>
</div>

<div class="content-box">
    <h3><i class="fas fa-file-invoice-dollar"></i> Pesanan Siap Dibayar</h3>
    <table class="content-table">
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Waiter</th> {{-- Judul kolom tetap --}}
                <th>Total Tagihan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesananBelumBayar as $pesanan)
                <tr>
                    <td>#{{ $pesanan->idpesanan }}</td>
                    {{-- PERBAIKAN 1: Tampilkan nama asli Waiter --}}
                    <td>{{ $pesanan->user->name ?? 'N/A' }}</td>
                    <td>Rp {{ number_format($pesanan->subtotal) }}</td>
                    <td>
                        <a href="{{ route('transaksi.create', ['idpesanan[]' => $pesanan->idpesanan]) }}" class="btn-action">Bayar</a>
                    </td>
                </tr>
            @empty
                {{-- ... --}}
            @endforelse
        </tbody>
    </table>
</div>

<div class="content-box">
    <h3><i class="fas fa-history"></i> Transaksi Terakhir</h3>
    <table class="content-table">
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Kasir</th> {{-- Judul kolom tetap --}}
                <th>Total Dibayar</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksiTerakhir as $transaksi)
                <tr>
                    <td>#{{ $transaksi->idtransaksi }}</td>
                    {{-- PERBAIKAN 2: Tampilkan nama asli Kasir --}}
                    <td>{{ $transaksi->user->name ?? 'N/A' }}</td>
                    <td>Rp {{ number_format($transaksi->total_harga) }}</td>
                    <td>{{ $transaksi->created_at->format('d M Y, H:i') }}</td>
                </tr>
            @empty
                {{-- ... --}}
            @endforelse
        </tbody>
    </table>
</div>

@endsection