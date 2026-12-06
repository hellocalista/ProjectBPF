<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pesanan_pelanggan')) {
            Schema::create('pesanan_pelanggan', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_pesanan')->unique();
                $table->foreignId('pelanggan_user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('penjual_user_id')->constrained('users')->cascadeOnDelete();
                $table->string('nama_penerima');
                $table->string('telepon_penerima', 30);
                $table->text('alamat_pengiriman');
                $table->string('metode_pembayaran', 30)->default('cod');
                $table->string('status', 30)->default('pending');
                $table->unsignedBigInteger('total_harga')->default(0);
                $table->text('catatan')->nullable();
                $table->timestamps();
                $table->index(['pelanggan_user_id', 'created_at']);
                $table->index(['penjual_user_id', 'status']);
            });
        }

        if (!Schema::hasTable('pesanan_pelanggan_items')) {
            Schema::create('pesanan_pelanggan_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pesanan_pelanggan_id')->constrained('pesanan_pelanggan')->cascadeOnDelete();
                $table->unsignedInteger('produk_id');
                $table->foreign('produk_id')->references('produk_id')->on('produk')->restrictOnDelete();
                $table->foreignId('variasi_id')->nullable()->constrained('produk_variasi')->nullOnDelete();
                $table->string('nama_produk_saat_transaksi');
                $table->string('warna_saat_transaksi', 60);
                $table->string('ukuran_saat_transaksi', 15);
                $table->unsignedInteger('jumlah');
                $table->unsignedBigInteger('harga_jual_saat_transaksi');
                $table->unsignedBigInteger('harga_modal_saat_transaksi');
                $table->unsignedBigInteger('subtotal');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_pelanggan_items');
        Schema::dropIfExists('pesanan_pelanggan');
    }
};
