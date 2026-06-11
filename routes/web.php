<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// TAMPILAN UTAMA: Mendukung fitur pencarian produk elektronik
Route::get('/', function (Request $request) {
    $query = Barang::with('tipeProduk');

    // Jika pengguna mengetik sesuatu di kolom pencarian
    if ($request->has('search') && $request->search != '') {
        $searchTerm = $request->search;
        $query->where(function($q) use ($searchTerm) {
            $q->where('nama_barang', 'like', '%' . $searchTerm . '%')
              ->orWhere('deskripsi', 'like', '%' . $searchTerm . '%');
        });
    }

    $barangs = $query->get();
    return view('katalog', compact('barangs'));
})->name('katalog');

// Route Resource untuk Manajemen Data (CRUD)
Route::resource('barang', BarangController::class);
Route::delete('barang/gallery/{galleryId}', [BarangController::class, 'deleteGalleryImage'])->name('barang.deleteGalleryImage');
Route::get('produk/{id}', [BarangController::class, 'show'])->name('barang.show');
Route::resource('transaksi', TransaksiController::class);

// Tambahan Route untuk fitur Kasir & Keranjang Belanja (Session)
Route::post('transaksi/add-to-cart', [TransaksiController::class, 'addToCart'])->name('transaksi.addToCart');
Route::delete('transaksi/remove-from-cart/{barangId}', [TransaksiController::class, 'removeFromCart'])->name('transaksi.removeFromCart');
Route::post('transaksi/update-quantity/{barangId}', [TransaksiController::class, 'updateQuantity'])->name('transaksi.updateQuantity');
Route::post('transaksi/clear-cart', [TransaksiController::class, 'clearCart'])->name('transaksi.clearCart');    Route::post('/transaksi/{id}/mark-as-lunas', [TransaksiController::class, 'markAsLunas'])->name('transaksi.markAsLunas');
    Route::post('/transaksi/{id}/cancel', [TransaksiController::class, 'cancelTransaction'])->name('transaksi.cancel');