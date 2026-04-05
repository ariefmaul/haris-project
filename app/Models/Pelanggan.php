<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


    class Pelanggan extends Model
{
    protected $fillable = [
        'id_sekolah',
        'nama_pelanggan',
        'kategori',
        'kelas',
        'no_hp',
        'id_sekolah',   
    ];
    public function transaksi()
{
    return $this->hasMany(Transaksi::class, 'id_pelanggan');
}

}

