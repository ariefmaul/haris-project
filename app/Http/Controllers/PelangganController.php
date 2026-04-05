<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::where('id_sekolah', session('id_sekolah'))
            ->latest()
            ->get();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required',
            'kategori' => 'required',
            'no_hp' => 'nullable',
            'kelas' => 'nullable',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'kategori' => $request->kategori,
            'kelas' => $request->kelas,
            'no_hp' => $request->no_hp,
            'id_sekolah' => session('id_sekolah'),
        ]);

        return redirect()->back()->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::where('id_sekolah', session('id_sekolah'))
            ->where('id', $id)
            ->first();

        if (!$pelanggan) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        $pelanggan->delete();

        return redirect()->back()->with('success', 'Pelanggan berhasil dihapus');
    }
    public function update(Request $request, $id)
{
    DB::table('pelanggans')->where('id', $id)->update([
        'nama_pelanggan' => $request->nama_pelanggan,
        'kategori' => $request->kategori,
        'kelas' => $request->kelas,
        'no_hp' => $request->no_hp,
    ]);

    return back()->with('success', 'Data berhasil diupdate');
}
}