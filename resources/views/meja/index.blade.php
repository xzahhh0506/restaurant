@extends('layouts.admin')

@section('title', 'Status Meja')
@section('header-title', 'Peta Status Meja Interaktif')

@section('content')
<style>
    /* Kartu Ringkasan Statistik */
    .summary-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px; }
    .summary-card { background-color: var(--bg-sidebar); padding: 25px; border-radius: 8px; display: flex; align-items: center; gap: 20px; }
    .summary-card .icon { font-size: 2.5rem; }
    .summary-card .info h3 { margin: 0 0 5px 0; font-size: 2.5rem; font-family: 'Montserrat', sans-serif; }
    .summary-card .info p { margin: 0; color: var(--text-secondary); }
    .summary-card.available .icon, .summary-card.available h3 { color: #2ecc71; }
    .summary-card.occupied .icon, .summary-card.occupied h3 { color: #e74c3c; }

    /* Judul Area/Seksi */
    .area-section { margin-bottom: 40px; }
    .area-header { display: flex; justify-content: space-between; align-items: baseline; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 25px; }
    .area-header h3 { font-family: 'Montserrat', sans-serif; font-size: 1.8rem; display: flex; align-items: center; gap: 15px; color: var(--text-primary); margin: 0; }
    .area-header h3 i { color: var(--accent-primary); font-size: 1.5rem; }
    .area-summary { font-size: 0.9rem; color: var(--text-secondary); font-weight: 500; }
    
    /* Grid untuk Kartu Meja */
    .meja-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 25px; }
    
    /* Animasi 'Berdenyut' untuk Meja Terisi */
    @keyframes pulse-occupied { 0% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.5); } 100% { box-shadow: 0 0 0 15px rgba(231, 76, 60, 0); } }

    /* Desain Kartu Meja yang Mewah */
    .meja-card { background: var(--bg-sidebar); border-radius: 12px; padding: 20px; text-align: center; border: 1px solid var(--border-color); transition: all 0.3s ease; position: relative; overflow: hidden; }
    .meja-card:hover { transform: scale(1.05); box-shadow: 0 15px 35px rgba(0,0,0,0.5); z-index: 10; }
    .meja-card h4 { margin: 5px 0; font-family: 'Montserrat', sans-serif; font-size: 2.5rem; font-weight: 700; color: var(--text-primary); }
    .meja-card p { margin: 0; font-size: 0.8rem; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }
    .meja-details { margin-top: 10px; font-size: 0.8rem; color: var(--text-secondary); min-height: 30px; line-height: 1.4; }
    .meja-details strong { color: var(--text-primary); }

    /* Style Status TERSEDIA */
    .status-tersedia { cursor: default; }
    .status-tersedia h4, .status-tersedia p { color: #2ecc71; }
    .status-tersedia .meja-details { display: none; }
    
    /* Style Status TIDAK TERSEDIA */
    .status-tidak-tersedia { cursor: pointer; background: linear-gradient(145deg, var(--bg-sidebar), #3e2723); border-color: var(--accent-secondary); animation: pulse-occupied 2s infinite; }
    .status-tidak-tersedia p { color: #e74c3c; }

    @keyframes slideUp {
    from { opacity: 0; transform: translateY(50px); }
    to { opacity: 1; transform: translateY(0); }
}

/* === STYLE MEWAH UNTUK MODAL (POP-UP) === */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    z-index: 998;
    display: none;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(5px); /* Efek blur di latar belakang */
    animation: fadeInModal 0.3s ease;
}

@keyframes fadeInModal {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-box {
    background: var(--bg-content);
    padding: 0; /* Padding akan diatur per bagian */
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    position: relative;
    border-top: 5px solid var(--accent-primary);
    overflow: hidden; /* Penting untuk menjaga border-radius */
}

.modal-close {
    position: absolute;
    top: 15px;
    right: 20px;
    background: none;
    border: none;
    font-size: 1.8rem;
    color: var(--text-secondary);
    cursor: pointer;
    transition: color 0.3s ease, transform 0.3s ease;
}
.modal-close:hover {
    color: var(--text-primary);
    transform: rotate(90deg);
}

.modal-header {
    padding: 25px 30px;
}
.modal-header h3 {
    margin: 0 0 5px 0;
    font-family: 'Montserrat';
    font-size: 1.8rem;
}
.modal-header p {
    color: var(--text-secondary);
    margin: 0;
    font-size: 1rem;
}

.modal-body {
    padding: 0 30px 25px 30px;
}
.modal-body h4 {
    font-size: 1rem;
    font-weight: 500;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0 0 10px 0;
}
.modal-body ul {
    list-style: none;
    padding: 0;
    margin: 0;
    max-height: 250px;
    overflow-y: auto;
}
.modal-body li {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid var(--border-color);
    font-size: 1rem;
}
.modal-body li:last-child {
    border-bottom: none;
}

.modal-footer {
    background-color: var(--bg-sidebar);
    padding: 20px 30px;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    font-family: 'Montserrat';
}
.modal-footer .label {
    font-size: 1.2rem;
    font-weight: 500;
    color: var(--text-secondary);
}
.modal-footer .value {
    font-size: 1.8rem;
    font-weight: bold;
    color: var(--accent-primary);
}
</style>

@php
    $jumlahTerisi = $mejaTerisiDetails->count();
    $jumlahTersedia = $totalMeja - $jumlahTerisi;
@endphp

{{-- KARTU RINGKASAN STATISTIK --}}
<div class="summary-grid">
    <div class="summary-card available">
        <div class="icon"><i class="fas fa-check-circle"></i></div>
        <div class="info">
            <h3>{{ $jumlahTersedia }}</h3>
            <p>Meja Tersedia</p>
        </div>
    </div>
    <div class="summary-card occupied">
        <div class="icon"><i class="fas fa-utensils"></i></div>
        <div class="info">
            <h3>{{ $jumlahTerisi }}</h3>
            <p>Meja Terisi</p>
        </div>
    </div>
</div>

<div class="content-box">
    @php
        function renderArea($title, $icon, $start, $end, $mejaTerisiDetails, $prefix = '') {
            $mejaDiArea = range($start, $end);
            $jumlahTerisiDiArea = 0;
            foreach ($mejaDiArea as $i) {
                if ($mejaTerisiDetails->has('Meja ' . $i)) $jumlahTerisiDiArea++;
            }
            
            echo '<div class="area-section">
                    <div class="area-header">
                        <h3><i class="fas ' . $icon . '"></i> ' . $title . '</h3>
                        <span class="area-summary">' . $jumlahTerisiDiArea . ' / ' . count($mejaDiArea) . ' Terisi</span>
                    </div>
                    <div class="meja-grid">';
            
            foreach ($mejaDiArea as $i) {
                $namaMeja = 'Meja ' . $i;
                $dataMeja = $mejaTerisiDetails->get($namaMeja);

                if ($dataMeja) { // Jika Meja Terisi
                    $totalTagihan = $dataMeja->sum('subtotal');
                    $waiterName = $dataMeja->first()->user->name ?? 'N/A';
                    
                    echo '<div class="meja-card status-tidak-tersedia" onclick="showDetails(\'' . $namaMeja . '\')">
                            <h4>' . $prefix . $i . '</h4>
                            <p>Tidak Tersedia</p>
                            <div class="meja-details">
                                <span>Oleh: ' . $waiterName . '</span><br>
                                <strong>Rp ' . number_format($totalTagihan) . '</strong>
                            </div>
                          </div>';
                } else { // Jika Meja Kosong
                    echo '<div class="meja-card status-tersedia">
                            <h4>' . $prefix . $i . '</h4>
                            <p>Tersedia</p>
                            <div class="meja-details"></div>
                          </div>';
                }
            }
            echo '</div></div>';
        }
    @endphp

    {{-- Render Semua Area Sesuai Permintaan --}}
    @php renderArea('Lantai 1', 'fa-layer-group', 1, 25, $mejaTerisiDetails); @endphp
    @php renderArea('Lantai 2', 'fa-layer-group', 26, 50, $mejaTerisiDetails); @endphp
    @php renderArea('Rooftop', 'fa-cloud', 51, 70, $mejaTerisiDetails, 'R'); @endphp
    @php renderArea('VVIP', 'fa-star', 71, 80, $mejaTerisiDetails, 'V'); @endphp
    @php renderArea('Outdoor', 'fa-leaf', 81, 100, $mejaTerisiDetails, 'O'); @endphp
</div>

{{-- STRUKTUR MODAL (POP-UP) YANG TERSEMBUNYI --}}
<div class="modal-overlay" id="meja-details-modal" onclick="closeModal()">
    <div class="modal-box" onclick="event.stopPropagation()">
        <button class="modal-close" onclick="closeModal()">&times;</button>
        
        <div class="modal-header">
            <h3 id="modal-title">Detail Meja</h3>
            <p>Dilayani oleh: <strong id="modal-waiter" style="color: var(--text-primary);"></strong></p>
        </div>
        
        <div class="modal-body">
            <h4>Item Pesanan:</h4>
            <ul id="modal-items">
                {{-- Item akan diisi oleh JavaScript --}}
            </ul>
        </div>

        <div class="modal-footer">
            <span class="label">Total Tagihan Sementara:</span>
            <span class="value" id="modal-total"></span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const allTableData = {!! json_encode($mejaTerisiDetails) !!};
    const modal = document.getElementById('meja-details-modal');

    function showDetails(namaMeja) {
        const data = allTableData[namaMeja];
        if (!data) return;

        let itemsHtml = '';
        let total = 0;
        
        data.forEach(item => {
            itemsHtml += `<li><span>${item.menu.namamenu} (x${item.jumlah})</span> <strong>Rp ${item.subtotal.toLocaleString('id-ID')}</strong></li>`;
            total += item.subtotal;
        });

        document.getElementById('modal-title').innerText = `Detail ${namaMeja}`;
        document.getElementById('modal-waiter').innerText = data[0].user ? data[0].user.name : 'N/A';
        document.getElementById('modal-items').innerHTML = itemsHtml;
        document.getElementById('modal-total').innerText = 'Rp ' + total.toLocaleString('id-ID');
        
        modal.style.display = 'flex';
    }

    function closeModal() {
        modal.style.display = 'none';
    }
</script>
@endpush