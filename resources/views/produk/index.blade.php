@extends('layout')

@section('content')

<h3 class="mb-4">Master Barang</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="stat-card">

    {{-- FILTER SEKOLAH (SUPERADMIN) --}}
    @if(session('role') == 'superadmin')
    <form method="GET" action="/produk" class="mb-3">
        <select name="sekolah_id" onchange="this.form.submit()" class="form-control">
            <option value="">-- Semua Sekolah --</option>

            @foreach($sekolah as $s)
                <option value="{{ $s->id_sekolah }}"
                    {{ request('sekolah_id') == $s->id_sekolah ? 'selected' : '' }}>
                    {{ $s->nama_sekolah }}
                </option>
            @endforeach

        </select>
    </form>
    @endif

    {{-- TABLE --}}
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Barcode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse($produk as $index => $item)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $item->barcode }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                    <td>Rp {{ number_format($item->harga_jual,0,',','.') }}</td>

                    <td>
                        @if($item->stok < 5)
                            <span class="badge bg-danger">{{ $item->stok }}</span>
                        @else
                            <span class="badge bg-success">{{ $item->stok }}</span>
                        @endif
                    </td>

                    <td>
                        <form action="/produk/delete/{{ $item->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin hapus barang ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        Belum ada data barang
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection