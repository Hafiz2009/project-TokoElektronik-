<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - ElectroMart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark sticky-top shadow-sm py-3">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold fs-4 text-info" href="{{ url('/') }}">⚡ ElectroMart</a>
            <div class="d-flex gap-2">
                <a href="{{ url('/') }}" class="btn btn-outline-info rounded-pill px-3">← Kembali ke Katalog</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5" style="max-width: 1000px;">
        <h2 class="fw-bold text-dark mb-4">🛒 Keranjang Belanja Saya</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @php
            $cart = session()->get('cart', []);
            $totalHarga = 0;
        @endphp

        @if(count($cart) > 0)
            <div class="row">
                <!-- Daftar Barang di Keranjang -->
                <div class="col-md-8">
                    <div class="bg-white p-4 rounded-4 shadow-sm border mb-4">
                        <h5 class="fw-bold text-dark mb-3">Daftar Barang ({{ count($cart) }} item)</h5>
                        <hr>

                        @foreach($cart as $id => $item)
                            @php
                                $subtotal = $item['harga'] * $item['quantity'];
                                $totalHarga += $subtotal;
                            @endphp
                            <div class="d-flex gap-3 mb-4 pb-4 border-bottom">
                                <!-- Gambar -->
                                @if($item['gambar'] && file_exists(public_path('img/' . $item['gambar'])))
                                    <img src="{{ asset('img/' . $item['gambar']) }}" class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center text-white" style="width: 100px; height: 100px;">
                                        📦
                                    </div>
                                @endif

                                <!-- Info Barang -->
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-2">{{ $item['nama_barang'] }}</h6>
                                    <p class="text-muted small mb-2">
                                        Harga: <span class="fw-semibold text-dark">Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                                    </p>

                                    <!-- Quantity -->
                                    <div class="d-flex align-items-center gap-2">
                                        <label class="small fw-semibold text-muted">Qty:</label>
                                        <form action="{{ route('transaksi.updateQuantity', $id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <div class="input-group" style="width: 120px;">
                                                <button class="btn btn-outline-secondary btn-sm" type="submit" name="action" value="decrease">−</button>
                                                <input type="number" class="form-control text-center fw-bold" value="{{ $item['quantity'] }}" readonly>
                                                <button class="btn btn-outline-secondary btn-sm" type="submit" name="action" value="increase">+</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Subtotal & Hapus -->
                                <div class="text-end">
                                    <p class="fw-bold text-danger mb-2">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                                    <form action="{{ route('transaksi.removeFromCart', $id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">🗑️ Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Ringkasan & Checkout -->
                <div class="col-md-4">
                    <div class="bg-white p-4 rounded-4 shadow-sm border sticky-top" style="top: 20px;">
                        <h5 class="fw-bold text-dark mb-3">💰 Ringkasan Pesanan</h5>
                        <hr>

                        <div class="mb-3">
                            <p class="text-muted small mb-1">Total Barang:</p>
                            <p class="fw-bold text-dark fs-6">{{ count($cart) }} item</p>
                        </div>

                        <div class="mb-4 pb-3 border-bottom">
                            <p class="text-muted small mb-1">Total Harga:</p>
                            <p class="fw-bold text-danger fs-5">Rp {{ number_format($totalHarga, 0, ',', '.') }}</p>
                        </div>

                        <a href="{{ route('transaksi.create') }}" class="btn btn-success w-100 rounded-3 fw-bold mb-2">
                            ✅ Lanjut ke Checkout
                        </a>

                        <form action="{{ route('transaksi.clearCart') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100 rounded-3 fw-semibold" onclick="return confirm('Kosongkan keranjang?')">
                                🗑️ Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <!-- Keranjang Kosong -->
            <div class="bg-white p-5 rounded-4 shadow-sm border text-center">
                <div style="font-size: 60px; margin-bottom: 20px;">🛒</div>
                <h4 class="fw-bold text-dark mb-2">Keranjang Anda Kosong</h4>
                <p class="text-muted mb-4">Belum ada barang yang ditambahkan ke keranjang. Mulai belanja sekarang!</p>
                <a href="{{ url('/') }}" class="btn btn-info text-white rounded-pill px-4 fw-bold">
                    🛍️ Belanja Sekarang
                </a>
            </div>
        @endif

        <div class="mt-4 text-center">
            <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill px-4">
                ← Kembali ke Katalog Utama
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
