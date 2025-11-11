@extends('layouts.admin')

@section('title', 'Hasil Laporan')
@section('header-title', 'Laporan Penjualan')

@section('content')
<style>
    .report-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        background-color: var(--bg-sidebar);
        padding: 25px;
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
    }
    .content-box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    .content-box-header h3 {
        margin: 0;
        font-family: 'Montserrat', sans-serif;
    }
    .btn-back {
        background-color: var(--bg-main);
        color: var(--text-secondary);
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }
    .btn-back:hover {
        color: var(--text-primary);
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
</style>

<div class="report-summary">
    <div class="stat-card">
        <h3>{{ $transaksis->count() }}</h3>
        <p>Total Transaksi</p>
    </div>
    <div class="stat-card">
        <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
        <p>Total Pendapatan</p>
    </div>
</div>

<div class="content-box">
    <div class="content-box-header">
        {{-- Menampilkan rentang tanggal yang dipilih --}}
        <h3>Detail Transaksi Periode {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</h3>
        <a href="{{ route('laporan.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Filter</a>
    </div>

    <table class="content-table">
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksis as $transaksi)
                <tr>
                    <td>#{{ $transaksi->idtransaksi }}</td>
                    <td>{{ $transaksi->created_at->format('d M Y, H:i') }}</td>
                    <td>{{ $transaksi->user->name ?? 'N/A' }}</td>
                    <td>{{ $transaksi->pelanggan->namapelanggan ?? '-' }}</td>
                    <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                {{-- INI BAGIAN PENTING --}}
                <tr>
                    <td colspan="5" class="empty-state">
                        <i class="fas fa-box-open" style="font-size: 2rem; margin-bottom: 10px;"></i>
                        <p style="margin: 0;">Tidak ada data transaksi pada periode tanggal yang dipilih.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection