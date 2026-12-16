<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('preorders') && !Schema::hasColumn('preorders', 'diskon')) {
            Schema::table('preorders', function (Blueprint $table) {
                $table->unsignedBigInteger('diskon')->default(0)->after('total_harga');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('preorders') && Schema::hasColumn('preorders', 'diskon')) {
            Schema::table('preorders', function (Blueprint $table) {
                $table->dropColumn('diskon');
            });
        }
    }
};
