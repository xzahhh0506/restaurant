@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')
@section('header-title', 'Riwayat Transaksi')

@section('content')
<style>
    /* ... (semua style Anda yang sudah ada tetap sama) ... */
    .content-box {
        background-color: var(--bg-sidebar);
        padding: 25px;
        border-radius: 8px;
    }
    .content-box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    .content-box-header h3 {
        margin: 0;
        font-family: 'Montserrat', sans-serif;
    }
    .content-table {
        width: 100%;
        border-collapse: collapse;
    }
    .content-table th, .content-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
    }
    .content-table th {
        background-color: var(--bg-main);
        font-family: 'Montserrat', sans-serif;
    }
    .content-table tbody tr:hover {
        background-color: var(--bg-content);
    }
    .empty-state {
        text-align: center;
        padding: 40px;
        color: var(--text-secondary);
    }
    /* Style untuk tombol aksi */
    .action-buttons a {
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 5px;
        color: white;
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s ease;
    }
    .btn-print { background-color: #3498db; } /* Biru */
    .btn-print:hover { background-color: #2980b9; }

</style>

<div class="content-box">
    <div class="content-box-header">
        <h3><i class="fas fa-history"></i> Transaksi Hari Ini</h3>
        <a href="{{ route('transaksi.create') }}" class="btn-action"><i class="fas fa-plus"></i> Proses Pembayaran</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="background-color: #27ae60; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <table class="content-table">
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Waktu</th>
                <th>Kasir</th>
                <th>Total Harga</th>
                <th>Total Bayar</th>
                <th>Kembalian</th> {{-- <-- PERBAIKAN 1: Tambah header kolom --}}
                <th width="100px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $transaksi)
                <tr>
                    <td>#{{ $transaksi->idtransaksi }}</td>
                    <td>{{ $transaksi->created_at->format('H:i:s') }}</td>
                    <td>{{ $transaksi->user->name ?? 'N/A' }}</td>
                    <td>Rp {{ number_format($transaksi->total_harga) }}</td>
                    <td>Rp {{ number_format($transaksi->total_bayar) }}</td>
                    
                    {{-- <-- PERBAIKAN 2: Tampilkan data kembalian --}}
                    <td>Rp {{ number_format($transaksi->kembalian) }}</td> 

                    <td class="action-buttons">
                        <a href="{{ route('transaksi.cetak', $transaksi->idtransaksi) }}" class="btn-print" target="_blank">
                            <i class="fas fa-print"></i> Cetak
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    {{-- <-- PERBAIKAN 3: Ubah colspan menjadi 7 --}}
                    <td colspan="7" class="empty-state">
                        <i class="fas fa-box-open" style="font-size: 2rem; margin-bottom: 10px;"></i>
                        <p style="margin: 0;">Belum ada transaksi yang tercatat hari ini.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection