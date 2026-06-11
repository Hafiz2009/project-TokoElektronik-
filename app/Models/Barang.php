<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = ['tipe_produk_id', 'nama_barang', 'harga', 'stok', 'deskripsi', 'gambar'];

    // Barang dimiliki oleh satu tipe produk
    public function tipeProduk()
    {
        return $this->belongsTo(TipeProduk::class);
    }

    // Barang bisa ada di banyak detail transaksi
    public function transaksiDetails()
    {
        return $this->hasMany(TransaksiDetail::class);
    }

    // Barang bisa memiliki banyak gambar gallery
    public function galleries()
    {
        return $this->hasMany(BarangGallery::class);
    }
}
