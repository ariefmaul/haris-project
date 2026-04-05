@extends('layout')

@section('content')

<h3 class="mb-4">Data Produk</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="stat-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Daftar Produk</h5>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
            + Tambah Barang
        </button>
    </div>

    <input type="text" id="search" class="form-control mb-3" placeholder="Cari produk...">

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Barcode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody id="tableBody">
            @forelse($produk as $index => $item)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $item->barcode }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                    <td>Rp {{ number_format($item->harga_jual,0,',','.') }}</td>

                    <td>
                        @if($item->stok < 5)
                            <span class="badge bg-danger">{{ $item->stok }}</span>
                        @else
                            <span class="badge bg-success">{{ $item->stok }}</span>
                        @endif
                    </td>

                    <td>
                        <button type="button"
                            class="btn btn-warning btn-sm"
                            onclick="openEdit(
                                '{{ $item->id }}',
                                '{{ $item->barcode }}',
                                '{{ $item->nama_barang }}',
                                '{{ $item->stok }}',
                                '{{ $item->harga_beli }}',
                                '{{ $item->harga_jual }}'
                            )">
                            Edit
                        </button>

                        <form action="/admin/produk/delete/{{ $item->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus barang ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        Belum ada data barang
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT') <div class="modal-header">
                    <h5 class="modal-title">Edit Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Barcode</label>
                    <input type="text" name="barcode" id="edit_barcode" class="form-control mb-2" required>
                    
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" id="edit_nama" class="form-control mb-2" required>

                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" id="edit_stok" class="form-control mb-2" required>

                    <label class="form-label">Harga Beli</label>
                    <input type="number" name="harga_beli" id="edit_beli" class="form-control mb-2" required>

                    <label class="form-label">Harga Jual</label>
                    <input type="number" name="harga_jual" id="edit_jual" class="form-control mb-2" required>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="/admin/produk/store" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="barcode" class="form-control mb-2" placeholder="Barcode" required>
                    <input type="text" name="nama_barang" class="form-control mb-2" placeholder="Nama Barang" required>

                    <select name="kategori_id" class="form-control mb-2" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>

                    <select name="supplier_id" class="form-control mb-2" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($supplier as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
                        @endforeach
                    </select>

                    <div class="row">
                        <div class="col-md-6">
                            <input type="number" name="stok" class="form-control mb-2" placeholder="Stok" required>
                        </div>
                        <div class="col-md-6">
                            <select name="satuan" class="form-control mb-2">
                                <option value="pcs">PCS</option>
                                <option value="box">BOX</option>
                                <option value="unit">UNIT</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <input type="number" name="harga_beli" class="form-control mb-2" placeholder="Harga Beli" required>
                        </div>
                        <div class="col-md-6">
                            <input type="number" name="harga_jual" class="form-control mb-2" placeholder="Harga Jual" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// LIVE SEARCH
document.getElementById("search").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tableBody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(value) ? "" : "none";
    });
});

// OPEN EDIT MODAL
function openEdit(id, barcode, nama, stok, beli, jual)
{
    document.getElementById('edit_barcode').value = barcode;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_stok').value = stok;
    document.getElementById('edit_beli').value = beli;
    document.getElementById('edit_jual').value = jual;

    // set action form
    document.getElementById('formEdit').action = "/admin/produk/update/" + id;

    // buka modal menggunakan Bootstrap API
    var myModal = new bootstrap.Modal(document.getElementById('modalEdit'));
    myModal.show();
}
</script>
@endsection