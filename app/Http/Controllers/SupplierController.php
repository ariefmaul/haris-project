<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isAdmin = $user->id_role == 2;
        $id_sekolah = $isAdmin ? $user->id_sekolah : null;

        $supplier = DB::table('suppliers')
            ->when($isAdmin, fn ($query) => $query->where('id_sekolah', $id_sekolah))
            ->get();

        return view('supplier.index', compact('supplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:1000',
            'no_hp' => 'nullable|string|max:50',
        ]);

        DB::table('suppliers')->insert([
            'nama_supplier' => $request->nama_supplier,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'id_sekolah' => auth()->user()->id_sekolah,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Supplier berhasil ditambah');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:1000',
            'no_hp' => 'nullable|string|max:50',
        ]);

        DB::table('suppliers')
            ->where('id', $id)
            ->update([
                'nama_supplier' => $request->nama_supplier,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'updated_at' => now(),
            ]);

        return redirect()->back()->with('success', 'Supplier berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::table('suppliers')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Supplier berhasil dihapus');
    }
}
