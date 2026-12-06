<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('produk_toko') && !Schema::hasColumn('produk_toko', 'gambar')) {
            Schema::table('produk_toko', function (Blueprint $table) {
                $table->string('gambar')->nullable()->after('produk_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('produk_toko') && Schema::hasColumn('produk_toko', 'gambar')) {
            Schema::table('produk_toko', function (Blueprint $table) {
                $table->dropColumn('gambar');
            });
        }
    }
};
