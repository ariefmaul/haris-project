@extends('layout')

@section('content')
<div class="container">
    <h3>Tambah User</h3>

    {{-- ERROR VALIDATION --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/users" method="POST">
        @csrf

        <div class="mb-2">  
            <label>Nama</label>
            <input type="text" name="nama_lengkap" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Sekolah</label>
            <select name="id_sekolah" class="form-control" required>
                <option value="">-- Pilih Sekolah --</option>
                @foreach($sekolah as $s)
                <option value="{{ $s->id_sekolah }}">{{ $s->nama_sekolah }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-2">
            <label>Role</label>
            <select name="id_role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                @foreach($role as $r)
                <option value="{{ $r->id_role }}">{{ $r->nama_role }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="/users" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection