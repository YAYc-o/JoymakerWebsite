<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pesanan_pelanggan')) {
            return;
        }

        if (!Schema::hasColumn('pesanan_pelanggan', 'diskon')) {
            Schema::table('pesanan_pelanggan', function (Blueprint $table) {
                $table->unsignedBigInteger('diskon')->default(0)->after('total_harga');
            });
        }

        if (!Schema::hasColumn('pesanan_pelanggan', 'bukti_transfer')) {
            Schema::table('pesanan_pelanggan', function (Blueprint $table) {
                $table->string('bukti_transfer')->nullable()->after('diskon');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('pesanan_pelanggan')) {
            return;
        }

        if (Schema::hasColumn('pesanan_pelanggan', 'bukti_transfer')) {
            Schema::table('pesanan_pelanggan', function (Blueprint $table) {
                $table->dropColumn('bukti_transfer');
            });
        }

        if (Schema::hasColumn('pesanan_pelanggan', 'diskon')) {
            Schema::table('pesanan_pelanggan', function (Blueprint $table) {
                $table->dropColumn('diskon');
            });
        }
    }
};
