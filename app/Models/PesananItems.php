<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananItems extends Model
{
    protected $table = 'pesanan_items';

    protected $fillable = [
        'pesanan_id',
        'produk_id',
        'variasi_id',
        'jumlah',
        'harga_modal_saat_transaksi',
        'harga_pokok_saat_transaksi',
        'harga_jual_saat_transaksi',
        'warna_saat_transaksi',
        'ukuran_saat_transaksi',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'pesanan_id');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }

    public function variasi()
    {
        return $this->belongsTo(ProdukVariasi::class, 'variasi_id');
    }
}
