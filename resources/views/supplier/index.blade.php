@extends('layout')

@section('content')

<h3 class="mb-4">Data Supplier</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="stat-card p-4" style="background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">

    {{-- FILTER SEKOLAH (Hanya Superadmin) --}}
    @if(session('role') == 'superadmin')
    <form method="GET" class="mb-3">
        <select name="school" onchange="this.form.submit()" class="form-control">
            <option value="">-- Semua Sekolah --</option>
            @foreach($schools as $school)
                <option value="{{ $school->id_sekolah }}"
                    {{ request('school') == $school->id_sekolah ? 'selected' : '' }}>
                    {{ $school->nama_sekolah }}
                </option>
            @endforeach
        </select>
    </form>
    @endif

    {{-- ACTION & SEARCH --}}
    <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-2">
        <div>
            @if(session('role') == 'admin')
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Supplier
            </button>
            @endif
        </div>

        
            <span class="input-group-text bg-white border-end-0">
                <i class="bi bi-search"></i>
            </span>
            {{-- ID DISAMAKAN DENGAN SCRIPT --}}
            <input type="text" id="searchInput" class="form-control border-start-0"
                placeholder="Cari supplier atau alamat...">
        
    </div>

    {{-- TABLE --}}
    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Supplier</th>
                    @if(session('role') == 'superadmin')
                        <th>Sekolah</th>
                    @endif
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="supplierTable">
            @forelse($supplier as $s)
                <tr class="supplier-row">
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-bold">{{ $s->nama_supplier }}</td>

                    @if(session('role') == 'superadmin')
                        <td>{{ $s->sekolah_nama ?? '-' }}</td>
                    @endif

                    <td>{{ $s->alamat ?? '-' }}</td>
                    <td>{{ $s->no_hp ?? '-' }}</td>

                    <td class="text-center">
                        @if(session('role') == 'admin')
                            <button class="btn btn-warning btn-sm text-white"
                                onclick="openEditModal('{{ $s->id }}', '{{ $s->nama_supplier }}', '{{ $s->alamat }}', '{{ $s->no_hp }}')">
                                Edit
                            </button>

                            <form action="{{ url('/admin/supplier/destroy/'.$s->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        @else
                            <span class="badge bg-light text-muted fw-normal border">Read Only</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ session('role') == 'superadmin' ? 6 : 5 }}" class="text-center text-muted py-4">
                        Belum ada data supplier
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH (Hanya Admin) --}}
@if(session('role') == 'admin')
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 15px;">
            <form action="{{ url('/admin/supplier/store') }}" method="POST">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="fw-bold">Tambah Supplier</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama_supplier" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- MODAL EDIT --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 15px;">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-0">
                    <h5 class="fw-bold">Edit Supplier</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" id="edit_nama" name="nama_supplier" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea id="edit_alamat" name="alamat" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" id="edit_hp" name="no_hp" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// LIVE SEARCH LOGIC
document.getElementById('searchInput').addEventListener('keyup', function() {
    let val = this.value.toLowerCase();
    let rows = document.querySelectorAll('.supplier-row');
    
    rows.forEach(row => {
        // Mencari teks di dalam baris tersebut
        let text = row.innerText.toLowerCase();
        if(text.includes(val)) {
            row.style.display = ''; // Tampilkan
        } else {
            row.style.display = 'none'; // Sembunyikan
        }
    });
});

// EDIT MODAL LOGIC
function openEditModal(id, nama, alamat, hp) {
    document.getElementById('editForm').action = "/admin/supplier/update/" + id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_hp').value = hp;

    let editModal = new bootstrap.Modal(document.getElementById('modalEdit'));
    editModal.show();
}
</script>

@endsection