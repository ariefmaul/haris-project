<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Sekolah;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    // =========================
    // ADMIN BIASA (SEKOLAH)
    // =========================
    public function index(Request $request)
{
    $role = session('role');

    $query = Produk::with(['kategori','supplier']);

    if ($role != 'superadmin') {
        $query->where('id_sekolah', session('id_sekolah'));
    }

    if ($role == 'superadmin' && $request->sekolah_id) {
        $query->where('id_sekolah', $request->sekolah_id);
    }

    $produk = $query->get();

    // 🔥 WAJIB: deklarasi default dulu biar aman
    $kategori = collect();
    $supplier = collect();
    $sekolah = collect();
    $view;

    if ($role == 'superadmin') {
        $kategori = Kategori::all();
        $supplier = Supplier::all();
        $sekolah  = Sekolah::all();
        $view = 'produk.index';
    } else {
        $kategori = Kategori::where('id_sekolah', session('id_sekolah'))->get();
        $supplier = Supplier::where('id_sekolah', session('id_sekolah'))->get();
        $view = 'admin.produk.index';
    }

    return view($view, compact(
        'produk',
        'kategori',
        'supplier',
        'sekolah',
        'role'
    ));
}

    // =========================
    // ADMIN PANEL (SUPERADMIN VIEW)
    // =========================
    public function adminProduk(Request $request)
{
    $role = session('role');

    $query = Produk::with(['kategori','supplier']);

    if ($role != 'superadmin') {
        $query->where('id_sekolah', session('id_sekolah'));
    }

    if ($role == 'superadmin' && $request->sekolah_id) {
        $query->where('id_sekolah', $request->sekolah_id);
    }

    // 🔥 INI YANG KURANG
    $produk = $query->get();

    return view('admin.produk.index', [
        'produk'   => $produk,
        'kategori' => Kategori::all(),
        'supplier' => Supplier::all(),
        'sekolah'  => Sekolah::all(),
        'role'     => session('role')
    ]);
}


    // =========================
    // STORE
    // =========================
    public function store(Request $request)
{
    $role = session('role');
    $id_sekolah = session('id_sekolah'); // 🔥 ini wajib ada

    DB::table('produks')->insert([
        'barcode' => $request->barcode,
        'nama_barang' => $request->nama_barang,
        'kategori_id' => $request->kategori_id,
        'supplier_id' => $request->supplier_id,
        'stok' => $request->stok,
        'satuan' => $request->satuan,
        'harga_beli' => $request->harga_beli,
        'harga_jual' => $request->harga_jual,

        // 🔥 INI YANG KURANG SEBELUMNYA
        'id_sekolah' => $role == 'superadmin'
            ? $request->id_sekolah
            : $id_sekolah,
    ]);

    return back()->with('success', 'Produk berhasil ditambahkan');
}

    // =========================
    // UPDATE
    // =========================
public function update(Request $request, $id)
{
    // 1. Validasi (Hilangkan 'required' pada yang tidak ada di modal edit)
    $request->validate([
        'nama_barang'  => 'required|string|max:255',
        'stok'         => 'required|numeric|min:0',
        'harga_beli'   => 'required|numeric|min:0',
        'harga_jual'   => 'required|numeric|min:0',
        // Jika barcode, kategori, dll tidak ada di modal edit, jangan di-required-kan di sini
    ]);

    $produk = \App\Models\Produk::findOrFail($id);

    // 2. Update Data
    // Gunakan $request->only() agar hanya data yang ada di form saja yang diupdate
    $produk->update($request->only([
        'barcode', 
        'nama_barang', 
        'stok', 
        'harga_beli', 
        'harga_jual'
    ]));

    // 3. Redirect (Gunakan back() agar lebih aman jika route name bermasalah)
    return back()->with('success', 'Produk berhasil diupdate');
}
    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        Produk::findOrFail($id)->delete();

        return back()->with('success','Produk berhasil dihapus');
    }
}