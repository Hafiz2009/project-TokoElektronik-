<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ElectroMart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container-fluid px-4 mt-5">
        
        <div class="mb-4">
            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                ⬅️ Kembali ke Katalog Utama
            </a>
        </div>

        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs mb-4 border-bottom-2" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold" id="stok-tab" data-bs-toggle="tab" data-bs-target="#stok" type="button" role="tab">
                    📦 Kelola Stok Barang
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="transaksi-tab" data-bs-toggle="tab" data-bs-target="#transaksi" type="button" role="tab">
                    📊 Riwayat Transaksi
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="adminTabContent">
            
            <!-- TAB 1: KELOLA STOK BARANG -->
            <div class="tab-pane fade show active" id="stok" role="tabpanel">
                <div class="bg-white p-4 rounded-3 shadow-sm border">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="fw-bold text-dark m-0">Kelola Stok Barang Elektronik</h2>
                            <p class="text-muted small m-0">Tambah, edit, atau hapus barang dari gudang.</p>
                        </div>
                        <a href="{{ route('barang.create') }}" class="btn btn-success rounded-pill px-4 fw-semibold">
                            ➕ Tambah Barang Baru
                        </a>
                    </div>

                    <hr>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col" style="width: 5%">No</th>
                                    <th scope="col" style="width: 15%">Gambar</th>
                                    <th scope="col">Nama Barang</th>
                                    <th scope="col" style="width: 15%">Kategori</th>
                                    <th scope="col" style="width: 15%">Harga</th>
                                    <th scope="col" style="width: 10%">Stok</th>
                                    <th scope="col" style="width: 15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($barangs as $index => $b)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if($b->gambar && file_exists(public_path('img/' . $b->gambar)))
                                            <img src="{{ asset('img/' . $b->gambar) }}" class="img-thumbnail" style="max-height: 60px; width: 60px; object-fit: cover;">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=100" class="img-thumbnail" style="max-height: 60px; width: 60px; object-fit: cover;">
                                        @endif
                                    </td>
                                    <td class="fw-bold">{{ $b->nama_barang }}</td>
                                    <td><span class="badge bg-secondary">{{ $b->tipeProduk->nama_tipe ?? 'Elektronik' }}</span></td>
                                    <td class="text-danger fw-semibold">Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="{{ $b->stok < 5 ? 'text-danger fw-bold' : 'text-success' }}">
                                            {{ $b->stok }} Unit
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-sm btn-warning fw-semibold px-3 rounded-pill text-dark">Edit</a>
                                            <form action="{{ route('barang.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger fw-semibold px-3 rounded-pill">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data barang elektronik di gudang.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 border-top pt-3 text-end">
                        <a href="{{ url('/') }}" class="btn btn-secondary rounded-pill px-4">
                            Kembali Ke Depan
                        </a>
                    </div>

                </div>
            </div>

            <!-- TAB 2: RIWAYAT TRANSAKSI -->
            <div class="tab-pane fade" id="transaksi" role="tabpanel">
                <div class="bg-white p-4 rounded-3 shadow-sm border">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="fw-bold text-dark m-0">Riwayat Transaksi Penjualan</h2>
                            <p class="text-muted small m-0">Kelola semua transaksi penjualan elektronik.</p>
                        </div>
                    </div>

                    <hr>

                    @if(isset($transaksis) && $transaksis->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No Nota</th>
                                        <th>Pelanggan</th>
                                        <th>Tanggal Pesan</th>
                                        <th>Jumlah Item</th>
                                        <th>Total Harga</th>
                                        <th>Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksis as $t)
                                    <tr>
                                        <td class="fw-bold text-info">TRX-{{ str_pad($t->id, 5, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            <strong>{{ $t->nama_pelanggan }}</strong><br>
                                            <small class="text-muted">{{ $t->no_hp }}</small>
                                        </td>
                                        <td>
                                            {{ $t->tanggal_transaksi->format('d/m/Y') }}<br>
                                            <small class="text-muted">{{ $t->tanggal_transaksi->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $t->transaksiDetails->count() }} item</span>
                                        </td>
                                        <td class="fw-bold text-danger">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if($t->status == 'pending')
                                                <span class="badge bg-warning text-dark">⏳ PENDING</span>
                                            @elseif($t->status == 'lunas')
                                                <span class="badge bg-success">✓ LUNAS</span>
                                            @else
                                                <span class="badge bg-danger">✕ BATAL</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-sm btn-info text-white rounded-2 fw-semibold">
                                                👁️ Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info rounded-3 text-center py-5">
                            <h5 class="mb-2">Belum ada transaksi</h5>
                            <p class="text-muted mb-0">Menunggu pelanggan untuk melakukan pemesanan...</p>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
