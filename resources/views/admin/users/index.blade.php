@extends('layout')

@section('content')

<h3 class="mb-4">Data User</h3>

<div class="card-custom">

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalUser">
        + Tambah User
    </button>

    <!-- tabel -->
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Sekolah</th>
                <th>Role</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $u->nama_lengkap }}</td>
            <td>{{ $u->username }}</td>
            <td>{{ $u->sekolah->nama_sekolah ?? '-' }}</td>
            <td>{{ $u->role->nama_role ?? '-' }}</td>
            <td>

                <button class="btn btn-warning btn-sm"
    data-bs-toggle="modal"
    data-bs-target="#modalEdit{{ $u->id_user }}">
    Edit
</button>
<div class="modal fade" id="modalEdit{{ $u->id_user }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('admin.users.update', $u->id_user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5>Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-2">
                        <label>Nama</label>
                        <input type="text" name="nama_lengkap" class="form-control"
                            value="{{ $u->nama_lengkap }}" required>
                    </div>

                    <div class="mb-2">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control"
                            value="{{ $u->username }}" required>
                    </div>

                    <div class="mb-2">
                        <label>Password (kosongkan kalau tidak diubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Role</label>
                        <select name="id_role" class="form-control">
                            @foreach($role as $r)
                                <option value="{{ $r->id_role }}"
                                    {{ $u->id_role == $r->id_role ? 'selected' : '' }}>
                                    {{ $r->nama_role }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>

            </form>

        </div>
    </div>
</div>

                <!-- DELETE -->
                <form action="{{ route('admin.users.destroy', $u->id_user) }}" 
                      method="POST" 
                      style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin mau hapus?')">
                        Hapus
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
        </tbody>
    </table>

</div>

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <!-- header -->
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- body -->
                <div class="modal-body">

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <script>
                            window.onload = function() {
                                var myModal = new bootstrap.Modal(document.getElementById('modalUser'));
                                myModal.show();
                            }
                        </script>
                    @endif

                    <!-- NAMA -->
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>

                    <!-- USERNAME -->
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <!-- SEKOLAH -->
                    <div class="mb-3">
                        <label>Sekolah</label>
                        <select name="id_sekolah" class="form-control" required>
                            
                            <!-- 🔥 otomatis ambil dari session -->
                            <option value="{{ session('id_sekolah') }}" selected>
                                {{ $sekolah[0]->nama_sekolah ?? 'Sekolah Anda' }}
                            </option>

                        </select>
                    </div>

                    <!-- ROLE -->
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="id_role" class="form-control" required>
                            <option value="">-- Pilih Role --</option>

                            @foreach($role as $r)
                                @if($r->id_role != 1) {{-- ❌ blok superadmin --}}
                                    <option value="{{ $r->id_role }}">
                                        {{ $r->nama_role }}
                                    </option>
                                @endif
                            @endforeach

                        </select>
                    </div>

                </div>

                <!-- footer -->
                <div class="modal-footer">
                    <button class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    // ambil modal
    var modalElement = document.getElementById('modalUser');
    var modal = new bootstrap.Modal(modalElement);

    // tombol tambah user (optional debug)
    document.querySelector('[data-bs-target="#modalUser"]')
        .addEventListener('click', function () {
            modal.show();
        });

    // 🔥 reset form saat modal ditutup
    modalElement.addEventListener('hidden.bs.modal', function () {
        modalElement.querySelector('form').reset();
    });

});
</script>
@endsection
