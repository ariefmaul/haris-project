@extends('layout')

@section('content')

<h3 class="fw-bold mb-4" style="color: #1F3D2B;">Data Kategori</h3>

<div class="stat-card p-4" style="background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">

    <div class="d-flex justify-content-between align-items-center mb-4">
        
            <span class="input-group-text bg-white border-end-0" style="border-radius: 10px 0 0 10px;">
                <i class="bi bi-search"></i>
            </span>
            {{-- ID disesuaikan menjadi searchInput --}}
            <input type="text" id="searchInput" class="form-control border-start-0"
                placeholder="Cari nama kategori..." style="border-radius: 0 10px 10px 0;">
       
    </div>

    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead class="table-light">
                <tr>
                    <th width="60" class="ps-3">No</th>
                    <th>Nama Kategori</th>
                    <th width="120" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="kategoriTable">
            @php
                $grouped = $kategori->groupBy('kelompok');
            @endphp

            @if($kategori->count() > 0)
                @foreach($grouped as $kelompok => $items)
                    {{-- Baris Kelompok (Header) --}}
                    <tr class="table-secondary kelompok-row">
                        <td colspan="3" class="ps-3"><strong><i class="bi bi-folder2-open me-2"></i>{{ $kelompok }}</strong></td>
                    </tr>

                    @foreach($items as $k)
                    <tr class="kategori-row">
                        <td class="ps-3 text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $k->nama_kategori }}</td>
                        <td class="text-center">
                            <span class="badge bg-light text-muted fw-normal border">Read Only</span>
                        </td>
                    </tr>
                    @endforeach
                @endforeach
            @else
                <tr>
                    <td colspan="3" class="text-center text-muted py-4">
                        Belum ada data kategori
                    </td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let val = this.value.toLowerCase();
    
    // Cari semua baris data kategori
    document.querySelectorAll('.kategori-row').forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(val) ? '' : 'none';
    });

    // Opsional: Sembunyikan Header Kelompok jika semua isinya tersembunyi
    // Jika input kosong, tampilkan semua baris kelompok
    if(val === "") {
        document.querySelectorAll('.kelompok-row').forEach(header => header.style.display = '');
    } else {
        // Sembunyikan header kelompok saat mencari agar hasil lebih bersih
        document.querySelectorAll('.kelompok-row').forEach(header => header.style.display = 'none');
    }
});
</script>

@endsection