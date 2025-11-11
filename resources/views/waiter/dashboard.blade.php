@extends('layouts.admin')

@section('title', 'Waiter Dashboard')
@section('header-title', 'Dasbor Waiter')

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
    .empty-state {
        text-align: center;
        padding: 40px;
        color: var(--text-secondary);
    }
</style>

<div class="grid-container">
    <a href="{{ route('pesanan.create') }}" style="text-decoration: none;">
        <div class="cta-card">
            <i class="fas fa-concierge-bell"></i>
            <h2>Buat Pesanan Baru</h2>
        </div>
    </a>
    <div class="stat-card">
        <h3>{{ $pesananHariIni ?? 0 }}</h3>
        <p>Pesanan Anda Hari Ini</p>
    </div>
</div>

<div class="content-box">
    <h3><i class="fas fa-tasks"></i> Pesanan Aktif Anda (Belum Dibayar)</h3>
    <table class="content-table">
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Pelanggan</th>
                <th>Menu</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesananAktif as $pesanan)
                <tr>
                    <td>#{{ $pesanan->id }}</td>
                    <td>{{ $pesanan->pelanggan->nama_pelanggan ?? 'N/A' }}</td>
                    <td>{{ $pesanan->menu->nama_menu ?? 'N/A' }}</td>
                    <td>{{ $pesanan->jumlah }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-state">Anda tidak memiliki pesanan aktif.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection