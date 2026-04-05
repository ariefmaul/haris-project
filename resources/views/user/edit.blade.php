@extends('layout')

@section('content')
<div class="container">
    <h3>Edit User</h3>

    <form action="/users/{{ $user->id_user }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama_lengkap" class="form-control"
                   value="{{ $user->nama_lengkap }}">
        </div>

        <div class="mb-2">
            <label>Username</label>
            <input type="text" name="username" class="form-control"
                   value="{{ $user->username }}">
        </div>

        <div class="mb-2">
            <label>Password (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-2">
            <label>Sekolah</label>
            <select name="id_sekolah" class="form-control">
                @foreach($sekolah as $s)
                <option value="{{ $s->id_sekolah }}"
                    {{ $user->id_sekolah == $s->id_sekolah ? 'selected' : '' }}>
                    {{ $s->nama_sekolah }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-2">
            <label>Role</label>
            <select name="id_role" class="form-control">
                @foreach($role as $r)
                <option value="{{ $r->id_role }}"
                    {{ $user->id_role == $r->id_role ? 'selected' : '' }}>
                    {{ $r->nama_role }}
                </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="/users" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection