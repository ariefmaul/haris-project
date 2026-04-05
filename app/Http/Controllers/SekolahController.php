<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sekolah;

class SekolahController extends Controller
{

    public function index()
    {
        $data_sekolah = Sekolah::all();

        return view('sekolah.index', compact('data_sekolah'));
    }


    public function store(Request $request)
{
    $kode = 'SK' . rand(100,999);

    \App\Models\Sekolah::create([
        'kode_sekolah' => $kode,
        'nama_sekolah' => $request->nama_sekolah,
        'alamat' => $request->alamat,
        'telepon' => $request->telepon,
        'email' => $request->email
    ]);

    return redirect('/sekolah')->with('success','Data sekolah berhasil ditambahkan');
}
}