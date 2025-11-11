@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('header-title', 'Edit Menu: ' . $menu->namamenu)

@section('content')
<style>
    /* ... (semua style Anda sudah benar, tidak perlu diubah) ... */
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: var(--text-secondary); }
    .form-control { width: 100%; padding: 12px; background-color: var(--bg-main); border: 1px solid var(--border-color); border-radius: 5px; color: var(--text-primary); font-size: 1rem; box-sizing: border-box; }
    .form-control[type="file"] { padding: 9px; }
    .form-control:focus { outline: none; border-color: var(--accent-primary); }
    .btn-back { background-color: var(--bg-main); color: var(--text-secondary); padding: 10px 18px; border-radius: 5px; text-decoration: none; font-weight: 500; transition: color 0.3s; margin-right: 10px; }
    .btn-back:hover { color: var(--text-primary); }
    .current-image-preview { margin-top: 15px; }
    .current-image-preview img { max-width: 200px; border-radius: 5px; }
</style>

<div class="content-box">
    <div class="content-box-header">
        <h3>Formulir Edit Menu</h3>
    </div>

    {{-- HANYA ADA SATU FORM --}}
    {{-- PERBAIKAN: Menggunakan action ke route 'menus.update' dan enctype --}}
    <form action="{{ route('menus.update', $menu->idmenu) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- PENTING untuk proses update --}}
        
        <div class="form-group">
            <label for="namamenu">Nama Menu</label>
            <input type="text" id="namamenu" name="namamenu" class="form-control" value="{{ old('namamenu', $menu->namamenu) }}" required>
        </div>
        
        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" class="form-control" value="{{ old('harga', $menu->harga) }}" min="0" required>
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="form-control" required>
                {{-- Logika untuk memilih kategori yang sudah tersimpan --}}
                @php $kategoriMenu = old('kategori', $menu->kategori); @endphp
                <option value="Makanan Utama" @if($kategoriMenu == 'Makanan Utama') selected @endif>Makanan Utama</option>
                <option value="Makanan Ringan" @if($kategoriMenu == 'Makanan Ringan') selected @endif>Makanan Ringan</option>
                <option value="Minuman" @if($kategoriMenu == 'Minuman') selected @endif>Minuman</option>
                <option value="Dessert" @if($kategoriMenu == 'Dessert') selected @endif>Dessert</option>
            </select>
        </div>

        <div class="form-group">
            <label for="gambar">Ganti Gambar Menu (Opsional)</label>
            <input type="file" id="gambar" name="gambar" class="form-control">

            {{-- Menampilkan pratinjau gambar yang ada saat ini --}}
            @if ($menu->gambar)
                <div class="current-image-preview">
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">Gambar Saat Ini:</p>
                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->namamenu }}">
                </div>
            @endif
        </div>
        
        <div style="margin-top: 25px;">
            <a href="{{ route('menus.index') }}" class="btn-back">Batal</a>
            <button type="submit" class="btn-action">Update Menu</button>
        </div>
    </form>
</div>
@endsection