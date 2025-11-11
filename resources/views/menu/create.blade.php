@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('header-title', 'Tambah Menu Baru')

@section('content')
<style>
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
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
    /* Style khusus untuk input file agar lebih konsisten */
    .form-control[type="file"] {
        padding: 9px;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--accent-primary);
    }
    .btn-back {
        background-color: var(--bg-main);
        color: var(--text-secondary);
        padding: 10px 18px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
        margin-right: 10px;
    }
    .btn-back:hover { color: var(--text-primary); }
</style>

<div class="content-box">
    <div class="content-box-header">
        <h3>Formulir Tambah Menu</h3>
    </div>

    {{-- HANYA ADA SATU FORM DI SINI --}}
    {{-- PERBAIKAN: Menambahkan enctype="multipart/form-data" untuk upload file --}}
    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="namamenu">Nama Menu</label>
            <input type="text" id="namamenu" name="namamenu" class="form-control" placeholder="Contoh: Nasi Goreng Spesial" required>
        </div>
        
        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" class="form-control" placeholder="Contoh: 25000" min="0" required>
        </div>

        {{-- Input baru untuk Kategori --}}
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="form-control" required>
                <option value="" disabled selected>-- Pilih Kategori --</option>
                <option value="Makanan Utama">Makanan Utama</option>
                <option value="Makanan Ringan">Makanan Ringan</option>
                <option value="Minuman">Minuman</option>
                <option value="Dessert">Dessert</option>
            </select>
        </div>

        {{-- Input baru untuk Gambar --}}
        <div class="form-group">
            <label for="gambar">Gambar Menu</label>
            <input type="file" id="gambar" name="gambar" class="form-control">
        </div>
        
        <div style="margin-top: 25px;">
            <a href="{{ route('menus.index') }}" class="btn-back">Batal</a>
            <button type="submit" class="btn-action">Simpan Menu</button>
        </div>
    </form>
</div>
@endsection