<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembelian;
use App\Models\Supplier;

class PembelianController extends Controller
{
    public function index()
    {
        $role = session('role');
        $id_sekolah = session('id_sekolah');

        // 🔥 filter supplier sesuai sekolah
        if ($role == 'superadmin') {
            $supplier = Supplier::all();
            $pembelian = Pembelian::with('supplier')->latest()->get();
        } else {
            $supplier = Supplier::where('id_sekolah', $id_sekolah)->get();
            $pembelian = Pembelian::with('supplier')
                        ->where('id_sekolah', $id_sekolah)
                        ->latest()
                        ->get();
        }

        return view('admin.pembelian.index', compact('supplier', 'pembelian'));
    }

    public function store(Request $request)
    {
        Pembelian::create([
            'supplier_id' => $request->supplier_id,
            'user_id' => session('user_id'),
            'id_sekolah' => session('id_sekolah'),
            'tanggal' => $request->tanggal,
            'total' => $request->total
        ]);

        return redirect()->back()->with('success', 'Pembelian berhasil disimpan');
    }
}