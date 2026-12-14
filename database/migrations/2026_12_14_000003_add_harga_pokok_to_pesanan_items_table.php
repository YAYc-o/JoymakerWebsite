<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pesanan_items', 'harga_pokok_saat_transaksi')) {
            Schema::table('pesanan_items', function (Blueprint $table) {
                $table->unsignedBigInteger('harga_pokok_saat_transaksi')->nullable()->after('harga_modal_saat_transaksi');
            });

            DB::table('pesanan_items')
                ->join('produk', 'pesanan_items.produk_id', '=', 'produk.produk_id')
                ->whereNull('pesanan_items.harga_pokok_saat_transaksi')
                ->update(['pesanan_items.harga_pokok_saat_transaksi' => DB::raw('produk.harga_modal')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pesanan_items', 'harga_pokok_saat_transaksi')) {
            Schema::table('pesanan_items', function (Blueprint $table) {
                $table->dropColumn('harga_pokok_saat_transaksi');
            });
        }
    }
};
