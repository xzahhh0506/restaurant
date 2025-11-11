@extends('layouts.admin')

@section('title', 'Daftar Pesanan')
@section('header-title', 'Daftar Pesanan Aktif')

@section('content')
<style>
    /* 
       Menggunakan style yang sama persis dengan halaman transaksi
       untuk konsistensi visual yang maksimal.
    */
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
    .status-badge {
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: center;
        display: inline-block;
    }
    .status-aktif {
        background-color: rgba(52, 152, 219, 0.2);
        color: #3498db;
    }
    .status-selesai {
        background-color: rgba(46, 204, 113, 0.2);
        color: #2ecc71;
    }
    .text-center { text-align: center; }
</style>

<div class="content-box">
    <div class="content-box-header">
        <h3><i class="fas fa-tasks"></i> Pesanan yang Anda Tangani</h3>
        <a href="{{ route('pesanan.create') }}" class="btn-action"><i class="fas fa-plus"></i> Buat Pesanan Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="background-color: #27ae60; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <table class="content-table">
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>No. Meja</th>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesanans as $pesanan)
                <tr>
                    <td>#{{ $pesanan->idpesanan }}</td>
                    <td><strong>{{ $pesanan->nomor_meja }}</strong></td>
                    <td>{{ $pesanan->menu->namamenu ?? 'Menu Telah Dihapus' }}</td>
                    <td>x{{ $pesanan->jumlah }}</td>
                    <td>Rp {{ number_format($pesanan->subtotal) }}</td>
                    <td class="text-center">
                        @if ($pesanan->idtransaksi)
                            <span class="status-badge status-selesai">Dibayar</span>
                        @else
                            <span class="status-badge status-aktif">Aktif</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        <i class="fas fa-box-open" style="font-size: 2rem; margin-bottom: 10px;"></i>
                        <p style="margin: 0;">Anda belum memiliki pesanan aktif saat ini.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection