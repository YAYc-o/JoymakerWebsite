<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preorders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_preorder')->unique();
            $table->foreignId('pelanggan_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('penjual_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pabrik_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('jenis_bahan', 120);
            $table->string('warna', 60);
            $table->string('ukuran', 20);
            $table->text('deskripsi');
            $table->unsignedInteger('jumlah');
            $table->unsignedBigInteger('total_harga')->nullable();
            $table->unsignedBigInteger('dp')->nullable();
            $table->string('status', 40)->default('diajukan');
            $table->text('catatan_penjual')->nullable();
            $table->string('bukti_dp')->nullable();
            $table->string('bukti_pelunasan')->nullable();
            $table->timestamp('dp_dibayar_at')->nullable();
            $table->timestamp('dp_diverifikasi_at')->nullable();
            $table->timestamp('diterima_pelanggan_at')->nullable();
            $table->timestamps();
            $table->index(['penjual_user_id', 'status']);
            $table->index(['pabrik_user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preorders');
    }
};
