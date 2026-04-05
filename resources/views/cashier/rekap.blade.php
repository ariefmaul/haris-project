@extends('layout')

@section('content')
    <style>
        .stat-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stat-summary .row > div {
            border-right: 1px solid rgba(255,255,255,0.2);
        }
        .stat-summary .row > div:last-child {
            border-right: none;
        }
        .stat-summary h4 {
            font-size: 2rem;
            margin-bottom: 5px;
        }
        .stat-summary p {
            margin: 0;
            opacity: 0.9;
        }
    </style>

    <h3 class="mb-4">Rekap Penjualan</h3>

    <!-- Statistik Hari Ini -->
    <div class="stat-summary">
        <div class="row text-center">
            <div class="col-md-3">
                <h4>{{ $statsHariIni->total_transaksi ?? 0 }}</h4>
                <p>Transaksi Hari Ini</p>
            </div>
            <div class="col-md-3">
                <h4>Rp {{ number_format($statsHariIni->total_pendapatan ?? 0, 0, ',', '.') }}</h4>
                <p>Pendapatan Hari Ini</p>
            </div>
            <div class="col-md-3">
                <h4>Rp {{ number_format($statsHariIni->total_pembayaran ?? 0, 0, ',', '.') }}</h4>
                <p>Pembayaran Hari Ini</p>
            </div>
            <div class="col-md-3">
                <h4>Rp {{ number_format($statsHariIni->total_kembalian ?? 0, 0, ',', '.') }}</h4>
                <p>Kembalian Hari Ini</p>
            </div>
        </div>
    </div>

    <!-- Statistik Metode Pembayaran -->
    @if($statsMetode->count() > 0)
    <div class="stat-card">
        <h5 class="mb-3">Metode Pembayaran Hari Ini</h5>
        <div class="row">
            @foreach($statsMetode as $metode)
                <div class="col-md-4">
                    <div class="text-center p-3 border rounded">
                        <h6 class="text-primary mb-2">{{ strtoupper($metode->metode_pembayaran) }}</h6>
                        <div class="row">
                            <div class="col-6">
                                <strong>{{ $metode->jumlah }}</strong><br>
                                <small class="text-muted">Transaksi</small>
                            </div>
                            <div class="col-6">
                                <strong class="text-success">Rp {{ number_format($metode->total, 0, ',', '.') }}</strong><br>
                                <small class="text-muted">Total</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Form Pencarian -->
    <div class="stat-card mb-4">
        <h5 class="mb-3">Filter & Pencarian</h5>
        <form method="GET" action="{{ route('cashier.rekap') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Tanggal Dari</label>
                <input type="date" name="tanggal_dari" class="form-control"
                       value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Sampai</label>
                <input type="date" name="tanggal_sampai" class="form-control"
                       value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="form-control">
                    <option value="">Semua Metode</option>
                    <option value="cash" {{ request('metode_pembayaran') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="qris" {{ request('metode_pembayaran') == 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="debit" {{ request('metode_pembayaran') == 'debit' ? 'selected' : '' }}>Debit</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="pelanggan" class="form-control"
                       value="{{ request('pelanggan') }}" placeholder="Cari pelanggan...">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-search"></i> Cari
                </button>
                <a href="{{ route('cashier.rekap') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times"></i> Reset
                </a>
                <a href="{{ route('cashier.download-laporan', request()->query()) }}" class="btn btn-success" target="_blank">
                    <i class="fas fa-download"></i> Download PDF
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Transaksi -->
    <div class="stat-card mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Daftar Transaksi</h5>
            <span class="text-muted">Menampilkan {{ $transaksi->count() }} dari {{ $transaksi->total() }} transaksi</span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembalian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $t)
                        <tr>
                            <td>{{ $t->id }}</td>
                            <td>{{ $t->tanggal->format('d/m/Y H:i') }}</td>
                            <td>{{ $t->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                            <td>
                                <span class="badge bg-{{ $t->metode_pembayaran == 'cash' ? 'success' : ($t->metode_pembayaran == 'qris' ? 'primary' : 'info') }}">
                                    {{ strtoupper($t->metode_pembayaran) }}
                                </span>
                            </td>
                            <td class="text-end">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($t->bayar, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($t->kembalian, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('cashier.invoice', $t->id) }}" class="btn btn-sm btn-primary" target="_blank">
                                    <i class="fas fa-eye"></i> Invoice
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada transaksi ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($transaksi->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $transaksi->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
@endsection
