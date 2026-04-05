<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang'; // ganti jika nama tabel beda

    protected $fillable = [
        'barcode',
        'nama_barang',
        'kategori_id',
        'supplier_id',
        'stok',
        'satuan',
        'harga_beli',
        'harga_jual'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}