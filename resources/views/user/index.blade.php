@extends('layout')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold mb-0" style="color: #1F3D2B;">Data User (Superadmin)</h3>
    </div>

    <div class="card-custom p-4" style="background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex flex-wrap gap-2 mb-4">
            <button class="btn btn-success px-4" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="bi bi-plus-lg"></i> Tambah User
            </button>

            <div class="input-group flex-grow-1" style="max-width: 400px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0"
                    placeholder="Cari nama atau username...">
            </div>

            <select id="filterRole" class="form-select" style="max-width: 200px;">
                <option value="">Semua Role</option>
                @foreach ($role as $r)
                    <option value="{{ $r->nama_role }}">{{ $r->nama_role }}</option>
                @endforeach
            </select>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Sekolah</th>
                        <th>Role</th>
                        <th class="text-center" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    @foreach ($users as $u)
                        <tr class="user-row">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $u->nama_lengkap }}</td>
                            <td>{{ $u->username }}</td>
                            <td>{{ $u->sekolah->nama_sekolah ?? '-' }}</td>
                            <td class="role-text">
                                <span
                                    class="badge {{ $u->role->nama_role == 'superadmin' ? 'bg-primary' : ($u->role->nama_role == 'admin' ? 'bg-success' : 'bg-warning') }}">
                                    {{ $u->role->nama_role }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    {{-- PENTING: Gunakan Button, bukan A href untuk Modal --}}
                                    <button type="button" class="btn btn-warning btn-sm text-white" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $u->id_user }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.users.destroy', $u->id_user) }}" method="POST"
                                        style="display:inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEdit{{ $u->id_user }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.users.update', $u->id_user) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="fw-bold">Edit User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Nama</label>
                                                <input type="text" name="nama_lengkap" class="form-control"
                                                    value="{{ $u->nama_lengkap }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Username</label>
                                                <input type="text" name="username" class="form-control"
                                                    value="{{ $u->username }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Password (Kosongkan jika tidak ganti)</label>
                                                <input type="password" name="password" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Role</label>
                                                <select name="id_role" class="form-select">
                                                    @foreach ($role as $r)
                                                        <option value="{{ $r->id_role }}"
                                                            {{ $u->id_role == $r->id_role ? 'selected' : '' }}>
                                                            {{ $r->nama_role }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label>Sekolah</label>
                                                <select name="id_sekolah" class="form-select">
                                                    @foreach ($sekolah as $s)
                                                        <option value="{{ $s->id_sekolah }}"
                                                            {{ $u->id_sekolah == $s->id_sekolah ? 'selected' : '' }}>
                                                            {{ $s->nama_sekolah }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="fw-bold">Tambah User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Role</label>
                            <select name="id_role" class="form-select" required>
                                <option value="">-- Pilih Role --</option>
                                @foreach ($role as $r)
                                    <option value="{{ $r->id_role }}">{{ $r->nama_role }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Sekolah</label>
                            <select name="id_sekolah" class="form-select" required>
                                <option value="">-- Pilih Sekolah --</option>
                                @foreach ($sekolah as $s)
                                    <option value="{{ $s->id_sekolah }}">{{ $s->nama_sekolah }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Filter & Search Logic
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            document.querySelectorAll('.user-row').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
            });
        });

        document.getElementById('filterRole').addEventListener('change', function() {
            let role = this.value.toLowerCase();
            document.querySelectorAll('.user-row').forEach(row => {
                let text = row.querySelector('.role-text').innerText.toLowerCase();
                row.style.display = (role === "" || text.includes(role)) ? '' : 'none';
            });
        });
    </script>
@endsection
