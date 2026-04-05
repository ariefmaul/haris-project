<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
        }
        .summary {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 10px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
        }
        .summary-item {
            text-align: center;
            flex: 1;
        }
        .summary-item strong {
            display: block;
            font-size: 14px;
            color: #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 10px;
            margin-top: 20px;
            font-size: 10px;
        }
        .total-row {
            background: #e9ecef;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENJUALAN</h2>
        <p>{{ session('nama_sekolah') ?: 'POS KOPERASI SEKOLAH' }}</p>
        <p>Periode: {{ request('tanggal_dari') ?: 'Semua' }} - {{ request('tanggal_sampai') ?: 'Semua' }}</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <strong>{{ $totalTransaksi }}</strong>
            Total Transaksi
        </div>
        <div class="summary-item">
            <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
            Total Pendapatan
        </div>
        <div class="summary-item">
            <strong>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</strong>
            Total Pembayaran
        </div>
        <div class="summary-item">
            <strong>Rp {{ number_format($totalKembalian, 0, ',', '.') }}</strong>
            Total Kembalian
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Kembalian</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi as $index => $t)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->tanggal->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                    <td>{{ strtoupper($t->metode_pembayaran) }}</td>
                    <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($t->bayar, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($t->kembalian, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5" style="text-align: right;"><strong>TOTAL:</strong></td>
                <td><strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></td>
                <td><strong>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</strong></td>
                <td><strong>Rp {{ number_format($totalKembalian, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dicetak secara otomatis oleh sistem POS</p>
        <p>{{ session('nama_sekolah') ?: 'POS KOPERASI SEKOLAH' }} - {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>