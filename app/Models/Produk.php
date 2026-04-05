<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Supplier;

class Produk extends Model
{
    protected $fillable = [
        'barcode',
        'nama_barang',
        'kategori_id',
        'supplier_id',
        'stok',
        'satuan',
        'harga_beli',
        'harga_jual',
        'id_sekolah'
    ];

public function kategori()
{
    return $this->belongsTo(Kategori::class, 'kategori_id');
}

public function supplier()
{
    return $this->belongsTo(Supplier::class, 'supplier_id');
}
protected static function booted()
{
    if (session('role') != 'superadmin') {
        static::addGlobalScope('sekolah', function ($query) {
            $query->where('id_sekolah', session('id_sekolah'));
        });
    }
}
}