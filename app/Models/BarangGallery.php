<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangGallery extends Model
{
    protected $table = 'barang_galleries';
    protected $fillable = ['barang_id', 'gambar'];
    public $timestamps = true;

    // Gallery banyak milik satu barang
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
