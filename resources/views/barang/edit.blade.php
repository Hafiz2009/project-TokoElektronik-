<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5" style="max-width: 600px; background-color: #f8f9fa;">
    
    <div class="mb-4">
        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
            ⬅️ Kembali ke Katalog Utama
        </a>
    </div>

    <h2 class="fw-bold text-dark">Edit Data / Stok Barang</h2>
    <p class="text-muted small">Perbarui data harga, jumlah unit stok, atau foto komoditas barang.</p>
    <hr>
    
    <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded-3 shadow-sm border">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Tipe Produk</label>
            <select name="tipe_produk_id" class="form-control" required>
                @foreach($tipeProduks as $tipe)
                    <option value="{{ $tipe->id }}" {{ $barang->tipe_produk_id == $tipe->id ? 'selected' : '' }}>
                        {{ $tipe->nama_tipe }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" value="{{ $barang->harga }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Jumlah Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ $barang->stok }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ $barang->deskripsi }}</textarea>
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-bold text-warning">Ganti Foto Produk Utama</label>
            @if($barang->gambar && file_exists(public_path('img/' . $barang->gambar)))
                <div class="mb-3 p-2 border bg-light rounded d-inline-block">
                    <small class="text-muted d-block mb-1 fw-semibold">Foto aktif saat ini:</small>
                    <img src="{{ asset('img/' . $barang->gambar) }}" class="img-thumbnail" style="max-height: 120px; object-fit: cover;">
                </div>
            @endif
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <div class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah foto bawaan lama.</div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold text-success">📸 Galeri Foto Produk</label>
            
            @if($barang->galleries->count() > 0)
                <div class="row mb-3">
                    @foreach($barang->galleries as $gallery)
                        <div class="col-md-4 col-lg-3 mb-3">
                            <div class="position-relative">
                                <img src="{{ asset('img/' . $gallery->gambar) }}" class="img-thumbnail w-100" style="height: 120px; object-fit: cover;">
                                <a href="{{ route('barang.deleteGalleryImage', $gallery->id) }}" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" onclick="return confirm('Hapus gambar ini?')">✕</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
            <div class="form-text text-muted">Upload foto tambahan untuk galeri. Format: JPG, JPEG, PNG, WEBP (Maks. 2MB per foto)</div>
        </div>

        <div class="d-flex gap-2 border-top pt-3">
            <button type="submit" class="btn btn-warning rounded-pill px-4 fw-semibold text-dark">✨ Perbarui Data</button>
            <a href="{{ url('/') }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
        </div>
    </form>
</body>
</html>