@extends('layout')

@section('content')
<!-- MAIN -->
<div class="main">

<h3 class="mb-4">Master Sekolah</h3>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<div class="stat-card">

<div class="d-flex justify-content-between align-items-center mb-4">

<h5 class="mb-0">Daftar Sekolah</h5>

<div class="d-flex gap-2">

<input type="text" id="searchSekolah" class="form-control" placeholder="Cari sekolah...">

<button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#modalTambah">
+ Tambah Sekolah
</button>

</div>
</div>

<!-- TABLE -->
<div class="table-responsive">

<table class="table align-middle">

<thead class="table-light">
<tr>
<th>No</th>
<th>Nama Sekolah</th>
<th>Alamat</th>
<th>Telepon</th>
<th>Email</th>
<th>Aksi</th>
</tr>
</thead>

<tbody id="tableSekolah">

@forelse($data_sekolah as $index => $s)

<tr>
<td>{{ $index+1 }}</td>
<td>{{ $s->nama_sekolah }}</td>
<td>{{ $s->alamat }}</td>
<td>{{ $s->telepon }}</td>
<td>{{ $s->email }}</td>

<td>

<button class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#edit{{ $s->id }}">
Edit
</button>

<form action="/sekolah/delete/{{ $s->id }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data sekolah ini?')">
Hapus
</button>

</form>

</td>

</tr>

<!-- MODAL EDIT -->
<div class="modal fade" id="edit{{ $s->id }}">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<form action="/sekolah/update/{{ $s->id }}" method="POST">
@csrf
@method('PUT')

<div class="modal-header">
<h5 class="modal-title">Edit Sekolah</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div class="mb-3">
<label>Nama Sekolah</label>
<input type="text" name="nama_sekolah" class="form-control" value="{{ $s->nama_sekolah }}">
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control">{{ $s->alamat }}</textarea>
</div>

<div class="mb-3">
<label>Telepon</label>
<input type="text" name="telepon" class="form-control" value="{{ $s->telepon }}">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="{{ $s->email }}">
</div>

</div>

<div class="modal-footer">
<button type="submit" class="btn btn-custom">
Update
</button>
</div>

</form>

</div>
</div>
</div>

@empty

<tr>
<td colspan="6" class="text-center text-muted">
Belum ada data sekolah
</td>
</tr>

@endforelse

</tbody>    

</table>

</div>

</div>
</div>

<!-- MODAL TAMBAH SEKOLAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<form action="/sekolah/store" method="POST">
@csrf

<div class="modal-header">
<h5 class="modal-title">Tambah Sekolah</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div class="mb-3">
<label>Nama Sekolah</label>
<input type="text" name="nama_sekolah" class="form-control" required>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Telepon</label>
<input type="text" name="telepon" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

</div>

<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
Batal
</button>

<button type="submit" class="btn btn-custom">
Simpan
</button>
</div>

</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
@endsection