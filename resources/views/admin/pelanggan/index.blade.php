@extends('layout')

@section('content')

<h3 class="mb-4">Data Pelanggan</h3>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
    + Tambah Pelanggan
</button>

<input type="text" id="searchPelanggan" class="form-control mb-3" placeholder="Cari pelanggan...">

<div class="stat-card">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Kelas</th>
                <th>No HP</th>                
                <th>Rekap Beli Bulan Ini</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody id="tablePelanggan">
            @foreach($pelanggan as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->nama_pelanggan }}</td>

                <td>
                    @if($p->kategori == 'guru')
                        👨‍🏫 Guru
                    @else
                        🎓 Siswa
                    @endif
                </td>

                <td>{{ $p->kelas ?? '-' }}</td>
                <td>{{ $p->no_hp }}</td>

                <td>
                    Rp {{ number_format(
                        $p->transaksi()
                            ->whereMonth('tanggal', now()->month)
                            ->sum('total'),
                        0, ',', '.'
                    ) }}
                </td>

                <td>
                    <button class="btn btn-warning btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEdit{{ $p->id }}">
                        Edit
                    </button>

                    <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@foreach($pelanggan as $p)
<div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('pelanggan.update', $p->id) }}">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Pelanggan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" class="form-control" value="{{ $p->nama_pelanggan }}" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="guru" {{ $p->kategori == 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="siswa" {{ $p->kategori == 'siswa' ? 'selected' : '' }}>Siswa</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas" class="form-control" value="{{ $p->kelas }}" placeholder="Kelas (Kosongkan jika Guru)">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ $p->no_hp }}" placeholder="No HP">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('pelanggan.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pelanggan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="nama_pelanggan" class="form-control mb-2" placeholder="Nama Pelanggan" required>
                    <select name="kategori" class="form-control mb-2">
                        <option value="guru">Guru</option>
                        <option value="siswa">Siswa</option>
                    </select>
                    <input type="text" name="kelas" class="form-control mb-2" placeholder="Kelas">
                    <input type="text" name="no_hp" class="form-control mb-2" placeholder="No HP">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById("searchPelanggan").addEventListener("keyup", function() {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tablePelanggan tr");

    rows.forEach(row => {
        let nama = row.children[1].innerText.toLowerCase();
        let kategori = row.children[2].innerText.toLowerCase();
        let kelas = row.children[3].innerText.toLowerCase();

        if (
            nama.includes(keyword) ||
            kategori.includes(keyword) ||
            kelas.includes(keyword)
        ) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

@endsection