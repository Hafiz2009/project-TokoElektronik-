<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi - ElectroMart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5 mb-5">
        <div class="mb-4">
            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary rounded-pill">
                ⬅️ Kembali ke Riwayat
            </a>
        </div>

        <div class="row">
            <!-- Info Transaksi -->
            <div class="col-md-8">
                <div class="bg-white p-4 rounded-4 shadow-sm border mb-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 class="fw-bold text-dark mb-1">No. Nota: TRX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</h4>
                            <p class="text-muted small mb-0">
                                Tanggal: {{ $transaksi->tanggal_transaksi->format('d MMMM Y') }} Pukul {{ $transaksi->tanggal_transaksi->format('H:i') }}
                            </p>
                        </div>
                        <span class="badge bg-lg" style="font-size: 14px; padding: 8px 16px;">
                            @if($transaksi->status == 'pending')
                                <span class="badge bg-warning text-dark" style="font-size: 14px; padding: 8px 16px;">⏳ PENDING</span>
                            @elseif($transaksi->status == 'lunas')
                                <span class="badge bg-success" style="font-size: 14px; padding: 8px 16px;">✓ LUNAS</span>
                            @else
                                <span class="badge bg-danger" style="font-size: 14px; padding: 8px 16px;">✕ BATAL</span>
                            @endif
                        </span>
                    </div>
                    <hr>

                    <h6 class="fw-bold text-dark mb-3">👤 Data Pelanggan</h6>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <p class="text-muted small mb-1">Nama Pembeli</p>
                            <p class="fw-semibold text-dark">{{ $transaksi->nama_pelanggan }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p class="text-muted small mb-1">Nomor HP</p>
                            <p class="fw-semibold text-dark">{{ $transaksi->no_hp }}</p>
                        </div>
                        <div class="col-12 mb-0">
                            <p class="text-muted small mb-1">Alamat Pengiriman</p>
                            <p class="fw-semibold text-dark">{{ $transaksi->alamat }}</p>
                        </div>
                    </div>
                </div>

                <!-- Detail Barang -->
                <div class="bg-white p-4 rounded-4 shadow-sm border">
                    <h6 class="fw-bold text-dark mb-3">📦 Detail Barang yang Dibeli</h6>
                    <hr>
                    
                    @if($transaksi->transaksiDetails->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center" style="width: 80px;">Qty</th>
                                        <th class="text-end" style="width: 120px;">Harga</th>
                                        <th class="text-end" style="width: 120px;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksi->transaksiDetails as $detail)
                                        <tr>
                                            <td>
                                                <strong>{{ $detail->barang->nama_barang }}</strong><br>
                                                <small class="text-muted">
                                                    @if($detail->barang->tipeProduk)
                                                        {{ $detail->barang->tipeProduk->nama_tipe }}
                                                    @endif
                                                </small>
                                            </td>
                                            <td class="text-center">{{ $detail->jumlah }} unit</td>
                                            <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                            <td class="text-end fw-bold text-info">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="col-md-4">
                <div class="bg-white p-4 rounded-4 shadow-sm border sticky-top" style="top: 20px;">
                    <h6 class="fw-bold text-dark mb-3">💰 Ringkasan Pembayaran</h6>
                    <hr>
                    
                    @php
                        $subtotal = $transaksi->transaksiDetails->sum('subtotal');
                        $ongkos_kirim = 0; // Bisa diubah sesuai kebutuhan
                        $total = $subtotal + $ongkos_kirim;
                    @endphp

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal ({{ $transaksi->transaksiDetails->count() }} item)</span>
                        <span class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span class="fw-semibold">Rp {{ number_format($ongkos_kirim, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold text-dark fs-5">Total Pembayaran</span>
                        <span class="fw-bold text-danger fs-5">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                    </div>

                    @if($transaksi->status == 'pending')
                        <form action="{{ route('transaksi.markAsLunas', $transaksi->id) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 rounded-3 fw-bold">
                                ✓ Tandai Lunas
                            </button>
                        </form>
                        <form action="{{ route('transaksi.cancel', $transaksi->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100 rounded-3 fw-bold" onclick="return confirm('Apakah Anda yakin ingin membatalkan transaksi ini? Stok akan dikembalikan.')">
                                ✕ Batalkan Transaksi
                            </button>
                        </form>
                    @else
                        <div class="alert alert-info small rounded-3 mb-0">
                            <strong>Status: </strong>
                            @if($transaksi->status == 'lunas')
                                Pembayaran sudah diterima ✓
                            @else
                                Transaksi telah dibatalkan ✕
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
