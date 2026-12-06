<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('penjual') && !Schema::hasColumn('penjual', 'user_id')) {
            Schema::table('penjual', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            });
        }

        if (Schema::hasTable('produk')) {
            Schema::table('produk', function (Blueprint $table) {
                if (!Schema::hasColumn('produk', 'pabrik_user_id')) {
                    $table->foreignId('pabrik_user_id')->nullable()->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('produk', 'deskripsi')) {
                    $table->text('deskripsi')->nullable();
                }
                if (!Schema::hasColumn('produk', 'jenis_bahan')) {
                    $table->string('jenis_bahan', 120)->nullable();
                }
                if (!Schema::hasColumn('produk', 'gambar')) {
                    $table->string('gambar')->nullable();
                }
            });
        }

        if (!Schema::hasTable('produk_variasi')) {
            Schema::create('produk_variasi', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('produk_id');
                $table->string('warna', 60);
                $table->string('warna_hex', 12)->default('#000000');
                $table->string('ukuran', 15);
                $table->unsignedInteger('stok')->default(0);
                $table->timestamps();
                $table->foreign('produk_id')->references('produk_id')->on('produk')->cascadeOnDelete();
                $table->unique(['produk_id', 'warna', 'ukuran']);
            });

            if (Schema::hasTable('produk')) {
                $products = DB::table('produk')->get();
                foreach ($products as $product) {
                    DB::table('produk_variasi')->insertOrIgnore([
                        'produk_id' => $product->produk_id,
                        'warna' => $product->warna ?: 'Hitam',
                        'warna_hex' => $this->colorHex($product->warna ?: 'Hitam'),
                        'ukuran' => $product->ukuran ?: 'M',
                        'stok' => max(0, (int) $product->stok),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        if (!Schema::hasTable('produk_toko')) {
            Schema::create('produk_toko', function (Blueprint $table) {
                $table->id();
                $table->foreignId('penjual_user_id')->constrained('users')->cascadeOnDelete();
                $table->unsignedInteger('produk_id');
                $table->unsignedInteger('harga_jual');
                $table->boolean('aktif')->default(true);
                $table->timestamps();
                $table->foreign('produk_id')->references('produk_id')->on('produk')->cascadeOnDelete();
                $table->unique(['penjual_user_id', 'produk_id']);
            });
        }

        if (!Schema::hasTable('stok_penjual')) {
            Schema::create('stok_penjual', function (Blueprint $table) {
                $table->id();
                $table->foreignId('penjual_user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('variasi_id')->constrained('produk_variasi')->cascadeOnDelete();
                $table->unsignedInteger('stok')->default(0);
                $table->unsignedInteger('harga_modal')->default(0);
                $table->timestamps();
                $table->unique(['penjual_user_id', 'variasi_id']);
            });
        }

        if (Schema::hasTable('pesanan_items') && !Schema::hasColumn('pesanan_items', 'variasi_id')) {
            Schema::table('pesanan_items', function (Blueprint $table) {
                $table->foreignId('variasi_id')->nullable()->constrained('produk_variasi')->nullOnDelete();
                $table->string('warna_saat_transaksi', 60)->nullable();
                $table->string('ukuran_saat_transaksi', 15)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pesanan_items') && Schema::hasColumn('pesanan_items', 'variasi_id')) {
            Schema::table('pesanan_items', function (Blueprint $table) {
                $table->dropConstrainedForeignId('variasi_id');
                $table->dropColumn(['warna_saat_transaksi', 'ukuran_saat_transaksi']);
            });
        }

        if (Schema::hasTable('produk') && Schema::hasColumn('produk', 'pabrik_user_id')) {
            Schema::table('produk', function (Blueprint $table) {
                $table->dropConstrainedForeignId('pabrik_user_id');
            });
        }

        Schema::dropIfExists('stok_penjual');
        Schema::dropIfExists('produk_toko');
        Schema::dropIfExists('produk_variasi');

        if (Schema::hasTable('produk')) {
            Schema::table('produk', function (Blueprint $table) {
                foreach (['deskripsi', 'jenis_bahan', 'gambar'] as $column) {
                    if (Schema::hasColumn('produk', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('penjual') && Schema::hasColumn('penjual', 'user_id')) {
            Schema::table('penjual', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }

    private function colorHex(string $color): string
    {
        return match (strtolower($color)) {
            'putih', 'white' => '#FFFFFF',
            'navy' => '#1B2A4A',
            'maroon' => '#800000',
            'merah', 'red' => '#E53935',
            'abu-abu', 'abu', 'grey', 'gray' => '#808080',
            'hijau', 'green' => '#2E7D32',
            'cokelat', 'brown' => '#795548',
            'kuning', 'yellow' => '#FDD835',
            default => '#111111',
        };
    }
};
