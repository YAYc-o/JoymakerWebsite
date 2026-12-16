<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukToko extends Model
{
    protected $table = 'produk_toko';

    protected $fillable = [
        'penjual_user_id',
        'produk_id',
        'gambar',
        'harga_jual',
        'aktif',
        'warna_tampil',
        'ukuran_tampil',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'warna_tampil' => 'array',
        'ukuran_tampil' => 'array',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_user_id');
    }
}
