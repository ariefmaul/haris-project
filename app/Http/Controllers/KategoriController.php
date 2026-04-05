<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    // =========================
    // ADMIN VIEW
    // =========================
public function index()
{
    // superadmin (read only semua)
    $kategori = Kategori::all();

    return view('kategori.index', compact('kategori'));
}

public function adminIndex()
{
    // admin per sekolah
    $kategori = Kategori::where('id_sekolah', session('id_sekolah'))->get();

    return view('admin.kategori.index', compact('kategori'));
}
public function adminStore(Request $request)
{
    if (!session('id_sekolah')) {
        return back()->with('error', 'Session id_sekolah kosong. Login ulang.');
    }

    Kategori::create([
        'nama_kategori' => $request->nama_kategori,
        'kelompok' => $request->kelompok,
        'id_sekolah' => session('id_sekolah')
    ]);

    return back()->with('success', 'Kategori berhasil ditambahkan');
}

public function destroy($id) // <--- Nama baru (sesuai permintaan Error)
{
    try {
        Kategori::where('id', $id)
            ->where('id_sekolah', session('id_sekolah'))
            ->delete();

        return back()->with('success', 'Kategori berhasil dihapus');
    } catch (\Illuminate\Database\QueryException $e) {
        // Menangani error jika kategori masih dipakai oleh produk (Foreign Key Error)
        return back()->with('error', 'Gagal hapus! Kategori ini masih digunakan oleh data produk.');
    }
}
public function store(Request $request)
{
    DB::table('kategori')->insert([
        'nama_kategori' => $request->nama_kategori,
        'kelompok'      => $request->kelompok,
        'id_sekolah'    => session('id_sekolah'), // 🔥 penting
    ]);

    return back()->with('success', 'Kategori berhasil ditambahkan');
}
// Tambahkan ini di dalam class KategoriController

public function update(Request $request, $id)
{
    // 1. Validasi input
    $request->validate([
        'nama_kategori' => 'required|string|max:255',
        'kelompok'      => 'required|string'
    ]);

    // 2. Cari data kategori berdasarkan ID
    $kategori = \App\Models\Kategori::findOrFail($id);

    // 3. Update data
    $kategori->update([
        'nama_kategori' => $request->nama_kategori,
        'kelompok'      => $request->kelompok,
    ]);

    // 4. Kembali ke halaman sebelumnya dengan pesan sukses
    return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
}
}