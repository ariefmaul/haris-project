@extends('layout')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold mb-0" style="color: #1F3D2B;">Data Sekolah</h3>
    </div>

    <div class="card-custom p-4" style="background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- ACTION -->
        <div class="d-flex flex-wrap gap-2 mb-4">

            <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#modalTambah"
                style="background: #355E3B; border: none; border-radius: 8px;">
                <i class="bi bi-plus-lg"></i> Tambah Sekolah
            </button>

            <div class="input-group flex-grow-1" style="max-width: 400px;">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="searchSekolah" class="form-control border-start-0"
                    placeholder="Cari nama sekolah...">
            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Sekolah</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th class="text-center" width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tableSekolah">
                    @forelse($data_sekolah as $index => $s)
                        <tr class="sekolah-row">
                            <td>{{ $index + 1 }}</td>
                            <td class="nama-sekolah">{{ $s->nama_sekolah }}</td>
                            <td>{{ $s->alamat }}</td>
                            <td>{{ $s->telepon }}</td>
                            <td>{{ $s->email }}</td>

                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">

                                    <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal"
                                        data-bs-target="#editSekolah{{ $s->id_sekolah }}">
                                        Edit
                                    </button>

                                    <form action="/sekolah/delete/{{ $s->id_sekolah }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Hapus data sekolah ini?')">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                        <!-- MODAL EDIT -->
                        <div class="modal fade" id="editSekolah{{ $s->id_sekolah }}">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="/sekolah/update/{{ $s->id_sekolah }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="fw-bold">Edit Sekolah</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="mb-3">
                                                <label>Nama Sekolah</label>
                                                <input type="text" name="nama_sekolah" class="form-control"
                                                    value="{{ $s->nama_sekolah }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label>Alamat</label>
                                                <textarea name="alamat" class="form-control">{{ $s->alamat }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label>Telepon</label>
                                                <input type="text" name="telepon" class="form-control"
                                                    value="{{ $s->telepon }}">
                                            </div>

                                            <div class="mb-3">
                                                <label>Email</label>
                                                <input type="email" name="email" class="form-control"
                                                    value="{{ $s->email }}">
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-primary">Update</button>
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

    <!-- MODAL TAMBAH -->
    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <div class="modal-content">

                <form action="/sekolah/store" method="POST">
                    @csrf

                    <div class="modal-header">
                        <h5 class="fw-bold">Tambah Sekolah</h5>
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
                        <button class="btn btn-success">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script>
        // SEARCH
        document.getElementById('searchSekolah').addEventListener('keyup', function() {
            let val = this.value.toLowerCase();
            document.querySelectorAll('.sekolah-row').forEach(row => {
                let nama = row.querySelector('.nama-sekolah').innerText.toLowerCase();
                row.style.display = nama.includes(val) ? '' : 'none';
            });
        });
    </script>
@endsection
