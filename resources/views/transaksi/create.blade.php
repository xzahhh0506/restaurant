@extends('layouts.admin')

@section('title', 'Proses Pembayaran')
@section('header-title', 'Formulir Pembayaran')

@section('content')
<style>
    /* ... (semua style lain yang sudah ada tetap sama) ... */
    .payment-layout { display: grid; grid-template-columns: 1fr 400px; gap: 25px; align-items: start; }
    .content-box h3 { margin-top: 0; font-family: 'Montserrat', sans-serif; border-bottom: 1px solid var(--border-color); padding-bottom: 10px; margin-bottom: 20px; }
    .order-list { list-style: none; padding: 0; margin: 0; max-height: 450px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 8px; }
    .order-item { display: flex; align-items: center; padding: 15px 20px; border-bottom: 1px solid var(--border-color); cursor: pointer; transition: background-color 0.2s ease; user-select: none; }
    .order-item:last-child { border-bottom: none; }
    .order-item:hover { background-color: var(--bg-content); }
    .order-item.selected { background-color: rgba(230, 126, 34, 0.15); border-left: 3px solid var(--accent-primary); padding-left: 17px; }
    .order-item input[type="checkbox"] { display: none; }
    .order-info { flex-grow: 1; }
    .order-info strong { display: block; color: var(--text-primary); font-size: 1.1rem; }
    .order-info span { font-size: 0.9rem; color: var(--text-secondary); }
    .order-price { font-weight: 500; font-size: 1.1rem; color: var(--text-primary); }
    .total-display { background-color: var(--bg-main); padding: 20px; border-radius: 8px; text-align: center; }
    .total-display p { margin: 0; color: var(--text-secondary); font-size: 1rem; }
    .total-display h2 { margin: 5px 0 0 0; font-family: 'Montserrat', sans-serif; font-size: 2.2rem; color: var(--accent-primary); }
    
    /* STYLE BARU UNTUK MERAPIKAN KOLOM KANAN */
    .payment-form-column { display: flex; flex-direction: column; gap: 20px; }
    .payment-details { display: flex; flex-direction: column; gap: 8px; }
    .detail-row { display: flex; justify-content: space-between; font-size: 1rem; }
    .detail-row .label { color: var(--text-secondary); }
    .detail-row .value { font-weight: 500; color: var(--text-primary); }
    #kembalian-display.positive { color: #2ecc71; }
    #kembalian-display.negative { color: #e74c3c; }
</style>

<div class="payment-layout">
    {{-- Kolom Kiri: Daftar Pesanan (Tidak Berubah) --}}
    <div class="content-box">
        <h3><i class="fas fa-list-ul"></i> Pilih Pesanan yang Akan Dibayar</h3>
        <ul id="order-list" class="order-list">
            @forelse ($pesananBelumBayar as $pesanan)
                <li class="order-item" data-id="checkbox-{{ $pesanan->idpesanan }}">
                    <input type="checkbox" name="idpesanan[]" value="{{ $pesanan->idpesanan }}" form="payment-form" 
                           data-subtotal="{{ $pesanan->subtotal }}" id="checkbox-{{ $pesanan->idpesanan }}">
                    <div class="order-info">
                        <strong>{{ $pesanan->menu->namamenu }} (x{{ $pesanan->jumlah }})</strong>
                        <span>Pesanan #{{ $pesanan->idpesanan }} &bull; Meja: {{ $pesanan->nomor_meja }}</span>
                    </div>
                    <div class="order-price">
                        Rp {{ number_format($pesanan->subtotal) }}
                    </div>
                </li>
            @empty
                <li class="empty-state">
                    <i class="fas fa-box-open" style="font-size: 2rem; margin-bottom: 10px;"></i>
                    <p>Tidak ada pesanan yang siap dibayar.</p>
                </li>
            @endforelse
        </ul>
    </div>

    {{-- Kolom Kanan: Form Pembayaran (Dirapikan) --}}
    <form action="{{ route('transaksi.store') }}" method="POST" id="payment-form">
        @csrf
        <div class="content-box payment-form-column">
            <h3><i class="fas fa-file-invoice-dollar"></i> Detail Pembayaran</h3>
            
            <div class="total-display">
                <p>Total Tagihan</p>
                <h2 id="total-tagihan">Rp 0</h2>
            </div>

            <div class="form-group" style="margin: 0;">
                <label for="total_bayar">Jumlah Bayar (Rp)</label>
                <input type="number" id="total_bayar" name="total_bayar" class="form-control" required min="0" placeholder="Masukkan nominal pembayaran">
            </div>

            <div class="form-group" style="margin: 0;">
                <label for="idpelanggan">Pelanggan (Opsional)</label>
                <select id="idpelanggan" name="idpelanggan" class="form-control">
                    <option value="">-- Tanpa Pelanggan --</option>
                    @isset($pelanggans)
                        @foreach ($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->idpelanggan }}">{{ $pelanggan->namapelanggan }}</option>
                        @endforeach
                    @endisset
                </select>
            </div>

            <hr style="border: none; border-top: 1px solid var(--border-color); margin: 0;">

            <div class="payment-details">
                <div class="detail-row">
                    <span class="label">Total Tagihan:</span>
                    <span class="value" id="summary-tagihan">Rp 0</span>
                </div>
                <div class="detail-row">
                    <span class="label">Uang Dibayar:</span>
                    <span class="value" id="summary-bayar">Rp 0</span>
                </div>
                <div class="detail-row" style="font-size: 1.2rem; font-weight: bold; margin-top: 5px;">
                    <span class="label">Kembalian:</span>
                    <span class="value" id="kembalian-display">Rp 0</span>
                </div>
            </div>
            
            <button type="submit" class="btn-action" style="width: 100%; padding: 14px;">
                <i class="fas fa-check-circle"></i> Proses Transaksi
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
{{-- Ini adalah kode JavaScript yang sudah lengkap dari sebelumnya --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const orderList = document.getElementById('order-list');
    const checkboxes = document.querySelectorAll('input[name="idpesanan[]"]');
    const totalTagihanElement = document.getElementById('total-tagihan');
    const inputBayarElement = document.getElementById('total_bayar');
    const summaryTagihan = document.getElementById('summary-tagihan');
    const summaryBayar = document.getElementById('summary-bayar');
    const kembalianDisplay = document.getElementById('kembalian-display');
    let currentTotal = 0;

    function formatRupiah(number) {
        return 'Rp ' + number.toLocaleString('id-ID');
    }

    function calculateAll() {
        currentTotal = 0;
        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                currentTotal += parseFloat(checkbox.dataset.subtotal);
            }
        });
        
        const jumlahBayar = parseFloat(inputBayarElement.value) || 0;
        const kembalian = jumlahBayar - currentTotal;
        
        totalTagihanElement.textContent = formatRupiah(currentTotal);
        summaryTagihan.textContent = formatRupiah(currentTotal);
        summaryBayar.textContent = formatRupiah(jumlahBayar);
        kembalianDisplay.textContent = formatRupiah(kembalian);

        kembalianDisplay.classList.remove('positive', 'negative');
        if (kembalian >= 0) {
            kembalianDisplay.classList.add('positive');
        } else {
            kembalianDisplay.classList.add('negative');
        }
    }
    
    orderList.addEventListener('click', function(e) {
        const targetLi = e.target.closest('.order-item');
        if (targetLi) {
            const checkbox = document.getElementById(targetLi.dataset.id);
            if (checkbox) {
                checkbox.checked = !checkbox.checked;
                const event = new Event('change');
                checkbox.dispatchEvent(event);
            }
        }
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const parentLi = this.closest('.order-item');
            if (this.checked) {
                parentLi.classList.add('selected');
            } else {
                parentLi.classList.remove('selected');
            }
            calculateAll();
        });
    });
    
    inputBayarElement.addEventListener('input', calculateAll);

    // Otomatis pilih pesanan dari URL jika ada
    const urlParams = new URLSearchParams(window.location.search);
    const preselectedIds = urlParams.getAll('idpesanan[]');
    if (preselectedIds.length > 0) {
        preselectedIds.forEach(id => {
            const checkbox = document.getElementById('checkbox-' + id);
            if (checkbox) {
                checkbox.checked = true;
                const event = new Event('change');
                checkbox.dispatchEvent(event);
            }
        });
    }

    calculateAll();
});
</script>
@endpush