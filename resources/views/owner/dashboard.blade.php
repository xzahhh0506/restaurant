@extends('layouts.admin')

@section('title', 'Owner Dashboard')
@section('header-title', 'Ringkasan Bisnis')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
        margin-bottom: 25px;
    }
    .stat-card {
        background-color: var(--bg-sidebar);
        padding: 25px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 20px;
        border-left: 5px solid var(--accent-primary);
    }
    .stat-card .icon {
        font-size: 2.5rem;
        color: var(--accent-primary);
    }
    .stat-card .info h3 {
        margin: 0 0 5px 0;
        font-size: 1.6rem; /* Ukuran font disesuaikan agar tidak terlalu besar */
        font-family: 'Montserrat', sans-serif;
    }
    .stat-card .info p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 1rem;
    }
    .chart-container {
        margin-bottom: 30px;
        background-color: var(--bg-sidebar);
        padding: 25px;
        border-radius: 8px;
    }
    .chart-container h3 {
        margin-top: 0;
        font-family: 'Montserrat', sans-serif;
    }
</style>

<div class="stats-grid">
    <div class="stat-card">
        <div class="icon"><i class="fas fa-wallet"></i></div>
        <div class="info">
            {{-- Menggunakan variabel 'pendapatanBulanIni' --}}
            <h3>Rp {{ number_format($pendapatanBulanIni ?? 0) }}</h3>
            <p>Pendapatan Bulan Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon"><i class="fas fa-cash-register"></i></div>
        <div class="info">
            {{-- Menggunakan variabel 'transaksiBulanIni' --}}
            <h3>{{ $transaksiBulanIni ?? 0 }}</h3>
            <p>Transaksi Bulan Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon"><i class="fas fa-star"></i></div>
        <div class="info">
            <h3>{{ $menuTerlaris ?? 'N/A' }}</h3>
            <p>Menu Terlaris</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon"><i class="fas fa-users"></i></div>
        <div class="info">
            <h3>{{ $totalPelanggan ?? 0 }}</h3>
            <p>Total Pelanggan</p>
        </div>
    </div>
</div>

<div class="chart-container">
    <h3>Grafik Pendapatan Bulanan</h3>
    <canvas id="monthlyRevenueChart"></canvas>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('monthlyRevenueChart').getContext('2d');
    
    // Mengambil data JSON dari variabel PHP yang dikirim controller
    const monthlyRevenueData = {!! $chartData ?? '[]' !!};

    const monthlyRevenueChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: monthlyRevenueData, // Menggunakan data asli
                backgroundColor: 'rgba(230, 126, 34, 0.6)',
                borderColor: 'rgba(230, 126, 34, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { 
                    beginAtZero: true, 
                    ticks: { 
                        color: 'white',
                        // Format angka menjadi 'Rp 1.000.000'
                        callback: function(value, index, values) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }, 
                    grid: { color: 'rgba(255,255,255,0.1)' } 
                },
                x: { ticks: { color: 'white' }, grid: { color: 'rgba(255,255,255,0.1)' } }
            },
            plugins: { 
                legend: { labels: { color: 'white' } },
                // Format tooltip agar menampilkan format Rupiah
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush