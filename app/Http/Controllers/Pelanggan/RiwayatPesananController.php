<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\PesananPelanggan;

class RiwayatPesananController extends Controller
{
    public function index()
    {
        $orders = PesananPelanggan::with('items')
            ->where('pelanggan_user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pelanggan.pesanan.index', compact('orders'));
    }

    public function show(PesananPelanggan $pesanan)
    {
        abort_unless((int) $pesanan->pelanggan_user_id === (int) auth()->id(), 403);
        $pesanan->load(['items.produk', 'penjual']);

        return view('pelanggan.pesanan.show', compact('pesanan'));
    }
}
