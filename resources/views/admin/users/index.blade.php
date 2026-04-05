@extends('layout')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold mb-0" style="color: #1F3D2B;">Data User (Admin Sekolah)</h3>
    </div>

    <div class="stat-card p-4" style="background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">

        {{-- ALERT --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex flex-wrap gap-2 mb-4">
            <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#modalTambahUser"
                style="background: #355E3B; border: none; border-radius: 8px;">
                <i class="bi bi-plus-lg"></i> Tambah User
            </button>

            <div class="input-group flex-grow-1" style="max-width: 400px;">
                <span class="input-group-text bg-white border-end-0" style="border-radius: 10px 0 0 10px;">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="searchInput" class="form-control border-start-0"
                    placeholder="Cari nama atau username..." style="border-radius: 0 10px 10px 0;">
            </div>

            <select id="filterRole" class="form-select" style="border-radius: 10px; max-width: 180px;">
                <option value="">Semua Role</option>

                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>

            </select>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="text-center" width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    @forelse($users as $u)
                        <tr class="user-row">
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-bold text-dark">{{ $u->nama_lengkap }}</td>
                            <td>{{ $u->username }}</td>
                            <td class="role-text">
                                <span class="badge {{ $u->role->nama_role == 'admin' ? 'bg-success' : 'bg-warning' }}">
                                    {{ $u->role->nama_role }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal"
                                        data-bs-target="#modalEdit{{ $u->id_user }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.users.destroy', $u->id_user) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Tidak ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL TAMBAH (Pindahkan ke luar table) --}}
    <div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 15px;">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0">
                        <h5 class="fw-bold">Tambah User Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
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
                                @foreach ($role as $r)
                                    @if ($r->nama_role != 'superadmin')
                                        <option value="{{ $r->id_role }}">{{ $r->nama_role }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="id_sekolah" value="{{ session('id_sekolah') }}">
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT (Looping ulang di luar table) --}}
    @foreach ($users as $u)
        <div class="modal fade" id="modalEdit{{ $u->id_user }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius: 15px;">
                    <form action="{{ route('admin.users.update', $u->id_user) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-header border-0">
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
                                <input type="text" name="username" class="form-control" value="{{ $u->username }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>Password (Isi jika ganti)</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Role</label>
                                <select name="id_role" class="form-select" required>
                                    @foreach ($role as $r)
                                        @if ($r->nama_role != 'superadmin')
                                            <option value="{{ $r->id_role }}"
                                                {{ $u->id_role == $r->id_role ? 'selected' : '' }}>{{ $r->nama_role }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script>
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
