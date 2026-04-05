<h3>Daftar Sekolah</h3>

<div class="row">
@foreach($sekolah as $s)
    <div class="col-md-4 mb-3">
        <div class="stat-card">
            <h5>{{ $s->nama_sekolah }}</h5>

            <a href="/superadmin/barang/{{ $s->id_sekolah }}" 
               class="btn btn-custom mt-2">
               Lihat Barang
            </a>
        </div>
    </div>
@endforeach
</div>