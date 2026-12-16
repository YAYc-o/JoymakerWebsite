<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('produk_toko')) {
            return;
        }

        Schema::table('produk_toko', function (Blueprint $table) {
            if (!Schema::hasColumn('produk_toko', 'warna_tampil')) {
                $table->json('warna_tampil')->nullable();
            }
            if (!Schema::hasColumn('produk_toko', 'ukuran_tampil')) {
                $table->json('ukuran_tampil')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('produk_toko')) {
            Schema::table('produk_toko', function (Blueprint $table) {
                if (Schema::hasColumn('produk_toko', 'warna_tampil')) {
                    $table->dropColumn('warna_tampil');
                }
                if (Schema::hasColumn('produk_toko', 'ukuran_tampil')) {
                    $table->dropColumn('ukuran_tampil');
                }
            });
        }
    }
};
