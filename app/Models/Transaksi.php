<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'id_pelanggan',
        'id_sekolah',
        'id_user',
        'total',
        'tanggal',
        'metode_pembayaran',
        'bayar',
        'kembalian',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'total' => 'integer',
        'bayar' => 'integer',
        'kembalian' => 'integer',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function details()
    {
        return $this->hasMany(TransaksiDetail::class, 'transaksi_id');
    }
}
