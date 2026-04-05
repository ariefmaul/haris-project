@extends('layout')

@section('content')

<h3 class="mb-4">Dashboard</h3>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-title">Total Produk</div>
            <div class="stat-number">{{ $produk }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-title">Total User</div>
            <div class="stat-number">{{ $user_total ?? 0 }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-title">Total Kategori</div>
            <div class="stat-number">{{ $kategori ?? 0 }}</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-title">Total Supplier</div>
            <div class="stat-number">{{ $supplier ?? 0 }}</div>
        </div>
    </div>

</div>

<!-- 🔥 CHART + INFO -->
<div class="row g-3">

    <div class="col-md-8">
        <div class="stat-card">
            <h6>Grafik Aktivitas</h6>
            <canvas id="chart"></canvas>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <h6>Info Sistem</h6>
            <p class="text-muted">
                Dashboard ini digunakan untuk monitoring data sekolah, user, kategori, dan produk.
            </p>
        </div>
    </div>

</div>

<!-- 🔥 CHART SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Aktivitas Sistem',
                data: [12, 19, 8, 15, 22, 18, 25],
                borderColor: '#1F3D2B',
                backgroundColor: 'rgba(31,61,43,0.1)',
                fill: true,
                tension: 0.4
            }]
        }
    });
</script>

@endsection