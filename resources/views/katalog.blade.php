<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroMart - Pusat Gadget & Elektronik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light text-dark">

    <nav class="navbar navbar-dark bg-dark sticky-top shadow-sm py-3">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold fs-4 text-info" href="{{ url('/') }}">⚡ ElectroMart</a>
            
            <form action="{{ url('/') }}" method="GET" class="d-flex mx-auto" style="width: 45%;">
                <input class="form-control me-2 rounded-pill px-4" type="search" name="search" placeholder="Cari laptop, smartphone, TV..." value="{{ request('search') }}">
                <button class="btn btn-info rounded-pill px-4 fw-semibold text-white" type="submit">Cari</button>
            </form>

            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('transaksi.index') }}" class="btn btn-info text-white rounded-pill px-3 fw-semibold position-relative" style="display: inline-flex; align-items: center; justify-content: center;">
                    🛒 Keranjang
                    @if(session('cart') && count(session('cart')) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem;">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('barang.index') }}" class="btn btn-light rounded-pill px-3 fw-semibold border text-dark">
                    Dashboard Admin
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 mt-4">
        <div class="p-5 text-white rounded-4 shadow" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1468495244123-6c6c332eeece?w=1200') center/cover; min-height: 250px;">
            <h1 class="display-5 fw-bold text-white">Pusat Gadget & Elektronik Terlengkap</h1>
            <p class="lead text-light">Dapatkan penawaran harga terbaik untuk produk teknologi impianmu dengan garansi resmi.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="container-fluid px-4 mt-3">
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container-fluid px-4 mt-3">
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <div class="container-fluid px-4 mt-4 mb-5">
        <h3 class="mb-4 text-dark fw-bold border-bottom pb-2 d-flex justify-content-between align-items-center">
            <span>
                {{ request('search') ? '🔍 Hasil Pencarian: "' . request('search') . '"' : '🔥 Rekomendasi Produk Untukmu' }}
            </span>
            @if(request('search'))
                <a href="{{ url('/') }}" class="btn btn-sm btn-secondary rounded-pill px-3">🔄 Lihat Semua Produk</a>
            @endif
        </h3>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 row-cols-xl-5 g-4">
            @forelse($barangs as $b)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 bg-white">
                        
                        @if($b->gambar && file_exists(public_path('img/' . $b->gambar)))
                            <img src="{{ asset('img/' . $b->gambar) }}" class="card-img-top rounded-top-4" alt="{{ $b->nama_barang }}" style="height: 190px; object-fit: cover;">
                        @else
                            <img src="https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=500" class="card-img-top rounded-top-4" alt="Placeholder" style="height: 190px; object-fit: cover;">
                        @endif

                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge bg-info text-white rounded-pill mb-2 px-2.5 py-1 text-xs fw-semibold">
                                    {{ $b->tipeProduk->nama_tipe ?? 'Elektronik' }}
                                </span>
                                <h5 class="card-title text-dark fw-bold m-0 fs-6 text-truncate" title="{{ $b->nama_barang }}">
                                    {{ $b->nama_barang }}
                                </h5>
                                <h4 class="text-danger fw-bold fs-5 mt-1 mb-2">Rp {{ number_format($b->harga, 0, ',', '.') }}</h4>
                                <p class="card-text text-muted small text-truncate" style="max-height: 40px;">{{ $b->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3 border-top pt-2 gap-2">
                                <span class="text-muted small fw-semibold">Stok: <span class="text-success fw-bold">{{ $b->stok }} unit</span></span>
                                
                                <form action="{{ route('transaksi.addToCart') }}" method="POST" class="m-0">
                                    @csrf
                                    <input type="hidden" name="barang_id" value="{{ $b->id }}">
                                    <button type="submit" class="btn btn-sm btn-info rounded-pill px-3 text-white fw-bold shadow-sm">🛒 Keranjang</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h5 class="text-muted">Maaf, barang elektronik yang kamu cari belum tersedia.</h5>
                </div>
            @endif
        </div>
    </div>

</body>
</html>