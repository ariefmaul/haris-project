@extends('layout')

@section('content')

<h3 class="mb-4">Data Kategori</h3>

<div class="stat-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Tambah Kategori</h5>
    </div>

    <form action="{{ route('admin.kategori.store') }}" method="POST" class="row g-2 mb-4">
        @csrf
        <div class="col-md-5">
            <input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori" required>
        </div>
        <div class="col-md-4">
            <select name="kelompok" class="form-control" required>
                <option value="">-- Pilih Kelompok --</option>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="ATK">ATK</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-success w-100 ">+ Tambah</button>
        </div>
    </form>

    <hr>

    <div class="mb-3">
        <input type="text" id="searchKategori" class="form-control" placeholder="Cari nama kategori...">
    </div>

    <div class="table-responsive">
        <table class="table align-middle table-bordered" id="tableKategori">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Kategori</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @php $grouped = $kategori->groupBy('kelompok'); @endphp

            @forelse($grouped as $kelompok => $items)
                <tr class="table-secondary group-header">
                    <td colspan="3"><strong>{{ $kelompok }}</strong></td>
                </tr>

                @foreach($items as $k)
                <tr class="data-row">
                    <td>{{ $loop->iteration }}</td>
                    <td class="nama-kategori">{{ $k->nama_kategori }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-warning btn-sm w-100" 
                                onclick="openEditKategori('{{ $k->id }}', '{{ $k->nama_kategori }}', '{{ $k->kelompok }}')">
                                Edit
                            </button>

                            <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" class="w-100">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm w-100" onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada data kategori</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditKategori" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="edit_nama_kategori" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelompok</label>
                        <select name="kelompok" id="edit_kelompok" class="form-control" required>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="ATK">ATK</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// 🔥 SCRIPT LIVE SEARCH (Handle Grouping)
document.getElementById('searchKategori').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let tbody = document.querySelector('#tableKategori tbody');
    let rows = tbody.querySelectorAll('tr');
    
    let currentHeader = null;
    let hasVisibleRowInGroup = false;

    rows.forEach(row => {
        if (row.classList.contains('group-header')) {
            // Jika ini header, simpan referensinya dan reset status group
            if (currentHeader && !hasVisibleRowInGroup) {
                currentHeader.style.display = 'none';
            }
            currentHeader = row;
            hasVisibleRowInGroup = false;
            row.style.display = ''; // Tampilkan dulu sementara
        } else if (row.classList.contains('data-row')) {
            let text = row.querySelector('.nama-kategori').textContent.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = '';
                hasVisibleRowInGroup = true;
            } else {
                row.style.display = 'none';
            }
        }
    });

    // Cek group terakhir
    if (currentHeader && !hasVisibleRowInGroup) {
        currentHeader.style.display = 'none';
    }
});

// 🔥 SCRIPT OPEN EDIT MODAL
function openEditKategori(id, nama, kelompok) {
    // Set field values
    document.getElementById('edit_nama_kategori').value = nama;
    document.getElementById('edit_kelompok').value = kelompok;
    
    // Set form action URL (sesuaikan dengan route update kamu)
    document.getElementById('formEditKategori').action = "/admin/kategori/update/" + id;
    
    // Show Modal
    let modal = new bootstrap.Modal(document.getElementById('modalEditKategori'));
    modal.show();
}
</script>

@endsection