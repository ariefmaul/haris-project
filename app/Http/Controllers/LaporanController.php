<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index()
    {
        $role = session('role');
        $id_sekolah = session('id_sekolah');

        $query = Transaksi::with('pelanggan');

        // filter sekolah
        if ($role != 'superadmin') {
            $query->where('id_sekolah', $id_sekolah);
        }

        $transaksi = $query->latest()->get();

        // 🔥 hitung total
        $totalUang = $transaksi->sum('total');
        $totalTransaksi = $transaksi->count();

        return view('admin.laporan.index', compact(
            'transaksi',
            'totalUang',
            'totalTransaksi'
        ));
    }

    public function filter(Request $request)
    {
        $role = session('role');
        $id_sekolah = session('id_sekolah');

        $query = Transaksi::with('pelanggan');

        if ($role != 'superadmin') {
            $query->where('id_sekolah', $id_sekolah);
        }

        // filter tanggal
        if ($request->tanggal_awal && $request->tanggal_akhir) {
            $query->whereBetween('tanggal', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        // filter bulan
        if ($request->bulan) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        $transaksi = $query->latest()->get();

        // 🔥 hitung ulang setelah filter
        $totalUang = $transaksi->sum('total');
        $totalTransaksi = $transaksi->count();

        return view('admin.laporan.index', compact(
            'transaksi',
            'totalUang',
            'totalTransaksi'
        ));
    }
}