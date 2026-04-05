<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'tb_sekolah';

    protected $primaryKey = 'id_sekolah';

    protected $fillable = [
        'kode_sekolah',
        'nama_sekolah',
        'alamat',
        'telepon',
        'email',
    ];
}