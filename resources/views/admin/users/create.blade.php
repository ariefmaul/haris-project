@extends('layout')

@section('content')

<h3 class="mb-4">Tambah User</h3>

<div class="card p-3">

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <input type="text" name="nama_lengkap" class="form-control mb-2" placeholder="Nama Lengkap">

        <input type="text" name="username" class="form-control mb-2" placeholder="Username">

        <input type="password" name="password" class="form-control mb-2" placeholder="Password">

        <select name="id_role" class="form-control mb-2">
            @foreach($role as $r)
                <option value="{{ $r->id_role }}">{{ $r->nama_role }}</option>
            @endforeach
        </select>

        <select name="id_sekolah" class="form-control mb-2">
            @foreach($sekolah as $s)
                <option value="{{ $s->id_sekolah }}">{{ $s->nama_sekolah }}</option>
            @endforeach
        </select>

        <button class="btn btn-primary">Simpan</button>

    </form>

</div>

@endsection