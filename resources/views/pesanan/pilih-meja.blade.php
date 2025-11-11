@extends('layouts.admin')

@section('title', 'Pilih Meja')
@section('header-title', 'Mulai Pesanan Baru: Pilih Meja')

@section('content')
<style>
    /* Menggunakan kembali style mewah dari halaman Status Meja Admin */
    .meja-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 20px; }
    .meja-card { background-color: var(--bg-sidebar); border-radius: 12px; padding: 20px; text-align: center; border: 1px solid var(--border-color); transition: all 0.3s ease; position: relative; overflow: hidden; text-decoration: none; display: block; }
    .meja-card:hover { transform: translateY(-8px); box-shadow: 0 12px B30px rgba(0,0,0,0.4); }
    .meja-card .status-dot { position: absolute; top: 10px; right: 10px; width: 12px; height: 12px; border-radius: 50%; }
    .meja-card h4 { margin: 10px 0 5px 0; font-family: 'Montserrat', sans-serif; font-size: 2rem; font-weight: bold; }
    .meja-card p { margin: 0; font-size: 0.8rem; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }

    /* Style untuk TERSEDIA (bisa diklik) */
    .status-tersedia { border-bottom: 5px solid #2ecc71; }
    .status-tersedia h4, .status-tersedia p { color: #2ecc71; }
    .status-tersedia .status-dot { background-color: #2ecc71; }
    
    /* Style untuk TIDAK TERSEDIA (tidak bisa diklik) */
    .status-tidak-tersedia { border-bottom: 5px solid #e74c3c; cursor: not-allowed; background-color: var(--bg-content); }
    .status-tidak-tersedia h4, .status-tidak-tersedia p { color: #7f8c8d; }
    .status-tidak-tersedia .status-dot { background-color: #e74c3c; }
    .status-tidak-tersedia:hover { transform: none; box-shadow: none; }
</style>

<div class="content-box">
    <div class="content-box-header">
        <h3><i class="fas fa-map-marker-alt"></i> Pilih Meja yang Tersedia</h3>
    </div>
    
    <div class="meja-grid">
        @for ($i = 1; $i <= $totalMeja; $i++)
            @php
                $namaMeja = 'Meja ' . $i;
                $isTerisi = $mejaTerisi->contains($namaMeja);
            @endphp
            
            @if ($isTerisi)
                {{-- Tampilan Meja Terisi (tidak bisa diklik) --}}
                <div class="meja-card status-tidak-tersedia">
                    <span class="status-dot"></span>
                    <h4>{{ $i }}</h4>
                    <p>Terisi</p>
                </div>
            @else
                {{-- Tampilan Meja Tersedia (bisa diklik & mengarah ke katalog menu) --}}
                <a href="{{ route('pesanan.menu', ['nomor_meja' => $namaMeja]) }}" class="meja-card status-tersedia">
                    <span class="status-dot"></span>
                    <h4>{{ $i }}</h4>
                    <p>Tersedia</p>
                </a>
            @endif
        @endfor
    </div>
</div>
@endsection