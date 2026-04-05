@extends('layout')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h3 class="fw-bold" style="color: #1F3D2B;">Data Supplier</h3>

        <div class="d-flex flex-wrap gap-3">
            @if (session('role') == 'superadmin')
                <form id="schoolFilterForm" method="GET" class="mb-0">
                    <select name="school" class="form-select" onchange="document.getElementById('schoolFilterForm').submit()"
                        style="border-radius: 10px; min-width: 220px;">
                        <option value="">Semua Sekolah</option>
                        @foreach ($schools as $school)
                            <option value="{{ $school->id_sekolah }}"
                                {{ $selectedSchool == $school->id_sekolah ? 'selected' : '' }}>
                                {{ $school->nama_sekolah }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif

            <div class="col-md-4">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari nama atau alamat supplier..."
                    style="border-radius: 10px;">
            </div>
        </div>
    </div>

    <div class="stat-card">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="mb-3">
            @if (session('role') == 'admin')
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"
                    style="background: #355E3B; border: none; border-radius: 8px;">
                    + Tambah Supplier
                </button>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead style="background: #f8f9fa;">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Supplier</th>
                        @if (session('role') == 'superadmin')
                            <th>Sekolah</th>
                        @endif
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th class="text-center" width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody id="supplierTableBody">
                    @forelse($supplier as $s)
                        <tr class="supplier-row">
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $s->nama_supplier }}</td>
                            @if (session('role') == 'superadmin')
                                <td>{{ $s->sekolah_nama ?? '-' }}</td>
                            @endif
                            <td>{{ $s->alamat ?? '-' }}</td>
                            <td><span class="badge bg-secondary">{{ $s->no_hp ?? '-' }}</span></td>
                            <td class="text-center">
                                @if (session('role') == 'admin')
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button type="button" class="btn btn-warning btn-sm text-white"
                                            onclick="openEditModal('{{ $s->id }}', '{{ $s->nama_supplier }}', '{{ $s->alamat }}', '{{ $s->no_hp }}')">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.supplier.destroy', $s->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus supplier ini?')">Hapus</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small">No Access</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ session('role') == 'superadmin' ? 6 : 5 }}"
                                class="text-center text-muted py-4">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 15px;">
                <form action="{{ route('admin.supplier.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Supplier Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" name="nama_supplier" class="form-control" required
                                placeholder="Contoh: CV. Maju Jaya">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="0812...">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" style="background: #1F3D2B; border: none;">Simpan
                            Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 15px;">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Data Supplier</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" name="nama_supplier" id="edit_nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" id="edit_alamat" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No HP</label>
                            <input type="text" name="no_hp" id="edit_hp" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" style="background: #1F3D2B; border: none;">Simpan
                            Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // 1. Live Search Logic
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('.supplier-row');

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });

        // 2. Open Edit Modal Logic
        function openEditModal(id, nama, alamat, hp) {
            // Set Action URL sesuai route update di web.php
            document.getElementById('editForm').action = "/admin/supplier/update/" + id;

            // Isi data ke dalam input modal
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_alamat').value = alamat;
            document.getElementById('edit_hp').value = hp;

            // Tampilkan Modal
            var myModal = new bootstrap.Modal(document.getElementById('modalEdit'));
            myModal.show();
        }
    </script>
@endsection
