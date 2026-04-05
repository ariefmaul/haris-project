@extends('layout')

@section('content')

<h3 class="mb-4">Edit User</h3>

<div class="card p-3">

    <form action="{{ route('admin.users.update', $user->id_user) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="nama_lengkap" value="{{ $user->nama_lengkap }}" class="form-control mb-2">

        <input type="text" name="username" value="{{ $user->username }}" class="form-control mb-2">

        <input type="password" name="password" class="form-control mb-2" placeholder="Kosongkan jika tidak diubah">

        <select name="id_role" class="form-control mb-2">
            @foreach($role as $r)
                <option value="{{ $r->id_role }}" {{ $user->id_role == $r->id_role ? 'selected' : '' }}>
                    {{ $r->nama_role }}
                </option>
            @endforeach
        </select>

        <select name="id_sekolah" class="form-control mb-2">
            @foreach($sekolah as $s)
                <option value="{{ $s->id_sekolah }}" {{ $user->id_sekolah == $s->id_sekolah ? 'selected' : '' }}>
                    {{ $s->nama_sekolah }}
                </option>
            @endforeach
        </select>

        <button class="btn btn-success">Update</button>

    </form>

</div>

@endsection