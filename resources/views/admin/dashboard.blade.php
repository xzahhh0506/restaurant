@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('header-title', 'Dashboard Ringkasan')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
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
        font-size: 2rem;
        font-family: 'Montserrat', sans-serif;
    }
    .stat-card .info p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 1rem;
    }
    .chart-container {
        margin-bottom: 30px;
    }
</style>

<div class="stats-grid">
    <div class="stat-card">
        <div class="icon"><i class="fas fa-book-open"></i></div>
        <div class="info">
            <h3>{{ $jumlahMenu ?? '0' }}</h3>
            <p>Total Menu</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon"><i class="fas fa-chair"></i></div>
        <div class="info">
            <h3>{{ $jumlahMeja ?? '0' }}</h3>
            <p>Total Meja</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
        <div class="info">
            <h3>{{ $pesananHariIni ?? '0' }}</h3>
            <p>Pesanan Hari Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon"><i class="fas fa-cash-register"></i></div>
        <div class="info">
            <h3>Rp {{ number_format($pendapatanHariIni ?? 0) }}</h3>
            <p>Pendapatan Hari Ini</p>
        </div>
    </div>
</div>

<div class="chart-container">
    <h3>Grafik Pendapatan Mingguan</h3>
    <canvas id="weeklyRevenueChart"></canvas>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('weeklyRevenueChart').getContext('2d');

    // ==========================================================
    // == PERBAIKAN DI SINI: Gunakan data asli dari controller ==
    // ==========================================================
    const weeklyLabels = {!! $chartLabels !!}; // <-- Ambil label dari PHP
    const weeklyRevenueData = {!! $chartData !!}; // <-- Ambil data dari PHP

    const weeklyRevenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: weeklyLabels, // <-- Gunakan label asli
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: weeklyRevenueData, // <-- Gunakan data asli
                backgroundColor: 'rgba(230, 126, 34, 0.2)',
                borderColor: 'rgba(230, 126, 34, 1)',
                borderWidth: 2,
                tension: 0.4
            }]
        },
        options: {
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: { 
                        color: 'white',
                        // Format angka menjadi 'Rp 100.000'
                        callback: function(value, index, values) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                },
                x: { 
                    ticks: { color: 'white' },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                }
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