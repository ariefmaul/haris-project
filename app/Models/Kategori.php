<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sekolah;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
        'kelompok',
        'id_sekolah'
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah');
    }
}