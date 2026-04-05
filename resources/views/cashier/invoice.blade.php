<h3 class="mb-4">Invoice Transaksi</h3>

<div class="stat-card mb-4">
    <div class="row">
        <div class="col-md-6">
            <p><strong>Invoice ID:</strong> {{ $transaksi->id }}</p>
            <p><strong>Tanggal:</strong> {{ $transaksi->tanggal }}</p>
            <p><strong>Pelanggan:</strong> {{ $transaksi->pelanggan->nama_pelanggan ?? 'Umum' }}</p>
            <p><strong>Metode:</strong> {{ strtoupper($transaksi->metode_pembayaran) }}</p>
        </div>
        <div class="col-md-6">
            <p><strong>Total:</strong> Rp {{ number_format($transaksi->total, 0, ',', '.') }}</p>
            <p><strong>Bayar:</strong> Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</p>
            <p><strong>Kembalian:</strong> Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</p>
            <p><strong>Kasir:</strong> {{ session('nama') }}</p>
        </div>
    </div>
</div>

<div class="stat-card mb-4">
    <h5 class="mb-3">Detail Barang</h5>
    <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Barang</th>
                    <th>Cardcode</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->details as $detail)
                    <tr>
                        <td>{{ $detail->nama_barang }}</td>
                        <td>{{ $detail->barcode }}</td>
                        <td class="text-center">{{ $detail->qty }}</td>
                        <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <div class="stat-card mb-4">
                    <h5 class="mb-3">Detail Barang</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Cardcode</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi->details as $detail)
                                    <tr>
                                        <td>{{ $detail->nama_barang }}</td>
                                        <td>{{ $detail->barcode }}</td>
                                        <td class="text-center">{{ $detail->qty }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                        </td>
                                        <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex gap-2 mb-4">
                    <button onclick="window.print()" class="btn btn-success">
                        <i class="fas fa-print"></i> Print Struk
                    </button>
                    <a href="{{ route('cashier.rekap') }}" class="btn btn-secondary">Kembali ke Rekap</a>
                    <a href="{{ route('cashier.index') }}" class="btn btn-primary">Transaksi Baru</a>
                </div>

                <style media="print">
                    .btn,
                    .stat-card,
                    .d-flex,
                    .mb-4 {
                        display: none !important;
                    }

                    .print-only {
                        display: block !important;
                    }

                    body {
                        font-family: 'Courier New', monospace;
                        font-size: 12px;
                        margin: 0;
                        padding: 10px;
                        width: 80mm;
                        /* Lebar kertas struk thermal */
                        margin: 0 auto;
                    }
                </style>

                <div class="print-only">
                    <div
                        style="text-align: center; font-family: 'Courier New', monospace; font-size: 12px; line-height: 1.2;">
                        <div style="font-size: 14px; font-weight: bold; margin-bottom: 5px;">
                            {{ session('nama_sekolah') ?: 'POS KOPERASI SEKOLAH' }}
                        </div>
                        <div
                            style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 5px 0; margin-bottom: 10px;">
                            STRUK PEMBELIAN<br>
                            No: {{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}<br>
                            {{ $transaksi->tanggal->format('d/m/Y H:i') }}
                        </div>

                        <div style="text-align: left; margin-bottom: 10px;">
                            Kasir: {{ session('nama') }}<br>
                            Pelanggan: {{ $transaksi->pelanggan->nama_pelanggan ?? 'Umum' }}<br>
                            Metode: {{ strtoupper($transaksi->metode_pembayaran) }}
                        </div>

                        <div
                            style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 5px 0; margin-bottom: 10px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                                <span style="width: 60%;">Barang</span>
                                <span style="width: 15%; text-align: center;">Qty</span>
                                <span style="width: 25%; text-align: right;">Subtotal</span>
                            </div>
                            @foreach ($transaksi->details as $detail)
                                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                    <span
                                        style="width: 60%; font-size: 11px;">{{ Str::limit($detail->nama_barang, 20) }}</span>
                                    <span style="width: 15%; text-align: center;">{{ $detail->qty }}</span>
                                    <span
                                        style="width: 25%; text-align: right;">{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div style="text-align: right; margin-bottom: 10px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Total:</span>
                                <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                <span>Bayar:</span>
                                <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
                            </div>
                            <div
                                style="display: flex; justify-content: space-between; font-weight: bold; border-top: 1px solid #000; padding-top: 2px;">
                                <span>Kembalian:</span>
                                <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div
                            style="text-align: center; border-top: 1px dashed #000; padding-top: 10px; font-size: 10px;">
                            Terima Kasih Atas Kunjungan Anda<br>
                            Barang yang sudah dibeli tidak dapat dikembalikan<br>
                            <br>
                            === {{ session('nama_sekolah') ?: 'POS KOPERASI SEKOLAH' }} ===
                        </div>
                    </div>

                    <script>
                        // Auto print ketika halaman dimuat
                        window.onload = function() {
                            // Tunggu sebentar agar halaman fully loaded
                            setTimeout(function() {
                                window.print();
                            }, 500);
                        };

                        // Fallback: tampilkan pesan setelah print
                        window.addEventListener('afterprint', function() {
                            // Setelah print selesai, tampilkan pesan sukses
                            alert('Struk berhasil dicetak!');
                            // Tidak redirect otomatis karena invoice di tab baru
                        });
                    </script>
                </div>
            </tbody>
        </table>
    </div>
</div>
