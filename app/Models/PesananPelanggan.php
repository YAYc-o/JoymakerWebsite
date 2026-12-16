<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananPelanggan extends Model
{
    protected $table = 'pesanan_pelanggan';

    protected $fillable = [
        'nomor_pesanan',
        'pelanggan_user_id',
        'penjual_user_id',
        'nama_penerima',
        'telepon_penerima',
        'alamat_pengiriman',
        'metode_pembayaran',
        'status',
        'total_harga',
        'diskon',
        'bukti_transfer',
        'catatan',
    ];

    public function items()
    {
        return $this->hasMany(PesananPelangganItem::class, 'pesanan_pelanggan_id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'pelanggan_user_id');
    }

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_user_id');
    }
}
