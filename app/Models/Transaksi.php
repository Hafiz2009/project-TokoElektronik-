<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = ['user_id', 'nama_pelanggan', 'alamat', 'no_hp', 'tanggal_transaksi', 'total_harga', 'status'];
    
    protected $casts = [
        'tanggal_transaksi' => 'datetime',
    ];

    // Transaksi dilakukan oleh satu user/pelanggan
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Satu transaksi memiliki banyak item detail didalamnya
    public function transaksiDetails()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}
