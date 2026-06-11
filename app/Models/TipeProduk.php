<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeProduk extends Model
{
    protected $fillable = ['nama_tipe'];

    // Tipe produk memiliki banyak barang
    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
