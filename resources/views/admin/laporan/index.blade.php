@extends('layout')

@section('content')

<h3 class="mb-4">Laporan Transaksi</h3>

{{-- 🔥 CARD STATISTIK --}}
<div class="row mb-4">

    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-title">Total Penjualan</div>
            <div class="stat-number">
                Rp {{ number_format($totalUang, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-title">Jumlah Transaksi</div>
            <div class="stat-number">
                {{ $totalTransaksi }} Transaksi
            </div>
        </div>
    </div>

</div>

{{-- 🔍 FILTER --}}
<form method="GET" action="{{ route('laporan.filter') }}" class="mb-3">

    <div class="row g-2">

        <div class="col-md-3">
            <input type="date" name="tanggal_awal" class="form-control">
        </div>

        <div class="col-md-3">
            <input type="date" name="tanggal_akhir" class="form-control">
        </div>

        <div class="col-md-3">
            <select name="bulan" class="form-control">
                <option value="">-- Pilih Bulan --</option>
                @for($i=1; $i<=12; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary w-100">Filter</button>
        </div>

    </div>

</form>

{{-- 📋 TABEL --}}
<div class="stat-card">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-light">
            <tr>
                <th>Nama Pelanggan</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksi as $t)
            <tr>
                <td>{{ $t->pelanggan->nama_pelanggan ?? '-' }}</td>
                <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                <td>{{ $t->tanggal }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection