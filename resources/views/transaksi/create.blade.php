<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembelian Barang - ElectroMart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5" style="max-width: 800px;">
        <div class="mb-3">
            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold text-decoration-none">
                ⬅️ Batal & Kembali Belanja
            </a>
        </div>

        <div class="row">
            <!-- Preview Keranjang -->
            <div class="col-md-7 mb-4">
                <div class="bg-white p-4 rounded-4 shadow-sm border">
                    <h4 class="fw-bold text-dark mb-3">🛒 Preview Keranjang Belanja</h4>
                    <hr>
                    
                    @if(!empty($cart))
                        <div style="max-height: 350px; overflow-y: auto;">
                            @php $totalHarga = 0; @endphp
                            @foreach($cart as $id => $item)
                                @php $subtotal = $item['harga'] * $item['quantity']; $totalHarga += $subtotal; @endphp
                                <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                                    @if($item['gambar'] && file_exists(public_path('img/' . $item['gambar'])))
                                        <img src="{{ asset('img/' . $item['gambar']) }}" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center text-white" style="width: 80px; height: 80px;">
                                            📦
                                        </div>
                                    @endif
                                    
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1">{{ $item['nama_barang'] }}</h6>
                                        <p class="text-muted small mb-1">
                                            Rp {{ number_format($item['harga'], 0, ',', '.') }} × {{ $item['quantity'] }} unit
                                        </p>
                                        <p class="fw-bold text-info mb-0">
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-top pt-3 mt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold text-dark mb-0">Total Bayar:</h5>
                                <h4 class="text-danger fw-bold mb-0">Rp {{ number_format($totalHarga, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Form Pengisian Data -->
            <div class="col-md-5">
                <div class="bg-white p-4 rounded-4 shadow-sm border">
                    <h4 class="fw-bold text-dark m-0">📋 Data Pengiriman</h4>
                    <p class="text-muted small mb-4">Lengkapi data untuk menyelesaikan pesanan.</p>
                    <hr>

                    <form action="{{ route('transaksi.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Nama Pembeli</label>
                            <input type="text" name="nama_pelanggan" class="form-control rounded-3 py-2" placeholder="Nama Anda" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Alamat Pengiriman</label>
                            <textarea name="alamat" class="form-control rounded-3 py-2" rows="3" placeholder="Alamat lengkap..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Nomor HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control rounded-3 py-2" placeholder="08123456789" required>
                        </div>

                        <div class="d-flex gap-2 border-top pt-3">
                            <button type="submit" class="btn btn-success fw-semibold rounded-pill px-4 w-100">
                                ✅ Bayar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>