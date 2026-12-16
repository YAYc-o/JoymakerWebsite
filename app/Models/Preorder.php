<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Preorder extends Model
{
    protected $fillable = [
        'kode_preorder',
        'pelanggan_user_id',
        'penjual_user_id',
        'pabrik_user_id',
        'jenis_bahan',
        'warna',
        'ukuran',
        'deskripsi',
        'jumlah',
        'total_harga',
        'diskon',
        'dp',
        'status',
        'catatan_penjual',
        'catatan_pabrik',
        'bukti_dp',
        'bukti_pelunasan',
        'dp_dibayar_at',
        'dp_diverifikasi_at',
        'diterima_pelanggan_at',
    ];

    protected function casts(): array
    {
        return [
            'dp_dibayar_at' => 'datetime',
            'dp_diverifikasi_at' => 'datetime',
            'diterima_pelanggan_at' => 'datetime',
        ];
    }

    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'pelanggan_user_id');
    }

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_user_id');
    }

    public function pabrik()
    {
        return $this->belongsTo(User::class, 'pabrik_user_id');
    }
}
