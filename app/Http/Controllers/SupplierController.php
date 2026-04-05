<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index()
    {
        if (auth()->user()->id_role == 2) {
            $id_sekolah = session('id_sekolah');
            $id_sekolah = auth()->user()->id_sekolah;
            $supplier = DB::table('suppliers')->where('id_sekolah', $id_sekolah)->get();
        } else {

            $supplier = DB::table('suppliers')->get();
        }

        return view('admin.supplier.index', compact('supplier'));
    }

    public function store(Request $request)
    {
        DB::table('suppliers')->insert([
            'nama_supplier' => $request->nama_supplier,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'id_sekolah' => session('id_sekolah'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Supplier berhasil ditambah');
    }

    public function destroy($id)
    {
        DB::table('suppliers')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Supplier berhasil dihapus');
    }
}
