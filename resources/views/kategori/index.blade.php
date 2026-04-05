@extends('layout')

@section('content')
<!-- Main -->
<div class="main">

    <h3 class="mb-4">Data Kategori</h3>

    <div class="stat-card">

        

        <!-- Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kategori</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
<tbody>
@php
    $grouped = $kategori->groupBy('kelompok');
@endphp

@if($kategori->count() > 0)

    @foreach($grouped as $kelompok => $items)

        <tr class="table-secondary">
            <td colspan="3"><strong>{{ $kelompok }}</strong></td>
        </tr>

        @foreach($items as $k)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $k->nama_kategori }}</td>
            <td>-</td>
        </tr>
        @endforeach

    @endforeach

@else
    <tr>
        <td colspan="3" class="text-center text-muted">
            Belum ada data kategori
        </td>
    </tr>
@endif
</tbody>
            </table>
        </div>

    </div>

</div>
@endsection