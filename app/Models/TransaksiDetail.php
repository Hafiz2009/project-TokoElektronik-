<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{
    protected $fillable = ['transaksi_id', 'barang_id', 'jumlah', 'harga_satuan', 'subtotal'];

    // Detail ini merujuk ke sebuah transaksi induk
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    // Detail ini merujuk ke barang yang dibeli
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
