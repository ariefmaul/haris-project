@extends('layout')

@section('content')

<h3 class="mb-4">Data User</h3>

<div class="card-custom">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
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
                <a href="/users/{{ $u->id_user }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <form action="/users/{{ $u->id_user }}" method="POST" style="display:inline">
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

<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="/users" method="POST">
                @csrf

                <!-- header -->
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- body -->
                <div class="modal-body">

                    {{-- error validation --}}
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
<select name="id_role" class="form-control" required>
    <option value="">-- Pilih Role --</option>

    @foreach($role as $r)
        @if(session('role') == 'superadmin')
            <!-- superadmin lihat semua -->
            <option value="{{ $r->id_role }}">{{ $r->nama_role }}</option>
        @else
            <!-- admin tidak boleh lihat superadmin -->
            @if($r->id_role != 1)
                <option value="{{ $r->id_role }}">{{ $r->nama_role }}</option>
            @endif
        @endif
    @endforeach
</select>
                    </div>

                </div>

                <!-- footer -->
                <div class="modal-footer">
                    <button class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection