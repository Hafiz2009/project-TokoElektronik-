<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5" style="max-width: 600px; background-color: #f8f9fa;">
    
    <div class="mb-4">
        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
            ⬅️ Kembali ke Katalog Utama
        </a>
    </div>

    <h2 class="fw-bold text-dark">Tambah Barang Elektronik</h2>
    <p class="text-muted small">Masukkan detail spesifikasi produk baru ke dalam sistem stok.</p>
    <hr>
    
    <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded-3 shadow-sm border">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Tipe Produk</label>
            <select name="tipe_produk_id" class="form-control" required>
                <option value="">-- Pilih Tipe --</option>
                @foreach($tipeProduks as $tipe)
                    <option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Asus ROG Zephyrus" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" placeholder="Masukkan nominal angka tanpa titik" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Jumlah Stok</label>
            <input type="number" name="stok" class="form-control" placeholder="0" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tulis spesifikasi singkat produk di sini..."></textarea>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold text-primary">Foto Produk Utama</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <div class="form-text text-muted">Format yang didukung: JPG, JPEG, PNG, atau WEBP (Maks. 2MB)</div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold text-success">📸 Galeri Foto Produk (Opsional)</label>
            <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
            <div class="form-text text-muted">Upload hingga 5 foto tambahan untuk galeri produk. Format: JPG, JPEG, PNG, WEBP (Maks. 2MB per foto)</div>
        </div>
        
        <div class="d-flex gap-2 border-top pt-3">
            <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">💾 Simpan ke Stok</button>
            <a href="{{ url('/') }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
        </div>
    </form>
</body>
</html>