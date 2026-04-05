@extends('layout')

@section('content')
    <div class="main">

        <h3 class="mb-4">Dashboard</h3>

        <div class="row g-4 mb-4">

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-title">Jumlah Sekolah</div>
                    <div class="stat-number">{{ $totalSekolah }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-title">Jumlah User</div>
                    <div class="stat-number">{{ $totalUser }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-title">Jumlah Kategori</div>
                    <div class="stat-number">{{ $totalKategori }}</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-title">Jumlah Barang</div>
                    <div class="stat-number">{{ $totalProduk }}</div>
                </div>
            </div>

        </div>

        <!-- Grafik -->
        <div class="row g-4">
            <div class="col-md-8">
                <div class="stat-card">
                    <h6>Grafik Penjualan 7 Hari</h6>
                    <canvas id="chartPenjualan"></canvas>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <h6>Transaksi Terbaru</h6>
                    <ul class="list-group list-group-flush">
                        @foreach ($transaksiTerbaru as $trx)
                            <li class="list-group-item">
                                {{ $trx->id }} - Rp {{ number_format($trx->total) }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('chartPenjualan');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Penjualan',
                    data: {!! json_encode($dataPenjualan) !!},
                    borderColor: '#1F3D2B',
                    backgroundColor: 'rgba(31,61,43,0.1)',
                    fill: true,
                    tension: 0.4
                }]
            }
        });
    </script>
@endsection
