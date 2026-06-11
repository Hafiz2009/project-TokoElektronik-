<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('nama_pelanggan')->after('user_id');
            $table->text('alamat')->after('nama_pelanggan');
            $table->string('no_hp')->after('alamat');
            $table->timestamp('tanggal_transaksi')->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn(['nama_pelanggan', 'alamat', 'no_hp']);
        });
    }
};
