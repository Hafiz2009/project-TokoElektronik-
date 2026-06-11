<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('transaksi_details', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel transaksis induk
        $table->foreignId('transaksi_id')->constrained('transaksis')->onDelete('cascade');
        // Menghubungkan ke tabel barangs yang dibeli
        $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
        $table->integer('jumlah');
        $table->integer('harga_satuan');
        $table->integer('subtotal');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_details');
    }
};
