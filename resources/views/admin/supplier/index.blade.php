@extends('layout')

@section('content')

<h3 class="mb-4">Data Supplier</h3>

<div class="stat-card">

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{-- Tombol Tambah --}}
    @if(session('role') == 'admin')
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah" style="background: #1F3D2B; border:none;">
        + Tambah Supplier
    </button>
    @endif

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th width="50">No</th>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th width="120">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($supplier as $s)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->nama_supplier }}</td>
                <td>{{ $s->alamat ?? '-' }}</td>
                <td>{{ $s->no_hp ?? '-' }}</td>
                <td>
                    @if(session('role') == 'admin')
                        <form action="{{ route('admin.supplier.destroy', $s->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm w-100" onclick="return confirm('Yakin hapus supplier?')">
                                Hapus
                            </button>
                        </form>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-muted">Belum ada data supplier</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.supplier.store') }}" method="POST"> 
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama_supplier" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" style="background: #1F3D2B; border:none;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection