@extends('layouts.admin')

@section('title', 'Kelola Menu')
@section('header-title', 'Manajemen Menu')

@section('content')
<style>
    .menu-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    .search-box {
        position: relative;
        width: 300px;
    }
    .search-box input {
        width: 100%;
        padding: 10px 15px 10px 40px;
        background-color: var(--bg-main);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        color: var(--text-primary);
        font-size: 1rem;
    }
    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
    }
    .btn-action {
        background-color: var(--accent-primary);
        color: white;
        padding: 10px 18px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-action:hover {
        background-color: var(--accent-secondary);
    }
    .action-buttons a, .action-buttons button {
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 5px;
        margin-right: 5px;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s ease;
    }
    .btn-edit { background-color: #3498db; }
    .btn-edit:hover { background-color: #2980b9; }
    .btn-delete { background-color: #e74c3c; }
    .btn-delete:hover { background-color: #c0392b; }
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }
    .menu-card {
        background-color: var(--bg-sidebar);
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.3);
    }

    /* ======================================================= */
    /* == PERBAIKAN DI SINI: TAMBAHKAN KEMBALI BLOK CSS INI == */
    /* ======================================================= */
    .menu-card-image {
        height: 180px;
        background-color: var(--bg-content);
        background-size: cover;
        background-position: center;
    }
    .menu-card-body {
        padding: 20px;
        flex-grow: 1;
    }
    .menu-card-category {
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--accent-primary);
        margin-bottom: 5px;
    }
    .menu-card-body h4 {
        margin: 0 0 10px 0;
        font-family: 'Montserrat', sans-serif;
        font-size: 1.2rem;
    }
    .menu-card-body p {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .menu-card-footer {
        padding: 15px 20px;
        background-color: var(--bg-content);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
</style>

<div class="content-box">
    <div class="menu-controls">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="menuSearch" placeholder="Cari menu...">
        </div>
        <a href="{{ route('menus.create') }}" class="btn-action"><i class="fas fa-plus"></i> Tambah Menu Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="background-color: #27ae60; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="menu-grid">
        @forelse ($menus as $menu)
        <div class="menu-card" data-name="{{ strtolower($menu->namamenu) }}">
            <div class="menu-card-image" style="background-image: url('{{ $menu->gambar ? asset('storage/' . $menu->gambar) : 'https://via.placeholder.com/300x200.png?text=No+Image' }}')"></div>
            <div class="menu-card-body">
                <div class="menu-card-category">{{ $menu->kategori }}</div>
                <h4>{{ $menu->namamenu }}</h4>
                <p>Rp {{ number_format($menu->harga) }}</p>
            </div>
            <div class="menu-card-footer action-buttons">
                <a href="{{ route('menus.edit', $menu->idmenu) }}" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                <form action="{{ route('menus.destroy', $menu->idmenu) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete"><i class="fas fa-trash"></i> Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <p class="empty-state" style="grid-column: 1 / -1;">Belum ada data menu. Silakan tambahkan menu baru.</p>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('menuSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let cards = document.querySelectorAll('.menu-card');
    
    cards.forEach(card => {
        let name = card.dataset.name;
        if (name.includes(filter)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
});
</script>
@endpush