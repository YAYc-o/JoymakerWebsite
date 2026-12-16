<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\PesananPelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    public function uploadBukti(Request $request, PesananPelanggan $pesanan)
    {
        abort_unless((int) $pesanan->pelanggan_user_id === (int) auth()->id(), 403);
        abort_unless($pesanan->metode_pembayaran === 'transfer_manual', 422);
        abort_unless(in_array($pesanan->status, ['menunggu_pembayaran', 'pembayaran_ditolak'], true), 422);

        $data = $request->validate([
            'bukti_transfer' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($pesanan->bukti_transfer) {
            Storage::disk('public')->delete($pesanan->bukti_transfer);
        }

        $pesanan->bukti_transfer = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
        $pesanan->status = 'menunggu_verifikasi';
        $pesanan->save();

        return back()->with('success', 'Bukti transfer berhasil dikirim. Menunggu verifikasi penjual.');
    }

    public function show(PesananPelanggan $pesanan)
    {
        abort_unless((int) $pesanan->pelanggan_user_id === (int) auth()->id(), 403);
        $pesanan->load(['items.produk', 'penjual']);

        return view('pelanggan.pesanan.show', compact('pesanan'));
    }
}
