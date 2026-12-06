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
        Schema::create('pesanan_items', function (Blueprint $table) {
            $table->id();
            $table->string('pesanan_id');
            $table->foreign('pesanan_id')->references('pesanan_id')->on('pesanan')->cascadeOnDelete();
            $table->unsignedInteger('produk_id');
            $table->foreign('produk_id')->references('produk_id')->on('produk')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->integer('harga_modal_saat_transaksi');
            $table->integer('harga_jual_saat_transaksi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan_items');
    }
};
