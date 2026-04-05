<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isSuperadmin = $user->id_role == 1;
        $selectedSchool = $request->query('school');

        $supplierQuery = DB::table('suppliers')
            ->leftJoin('tb_sekolah', 'suppliers.id_sekolah', '=', 'tb_sekolah.id_sekolah')
            ->select('suppliers.*', 'tb_sekolah.nama_sekolah as sekolah_nama');

        if ($isSuperadmin) {
            if ($selectedSchool) {
                $supplierQuery->where('suppliers.id_sekolah', $selectedSchool);
            }
            $schools = DB::table('tb_sekolah')->get();
        } else {
            $supplierQuery->where('suppliers.id_sekolah', $user->id_sekolah);
            $schools = collect();
        }

        $supplier = $supplierQuery->get();

        return view('supplier.index', compact('supplier', 'schools', 'selectedSchool'));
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
    // Hapus data dari tabel suppliers berdasarkan id
    DB::table('suppliers')->where('id', $id)->delete();

    return redirect()->back()->with('success', 'Supplier berhasil dihapus');
}
} // Kurung kurawal penutup kelas sekarang berada di posisi yang benar