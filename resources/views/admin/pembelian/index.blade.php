@extends('layout')

@section('content')

<h3 class="mb-3">Pembelian</h3>

<div class="stat-card mb-3">
    <h5>Pembelian Barang</h5>
    <p class="text-muted mb-0">
        Admin: <b>{{ session('nama') }}</b><br>
        Pembelian barang ke supplier (stok masuk)
    </p>
</div>

{{-- tombol tambah --}}
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
    + Tambah Pembelian
</button>

{{-- tabel --}}
<div class="stat-card">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Supplier</th>
                <th>Tanggal</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pembelian as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->supplier->nama_supplier }}</td>
                <td>{{ $p->tanggal }}</td>
                <td>Rp {{ number_format($p->total,0,',','.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL --}}
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('pembelian.store') }}">
            @csrf

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pembelian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    {{-- supplier --}}
                    <div class="mb-3">
                        <label>Supplier</label>
                        <select name="supplier_id" class="form-control" required>
                            <option value="">-- pilih supplier --</option>
                            @foreach($supplier as $s)
                                <option value="{{ $s->id }}">
                                    {{ $s->nama_supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- tanggal --}}
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    {{-- total --}}
                    <div class="mb-3">
                        <label>Total Pembelian</label>
                        <input type="number" name="total" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">Simpan</button>
                </div>

            </div>
        </form>
    </div>
</div>

@endsection