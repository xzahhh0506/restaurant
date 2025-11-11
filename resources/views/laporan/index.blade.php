@extends('layouts.admin')

@section('title', 'Generate Laporan')
@section('header-title', 'Filter Laporan Penjualan')

@section('content')
<style>
    .filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr auto; /* 2 kolom untuk tanggal, 1 untuk tombol */
        gap: 20px;
        align-items: end; /* Membuat label, input, dan tombol sejajar di bagian bawah */
    }
    
    /* Style umum untuk form group yang mungkin belum ada di layout utama */
    .form-group {
        display: flex;
        flex-direction: column;
    }
    .form-group label {
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-secondary);
    }
    .form-control {
        width: 100%;
        padding: 12px;
        background-color: var(--bg-main);
        border: 1px solid var(--border-color);
        border-radius: 5px;
        color: var(--text-primary);
        font-size: 1rem;
        box-sizing: border-box;
    }
    /* Mengatur warna calendar picker agar sesuai tema gelap */
    .form-control::-webkit-calendar-picker-indicator {
        filter: invert(0.8);
    }
    
    /* Style untuk tombol Cetak Semua */
    .btn-secondary-action {
        display: inline-block;
        margin-top: 15px;
        background-color: var(--bg-main);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        padding: 10px 18px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-secondary-action:hover {
        background-color: var(--bg-content);
        color: var(--text-primary);
    }
</style>

<div class="content-box">
    <h3><i class="fas fa-filter"></i> Pilih Rentang Tanggal (Laporan Spesifik)</h3>
    <p style="margin-top: -10px; color: var(--text-secondary);">Pilih rentang tanggal untuk melihat laporan penjualan pada periode tertentu.</p>
    
    <form action="{{ route('laporan.generate') }}" method="POST" class="filter-form">
        @csrf
        <div class="form-group">
            <label for="start_date">Tanggal Mulai</label>
            <input type="date" id="start_date" name="start_date" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="end_date">Tanggal Selesai</label>
            <input type="date" id="end_date" name="end_date" class="form-control" required>
        </div>

        {{-- PERBAIKAN TOMBOL "TAMPILKAN" DI SINI --}}
        <div class="form-group">
            <button type="submit" class="btn-action" style="width: 100%; padding: 12px;">
                <i class="fas fa-search"></i> Tampilkan
            </button>
        </div>
    </form>
    
    <div style="margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 20px;">
        <h4 style="margin: 0 0 10px 0; font-family: 'Montserrat', sans-serif; color: var(--text-secondary);"><i class="fas fa-globe-asia"></i> Laporan Keseluruhan</h4>
        <p style="margin-top: -5px; color: var(--text-secondary);">Atau, cetak semua data transaksi yang pernah tercatat ke dalam satu file PDF.</p>
        <a href="{{ route('laporan.cetak.semua') }}" class="btn-secondary-action">
            <i class="fas fa-file-pdf"></i> Cetak Semua Laporan (PDF)
        </a>
    </div>

</div>
@endsection