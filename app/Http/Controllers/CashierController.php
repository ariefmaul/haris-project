<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CashierController extends Controller
{
    public function index(Request $request)
    {
        $cardcode = $request->cardcode;
        $query = Produk::query();

        if ($cardcode) {
            $query->where('barcode', 'like', "%{$cardcode}%")
                ->orWhere('nama_barang', 'like', "%{$cardcode}%");
        }

        $produk = $query->orderBy('nama_barang')->get();
        $pelanggan = Pelanggan::where('id_sekolah', session('id_sekolah'))->get();

        return view('cashier.index', compact('produk', 'pelanggan', 'cardcode'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart_data' => 'required|string',
            'metode_pembayaran' => 'required|in:qris,debit,cash',
            'bayar' => 'nullable|numeric|min:0',
            'id_pelanggan' => 'nullable|exists:pelanggans,id',
        ]);

        $cart = json_decode($request->cart_data, true);

        if (! is_array($cart) || count($cart) === 0) {
            return back()->with('error', 'Keranjang tidak boleh kosong.');
        }

        $total = 0;
        $details = [];

        foreach ($cart as $item) {
            $produk = Produk::find($item['id']);

            if (! $produk) {
                return back()->with('error', "Produk tidak ditemukan: {$item['nama_barang']}");
            }

            if ($produk->stok <= 0) {
                return back()->with('error', "Stok produk {$produk->nama_barang} habis dan tidak dapat dibeli.");
            }

            if ($item['qty'] <= 0) {
                return back()->with('error', 'Jumlah produk harus lebih besar dari 0.');
            }

            if ($item['qty'] > $produk->stok) {
                return back()->with('error', "Stok {$produk->nama_barang} tidak cukup. Tersisa {$produk->stok}.");
            }

            $subtotal = $produk->harga_jual * $item['qty'];
            $total += $subtotal;
            $details[] = [
                'produk_id' => $produk->id,
                'nama_barang' => $produk->nama_barang,
                'barcode' => $produk->barcode,
                'qty' => $item['qty'],
                'harga_satuan' => $produk->harga_jual,
                'subtotal' => $subtotal,
            ];
        }

        $bayar = $request->input('bayar', 0);
        $metode = $request->metode_pembayaran;

        if ($metode === 'cash' && $bayar < $total) {
            return back()->with('error', 'Nominal bayar harus lebih besar atau sama dengan total.');
        }

        $kembalian = $metode === 'cash' ? max(0, $bayar - $total) : 0;

        DB::beginTransaction();
        try {
            $transaksi = Transaksi::create([
                'id_pelanggan' => $request->id_pelanggan ?: null,
                'id_sekolah' => session('id_sekolah'),
                'total' => $total,
                'tanggal' => now(),
                'metode_pembayaran' => $metode,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'id_user' => session('id_user'),
            ]);

            foreach ($details as $detail) {
                $detail['transaksi_id'] = $transaksi->id;
                TransaksiDetail::create($detail);
                Produk::where('id', $detail['produk_id'])->decrement('stok', $detail['qty']);
            }

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('Checkout kasir gagal: '.$exception->getMessage());

            return back()->with('error', 'Terjadi kesalahan saat memproses transaksi.');
        }

        return redirect()->route('cashier.invoice', $transaksi->id);
    }

    public function invoice($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'details'])->findOrFail($id);

        return view('cashier.invoice', compact('transaksi'));
    }

    public function rekap(Request $request)
    {
        $query = Transaksi::with('pelanggan');

        if (session('role') !== 'superadmin') {
            $query->where('id_sekolah', session('id_sekolah'));
        }

        // Filter pencarian
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        if ($request->filled('pelanggan')) {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama_pelanggan', 'like', '%'.$request->pelanggan.'%');
            });
        }

        $transaksi = $query->latest()->paginate(20);

        // Statistik hari ini
        $today = now()->toDateString();
        $statsHariIni = Transaksi::selectRaw('
                COUNT(*) as total_transaksi,
                SUM(total) as total_pendapatan,
                SUM(bayar) as total_pembayaran,
                SUM(kembalian) as total_kembalian
            ')
            ->whereDate('tanggal', $today);

        if (session('role') !== 'superadmin') {
            $statsHariIni->where('id_sekolah', session('id_sekolah'));
        }

        $statsHariIni = $statsHariIni->first();

        // Statistik berdasarkan metode pembayaran hari ini
        $statsMetode = Transaksi::selectRaw('metode_pembayaran, COUNT(*) as jumlah, SUM(total) as total')
            ->whereDate('tanggal', $today);

        if (session('role') !== 'superadmin') {
            $statsMetode->where('id_sekolah', session('id_sekolah'));
        }

        $statsMetode = $statsMetode->groupBy('metode_pembayaran')->get();

        return view('cashier.rekap', compact('transaksi', 'statsHariIni', 'statsMetode'));
    }

    public function downloadLaporan(Request $request)
    {
        $query = Transaksi::with('pelanggan');

        if (session('role') !== 'superadmin') {
            $query->where('id_sekolah', session('id_sekolah'));
        }

        // Filter pencarian
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        if ($request->filled('pelanggan')) {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama_pelanggan', 'like', '%'.$request->pelanggan.'%');
            });
        }

        $transaksi = $query->latest()->get();

        // Hitung total
        $totalTransaksi = $transaksi->count();
        $totalPendapatan = $transaksi->sum('total');
        $totalPembayaran = $transaksi->sum('bayar');
        $totalKembalian = $transaksi->sum('kembalian');

        $pdf = Pdf::loadView('cashier.laporan_pdf', compact(
            'transaksi', 'totalTransaksi', 'totalPendapatan', 'totalPembayaran', 'totalKembalian'
        ));

        $filename = 'laporan_penjualan_'.now()->format('Y-m-d_H-i-s').'.pdf';

        return $pdf->download($filename);
    }
}
