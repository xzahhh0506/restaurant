@extends('layouts.admin')

@section('title', 'Pilih Menu Pesanan')
@section('header-title', 'Katalog Menu')

@section('content')
<style>
    .order-layout { display: grid; grid-template-columns: 1fr 350px; gap: 25px; align-items: start; }
    .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; }
    .menu-card { background-color: var(--bg-sidebar); border-radius: 8px; overflow: hidden; cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease; text-align: center; }
    .menu-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.2); }
    .menu-card-image { height: 120px; background-size: cover; background-position: center; }
    .menu-card-body { padding: 15px; }
    .menu-card-body h5 { margin: 0; font-size: 1rem; color: var(--text-primary); }
    .menu-card-body p { margin: 5px 0 0 0; font-size: 0.9rem; color: var(--accent-primary); font-weight: bold; }
    
    .cart { background-color: var(--bg-sidebar); border-radius: 8px; padding: 20px; position: sticky; top: 20px; }
    .cart h4 { margin-top: 0; border-bottom: 1px solid var(--border-color); padding-bottom: 10px; }
    .cart-items { list-style: none; padding: 0; margin: 0; max-height: 300px; overflow-y: auto; }
    .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border-color); }
    .cart-item:last-child { border-bottom: none; }
    .cart-item-info span { display: block; font-size: 0.9rem; color: var(--text-secondary); }
    .cart-item-controls { display: flex; align-items: center; gap: 10px; }
    .cart-item-controls button { background: none; border: 1px solid var(--border-color); color: var(--text-primary); width: 25px; height: 25px; border-radius: 50%; cursor: pointer; transition: background-color 0.2s ease; }
    .cart-item-controls button:hover { background-color: var(--bg-main); }
    .cart-total { margin-top: 20px; border-top: 2px solid var(--border-color); padding-top: 15px; display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: bold; }
    .empty-state { padding: 20px 0; text-align: center; color: var(--text-secondary); }
</style>

<div class="order-layout">
    {{-- Kolom Kiri: Daftar Menu --}}
    <div class="content-box">
        <h3><i class="fas fa-utensils"></i> Pilih Item untuk Dipesan (Meja: {{ request('nomor_meja') }})</h3>
        <div class="menu-grid">
            @foreach ($menus as $menu)
                {{-- PERBAIKAN 1: Menggunakan @json untuk nama menu yang aman --}}
                <div class="menu-card" onclick='addToCart({{ $menu->idmenu }}, @json($menu->namamenu), {{ $menu->harga }})'>
                    <div class="menu-card-image" style="background-image: url('{{ $menu->gambar ? asset('storage/' . $menu->gambar) : 'https://via.placeholder.com/200x150.png?text=No+Image' }}')"></div>
                    <div class="menu-card-body">
                        <h5>{{ $menu->namamenu }}</h5>
                        <p>Rp {{ number_format($menu->harga) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Kolom Kanan: Keranjang Pesanan --}}
    <div class="cart">
        <h4><i class="fas fa-shopping-cart"></i> Keranjang Pesanan</h4>
        <ul class="cart-items" id="cart-items">
            <li class="empty-state" id="cart-empty">Keranjang kosong.</li>
        </ul>
        <div class="cart-total">
            <span>Total:</span>
            <span id="cart-total">Rp 0</span>
        </div>
        
        <form action="{{ route('pesanan.create') }}" method="GET" id="checkout-form" style="margin-top: 20px;">
            <input type="hidden" name="nomor_meja" value="{{ request('nomor_meja') }}" id="nomor_meja_input">
        
            <button type="submit" class="btn-action" style="width: 100%;">
                <i class="fas fa-arrow-right"></i> Lanjutkan ke Form
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cart = {}; // Objek untuk menyimpan item di keranjang

    const cartItemsEl = document.getElementById('cart-items');
    const cartTotalEl = document.getElementById('cart-total');
    const cartEmptyEl = document.getElementById('cart-empty');
    const checkoutForm = document.getElementById('checkout-form');

    function addToCart(id, name, price) {
        if (cart[id]) {
            cart[id].quantity++;
        } else {
            cart[id] = { name, price, quantity: 1 };
        }
        renderCart();
    }

    function removeFromCart(id) {
        if (cart[id] && cart[id].quantity > 1) {
            cart[id].quantity--;
        } else {
            delete cart[id];
        }
        renderCart();
    }

    function renderCart() {
        cartItemsEl.innerHTML = '';
        let total = 0;

        if (Object.keys(cart).length === 0) {
            // Cek apakah elemen cart-empty ada sebelum menggunakannya
            if(cartEmptyEl) cartItemsEl.appendChild(cartEmptyEl);
        } else {
            for (const id in cart) {
                const item = cart[id];
                total += item.price * item.quantity;
                
                const li = document.createElement('li');
                li.className = 'cart-item';
                
                // PERBAIKAN 2: Memastikan semua argumen dikirim ke addToCart
                // Menggunakan JSON.stringify untuk menangani nama dengan karakter spesial
                li.innerHTML = `
                    <div class="cart-item-info">
                        <strong>${item.name}</strong>
                        <span>Rp ${item.price.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="cart-item-controls">
                        <button type="button" onclick="removeFromCart(${id})">-</button>
                        <span>${item.quantity}</span>
                        <button type="button" onclick='addToCart(${id}, ${JSON.stringify(item.name)}, ${item.price})'>+</button>
                    </div>
                `;
                cartItemsEl.appendChild(li);
            }
        }
        cartTotalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        updateCheckoutForm();
    }

    function updateCheckoutForm() {
        Array.from(checkoutForm.querySelectorAll('input:not(#nomor_meja_input)'))
             .forEach(input => input.remove());

        for (const id in cart) {
            const item = cart[id];
            
            const inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = 'items[' + id + '][id]';
            inputId.value = id;
            checkoutForm.appendChild(inputId);

            const inputQty = document.createElement('input');
            inputQty.type = 'hidden';
            inputQty.name = 'items[' + id + '][qty]';
            inputQty.value = item.quantity;
            checkoutForm.appendChild(inputQty);
        }
    }

    renderCart(); // Render awal
</script>
@endpush