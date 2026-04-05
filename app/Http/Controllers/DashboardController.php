<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isSuperadmin = $user->id_role == 1;
        $idSekolah = $isSuperadmin ? null : $user->id_sekolah;

        // Total Sekolah
        $totalSekolah = $isSuperadmin ? DB::table('tb_sekolah')->count() : 1;

        // Total User
        $totalUser = $isSuperadmin
            ? DB::table('tb_user')->count()
            : DB::table('tb_user')->where('id_sekolah', $idSekolah)->count();

        // Total Kategori
        $totalKategori = $isSuperadmin
            ? DB::table('kategori')->count()
            : DB::table('kategori')->where('id_sekolah', $idSekolah)->count();

        // Total Produk
        $totalProduk = $isSuperadmin
            ? DB::table('produks')->count()
            : DB::table('produks')->where('id_sekolah', $idSekolah)->count();

        // Transaksi Terbaru
        $transaksiQuery = DB::table('transaksis');
        if (!$isSuperadmin) {
            $transaksiQuery->where('id_sekolah', $idSekolah);
        }
        $transaksiTerbaru = $transaksiQuery->orderBy('tanggal', 'desc')->limit(5)->get();

        // Grafik Penjualan 7 Hari
        $hari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $labels = [];
        $dataPenjualan = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayOfWeek = now()->subDays($i)->dayOfWeek; // 0 = Sunday, 1 = Monday, etc.
            $labels[] = $hari[$dayOfWeek];

            $salesQuery = DB::table('transaksis')
                ->whereDate('tanggal', $date);
            if (!$isSuperadmin) {
                $salesQuery->where('id_sekolah', $idSekolah);
            }
            $total = $salesQuery->sum('total');
            $dataPenjualan[] = $total;
        }

        return view('dashboard', [
            'totalSekolah' => $totalSekolah,
            'totalUser' => $totalUser,
            'totalKategori' => $totalKategori,
            'totalProduk' => $totalProduk,
            'transaksiTerbaru' => $transaksiTerbaru,
            'labels' => $labels,
            'dataPenjualan' => $dataPenjualan
        ]);
    }

    public function listSekolah()
    {
        $sekolah = DB::table('tb_sekolah')->get();

        return view('superadmin.sekolah', compact('sekolah'));
    }

    public function barangBySekolah($id)
    {
        $barang = DB::table('produks')
            ->where('id_sekolah', $id)
            ->get();

        return view('superadmin.barang', compact('barang'));
    }

    public function adminDashboard()
{
    $id_sekolah = session('id_sekolah');

    return view('admin.dashboard', [
        // 🔒 filter per sekolah
        'produk' => DB::table('produks')
            ->where('id_sekolah', $id_sekolah)
            ->count(),

        'user_total' => DB::table('tb_user')
            ->where('id_sekolah', $id_sekolah)
            ->count(),

        'kategori' => DB::table('kategori')
            ->where('id_sekolah', $id_sekolah)
            ->count(),

        'supplier' => DB::table('suppliers')
            ->where('id_sekolah', $id_sekolah)
            ->count(),
    ]);
}
}
