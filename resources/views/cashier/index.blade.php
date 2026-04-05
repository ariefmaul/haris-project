@extends('layout')

@section('content')
    <h3 class="mb-4">Kasir Sekolah</h3>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="stat-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-0">Daftar Barang</h5>
                        <small class="text-muted">Cari berdasarkan cardcode / barcode atau nama barang.</small>
                    </div>
                    <form method="GET" action="{{ route('cashier.index') }}" class="d-flex">
                        <input type="text" name="cardcode" class="form-control me-2" placeholder="Cari cardcode..."
                            value="{{ $cardcode ?? '' }}">
                        <button class="btn btn-primary">Cari</button>
                    </form>
                </div>

                <div class="row g-3" id="product-list">
                    @forelse($produk as $item)
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $item->nama_barang }}</h5>
                                    <div class="mb-2 text-muted">Cardcode: {{ $item->barcode ?? '-' }}</div>
                                    <div class="mb-2">Harga: Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</div>
                                    <div class="mb-2">Stok: {{ $item->stok }}</div>
                                    <button type="button"
                                        class="btn btn-sm {{ $item->stok > 0 ? 'btn-success' : 'btn-secondary' }} mt-auto add-to-cart"
                                        data-id="{{ $item->id }}" data-nama="{{ $item->nama_barang }}"
                                        data-barcode="{{ $item->barcode }}" data-harga="{{ $item->harga_jual }}"
                                        data-stok="{{ $item->stok }}" {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                        {{ $item->stok > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-secondary mb-0">Tidak ada barang untuk ditampilkan.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="stat-card mb-4">
                <h5 class="mb-3">Keranjang</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Barang</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cart-body">
                            <tr>
                                <td colspan="4" class="text-center">Belum ada barang di keranjang.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pelanggan (opsional)</label>
                    <select class="form-control" id="id_pelanggan" name="id_pelanggan" form="checkout-form">
                        <option value="">Umum</option>
                        @foreach ($pelanggan as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_pelanggan }} - {{ $p->kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select class="form-control" id="metode_pembayaran" name="metode_pembayaran" form="checkout-form">
                        <option value="qris">QRIS</option>
                        <option value="debit">Debit</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>

                <div class="mb-3" id="cash-input" style="display:none;">
                    <label class="form-label">Nominal Bayar</label>
                    <input type="number" min="0" class="form-control" id="bayar" name="bayar"
                        form="checkout-form" value="0">
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Total</span>
                        <strong id="total-text">Rp 0</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Kembalian</span>
                        <strong id="kembalian-text">Rp 0</strong>
                    </div>
                </div>

                <form id="checkout-form" method="POST" action="{{ route('cashier.checkout') }}" target="_blank">
                    @csrf
                    <input type="hidden" name="cart_data" id="cart_data">
                    <input type="hidden" name="id_pelanggan" id="id_pelanggan_input">
                    <input type="hidden" name="metode_pembayaran" id="metode_pembayaran_input">
                    <input type="hidden" name="bayar" id="bayar_input" value="0">
                    <button type="submit" class="btn btn-primary w-100">Bayar dan Buat Invoice</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const cart = [];
        const cartBody = document.querySelector('#cart-body');
        const cartDataInput = document.querySelector('#cart_data');
        const totalText = document.querySelector('#total-text');
        const kembalianText = document.querySelector('#kembalian-text');
        const metodeSelect = document.querySelector('#metode_pembayaran');
        const bayarInput = document.querySelector('#bayar');
        const bayarHidden = document.querySelector('#bayar_input');
        const metodeHidden = document.querySelector('#metode_pembayaran_input');
        const idPelangganSelect = document.querySelector('#id_pelanggan');
        const idPelangganHidden = document.querySelector('#id_pelanggan_input');
        const cashInputGroup = document.querySelector('#cash-input');

        function formatRupiah(number) {
            return 'Rp ' + number.toLocaleString('id-ID');
        }

        function syncHiddenFields() {
            cartDataInput.value = JSON.stringify(cart);
            metodeHidden.value = metodeSelect.value;
            idPelangganHidden.value = idPelangganSelect.value;
            bayarHidden.value = bayarInput.value;
        }

        function updateTotals() {
            const total = cart.reduce((sum, item) => sum + item.qty * item.harga, 0);
            totalText.innerText = formatRupiah(total);
            syncHiddenFields();

            if (metodeSelect.value === 'cash') {
                const bayar = Number(bayarInput.value) || 0;
                const kembalian = Math.max(0, bayar - total);
                kembalianText.innerText = formatRupiah(kembalian);
            } else {
                kembalianText.innerText = formatRupiah(0);
            }
        }

        function renderCart() {
            if (cart.length === 0) {
                cartBody.innerHTML = '<tr><td colspan="4" class="text-center">Belum ada barang di keranjang.</td></tr>';
                updateTotals();
                return;
            }

            cartBody.innerHTML = '';

            cart.forEach((item, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
            <td>${item.nama_barang}</td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-1 align-items-center">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="changeQty(${index}, ${item.qty - 1})">-</button>
                    <span>${item.qty}</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="changeQty(${index}, ${item.qty + 1})">+</button>
                </div>
            </td>
            <td class="text-end">${formatRupiah(item.qty * item.harga)}</td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-danger" onclick="removeItem(${index})">Hapus</button></td>
        `;
                cartBody.appendChild(row);
            });

            updateTotals();
        }

        function addToCart(button) {
            const id = Number(button.dataset.id);
            const nama = button.dataset.nama;
            const harga = Number(button.dataset.harga);
            const stok = Number(button.dataset.stok);
            const existing = cart.find(item => item.id === id);

            if (existing) {
                if (existing.qty >= stok) {
                    alert('Stok tidak cukup untuk menambah quantity.');
                    return;
                }
                existing.qty += 1;
            } else {
                if (stok <= 0) {
                    alert('Barang ini tidak bisa ditambahkan karena stok habis.');
                    return;
                }
                cart.push({
                    id,
                    nama_barang: nama,
                    qty: 1,
                    harga
                });
            }

            renderCart();
        }

        function changeQty(index, qty) {
            if (qty < 1) {
                removeItem(index);
                return;
            }
            const item = cart[index];
            const productButton = document.querySelector(`[data-id='${item.id}']`);
            const maxQty = Number(productButton.dataset.stok);
            if (qty > maxQty) {
                alert('Jumlah melebihi stok yang tersedia.');
                return;
            }
            item.qty = qty;
            renderCart();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        metodeSelect.addEventListener('change', () => {
            if (metodeSelect.value === 'cash') {
                cashInputGroup.style.display = 'block';
            } else {
                cashInputGroup.style.display = 'none';
            }
            updateTotals();
        });

        bayarInput.addEventListener('input', () => {
            updateTotals();
        });

        idPelangganSelect.addEventListener('change', syncHiddenFields);

        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', () => addToCart(button));
        });

        // Clear cart setelah checkout
        document.getElementById('checkout-form').addEventListener('submit', function() {
            // Clear cart setelah submit
            setTimeout(function() {
                cart.length = 0;
                renderCart();
                // Reset form fields
                document.getElementById('id_pelanggan').value = '';
                document.getElementById('metode_pembayaran').value = 'qris';
                document.getElementById('bayar').value = '0';
                document.getElementById('cash-input').style.display = 'none';
                updateTotals();
            }, 1000);
        });

        renderCart();
    </script>
@endsection
