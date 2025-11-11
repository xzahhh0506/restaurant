@extends('layouts.admin')

@section('title', 'Konfirmasi Pesanan')
@section('header-title', 'Konfirmasi Detail Pesanan')

@section('content')
<style>
    /* Animasi */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Kontainer Utama yang Mewah */
    .receipt-container {
        max-width: 600px;
        margin: auto;
        background-color: var(--bg-sidebar);
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        animation: fadeIn 0.5s ease-out;
        overflow: hidden;
    }

    /* === Style untuk Bagian Atas (Struk Digital) === */
    .receipt-header { padding: 25px; text-align: center; border-bottom: 1px dashed var(--border-color); }
    .receipt-header h3 { margin: 0; font-family: 'Montserrat', sans-serif; font-size: 1.5rem; }
    .receipt-body { padding: 25px; }
    .receipt-items { list-style: none; padding: 0; margin: 0 0 20px 0; }
    .receipt-item { display: flex; align-items: center; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--border-color); }
    .receipt-item:last-child { border-bottom: none; }
    .item-image { width: 50px; height: 50px; border-radius: 8px; background-size: cover; background-position: center; flex-shrink: 0; }
    .item-details { flex-grow: 1; }
    .item-details strong { display: block; font-size: 1.1rem; }
    .item-details span { font-size: 0.9rem; color: var(--text-secondary); }
    .item-price { font-size: 1.1rem; font-weight: bold; }
    .receipt-total { padding: 20px 0; border-top: 1px dashed var(--border-color); margin-top: 10px; display: flex; justify-content: space-between; align-items: center; font-family: 'Montserrat', sans-serif; }
    .receipt-total .label { font-size: 1.2rem; font-weight: 500; color: var(--text-secondary); }
    .receipt-total .value { font-size: 2rem; font-weight: bold; color: var(--accent-primary); }

    /* === Style untuk Bagian Bawah (Form Aksi) === */
    .form-section {
        padding: 30px;
        background-color: var(--bg-content);
        border-top: 1px solid var(--border-color);
    }
    .form-group {
        margin-bottom: 25px;
    }
    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 500;
        color: var(--text-secondary);
        font-size: 1rem;
    }
    .form-control {
        width: 100%;
        padding: 14px;
        background-color: var(--bg-main);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        color: var(--text-primary);
        font-size: 1rem;
        box-sizing: border-box;
        -webkit-appearance: none; -moz-appearance: none; appearance: none;
        background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23a4b0be%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E');
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 0.65em auto;
        transition: all 0.3s ease;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--accent-primary);
        box-shadow: 0 0 0 3px rgba(230, 126, 34, 0.2);
    }
    .button-group {
        margin-top: 30px;
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 15px;
    }
    .button-group > * {
        padding: 14px 20px;
        font-size: 1rem;
        font-weight: bold;
        border-radius: 8px;
        text-decoration: none;
        text-align: center;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn-back {
        background-color: transparent;
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }
    .btn-back:hover {
        background-color: var(--bg-main);
        color: var(--text-primary);
        border-color: var(--accent-primary);
    }
    .btn-action {
        background-color: var(--accent-primary);
        color: white;
    }
    .btn-action:hover {
        background-color: var(--accent-secondary);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(230, 126, 34, 0.3);
    }
</style>

<div class="receipt-container">
    {{-- BAGIAN ATAS (Sudah Benar) --}}
    <div class="receipt-header">
        <h3><i class="fas fa-receipt"></i> Ringkasan Pesanan</h3>
    </div>
    <div class="receipt-body">
        <ul class="receipt-items">
            @php
                $items = request()->get('items', []);
                $totalKeseluruhan = 0;
            @endphp
            @forelse($items as $id => $item)
                @php
                    $menu = \App\Models\Menu::find($item['id']);
                    if(!$menu) continue;
                    $subtotal = $menu->harga * $item['qty'];
                    $totalKeseluruhan += $subtotal;
                @endphp
                <li>
                    <div class="receipt-item">
                        <div class="item-image" style="background-image: url('{{ $menu->gambar ? asset('storage/' . $menu->gambar) : 'https://via.placeholder.com/100x100.png?text=??' }}')"></div>
                        <div class="item-details">
                            <strong>{{ $menu->namamenu }}</strong>
                            <span>{{ $item['qty'] }} x Rp {{ number_format($menu->harga) }}</span>
                        </div>
                        <div class="item-price">Rp {{ number_format($subtotal) }}</div>
                    </div>
                </li>
            @empty
                <li class="empty-state" style="padding: 20px 0;">Tidak ada item yang dipilih.</li>
            @endforelse
        </ul>
        <div class="receipt-total">
            <span class="label">Total Keseluruhan</span>
            <span class="value">Rp {{ number_format($totalKeseluruhan) }}</span>
        </div>
    </div>
    
    {{-- BAGIAN BAWAH --}}
    <div class="form-section">
        <form action="{{ route('pesanan.store') }}" method="POST">
            @csrf
            @foreach($items as $id => $item)
                <input type="hidden" name="pesanans[{{ $id }}][idmenu]" value="{{ $item['id'] }}">
                <input type="hidden" name="pesanans[{{ $id }}][jumlah]" value="{{ $item['qty'] }}">
            @endforeach
            
<div class="form-group">
    <label for="nomor_meja">Nomor Meja</label>
    <input type="text" id="nomor_meja" name="nomor_meja" class="form-control" 
           value="{{ request('nomor_meja') }}" readonly required
           style="background-color: var(--bg-main); cursor: not-allowed; text-align: center; font-weight: bold; font-size: 1.1rem;">
</div>
            
            <div class="form-group">
                <label for="idpelanggan">Pelanggan (Opsional)</label>
                <select id="idpelanggan" name="idpelanggan" class="form-control">
                    <option value="">-- Tanpa Pelanggan Terdaftar --</option>
                    @foreach ($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->idpelanggan }}">{{ $pelanggan->namapelanggan }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="button-group">
                <a href="{{ route('pesanan.menu', ['nomor_meja' => request('nomor_meja')]) }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                <button type="submit" class="btn-action" @if(empty($items)) disabled @endif>
                    <i class="fas fa-save"></i> Simpan Semua Pesanan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection