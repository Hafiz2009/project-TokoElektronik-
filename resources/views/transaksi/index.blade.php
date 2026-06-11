<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark">📊 Riwayat Transaksi</h2>
                <p class="text-muted">Kelola semua transaksi penjualan elektronik</p>
            </div>
            <div>
                <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary rounded-pill">📦 Manajemen Barang</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($transaksis->count() > 0)
            <div class="table-responsive bg-white rounded-4 shadow-sm overflow-hidden">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">No Nota</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Jumlah Item</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                            <th class="pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksis as $t)
                            <tr>
                                <td class="ps-4 fw-bold text-info">TRX-{{ str_pad($t->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <strong>{{ $t->nama_pelanggan }}</strong><br>
                                    <small class="text-muted">{{ $t->no_hp }}</small>
                                </td>
                                <td>
                                    {{ $t->tanggal_transaksi->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $t->transaksiDetails->count() }} item</span>
                                </td>
                                <td class="fw-bold text-danger">
                                    Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($t->status == 'pending')
                                        <span class="badge bg-warning text-dark">⏳ PENDING</span>
                                    @elseif($t->status == 'lunas')
                                        <span class="badge bg-success">✓ LUNAS</span>
                                    @else
                                        <span class="badge bg-danger">✕ BATAL</span>
                                    @endif
                                </td>
                                <td class="pe-4">
                                    <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-sm btn-info rounded-2 text-white">
                                        👁️ Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info rounded-4 text-center py-5" role="alert">
                <h5 class="mb-2">Belum ada transaksi</h5>
                <p class="text-muted mb-0">Mulai dengan menambahkan barang baru atau menunggu pesanan dari pelanggan.</p>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>