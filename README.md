1. Fitur Utama Halaman User (Pembeli)
Halaman depan aplikasi ini fokus pada kenyamanan pembeli untuk mencari dan memesan barang secara instan tanpa perlu melewati proses login yang rumit.

Katalog Produk Dinamis: Menampilkan semua produk elektronik yang aktif di gudang database secara real-time. Dilengkapi dengan informasi nama produk, kategori/tipe, harga, deskripsi, gambar produk, dan sisa stok.

Sistem Pencarian Cepat: Pembeli dapat menyaring produk berdasarkan kata kunci tertentu (seperti merk atau jenis barang) melalui kolom pencarian di navbar.

Keranjang Belanja (Session Cart): Pembeli bisa menampung barang-barang pilihan mereka terlebih dahulu sebelum lanjut ke pembayaran.

Formulir Pembelian Langsung: Pembeli cukup mengisi Nama, Alamat Pengiriman, dan Nomor HP untuk melakukan pemesanan.

2. Fitur Utama Halaman Admin (Pengelola Toko)
Halaman ini adalah dapur pacu aplikasi (Dashboard Admin) yang berfungsi untuk mengelola data operasional toko dengan sistem CRUD (Create, Read, Update, Delete).

Tambah Produk Baru: Admin dapat menginput nama barang, harga, tipe produk, deskripsi, serta mengunggah file foto produk langsung dari penyimpanan lokal komputer ke dalam folder project.

Manajemen Stok Otomatis: Setiap kali pembeli menyelesaikan transaksi di halaman depan, sistem backend akan otomatis memotong jumlah stok barang di database gudang secara real-time.

Update & Hapus Data: Admin memiliki kontrol penuh untuk memperbarui informasi produk (misal jika ada perubahan harga) atau menghapus produk yang sudah tidak dijual lagi.

3. Struktur Database & Hubungan Data (Arsitektur Tabel)
Project kamu memiliki beberapa tabel utama di database toko_elektornik yang saling terhubung:

Tabel barangs: Menyimpan data master produk seperti nama_barang, harga, stok, gambar, dan tipe_produk_id.

Tabel tipe_produks: Menyimpan kategori produk (contoh: Laptop & PC, Smartphone, Televisi & Audio). Tabel ini berelasi dengan tabel barang (One-to-Many).

Tabel transaksis: Mencatat histori penjualan. Kolom yang disimpan meliputi nama_pelanggan, alamat, no_hp, barang_id, jumlah, total_harga, dan tanggal_transaksi.

4. Alur Kerja Aplikasi (Workflow)
Admin masuk ke Dashboard, menginput produk baru beserta gambarnya. Data masuk ke MySQL dan gambar fisik tersimpan di folder aplikasi.

User/Pembeli membuka website, melihat produk di katalog, atau mencari barang tertentu.

Pembeli menekan tombol Beli, memasukkan barang ke keranjang belanja, dan diarahkan ke Form Pembelian.

Setelah pembeli mengisi data pengiriman dan menekan Konfirmasi Bayar, data pesanan dikirim ke Controller menggunakan metode POST.

Sistem menyimpan riwayat ke tabel transaksis, otomatis mengurangi jumlah stok di tabel barangs, mengosongkan kembali keranjang belanja, dan menampilkan notifikasi sukses.