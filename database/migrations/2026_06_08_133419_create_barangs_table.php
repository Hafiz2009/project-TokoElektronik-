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
    Schema::create('barangs', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel tipe_produks
        $table->foreignId('tipe_produk_id')->constrained('tipe_produks')->onDelete('cascade');
        $table->string('nama_barang');
        $table->integer('harga');
        $table->integer('stok');
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
