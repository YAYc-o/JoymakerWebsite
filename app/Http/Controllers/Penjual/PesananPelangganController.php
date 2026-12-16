<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\PesananPelanggan;
use App\Models\StokPenjual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PesananPelangganController extends Controller
{
    public function index(Request $request)
    {
        $orders = PesananPelanggan::with(['pelanggan', 'items'])
            ->where('penjual_user_id', auth()->id())
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('penjual.pesanan.index', compact('orders'));
    }

    public function show(PesananPelanggan $pesanan)
    {
        abort_unless((int) $pesanan->penjual_user_id === (int) auth()->id(), 403);
        $pesanan->load(['pelanggan', 'items.produk']);

        return view('penjual.pesanan.show', compact('pesanan'));
    }

    public function update(Request $request, PesananPelanggan $pesanan)
    {
        abort_unless((int) $pesanan->penjual_user_id === (int) auth()->id(), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['diproses', 'dikirim', 'selesai', 'batal', 'pembayaran_ditolak'])],
        ]);

        if ($pesanan->metode_pembayaran === 'transfer_manual' && $data['status'] === 'diproses' && (!$pesanan->bukti_transfer || $pesanan->status !== 'menunggu_verifikasi')) {
            return back()->withErrors(['status' => 'Periksa dan verifikasi bukti transfer pelanggan terlebih dahulu.']);
        }
        if ($pesanan->metode_pembayaran === 'transfer_manual' && in_array($data['status'], ['dikirim', 'selesai'], true) && !in_array($pesanan->status, ['diproses', 'dikirim'], true)) {
            return back()->withErrors(['status' => 'Pesanan transfer harus diverifikasi dan diproses terlebih dahulu.']);
        }
        if ($pesanan->metode_pembayaran === 'transfer_manual' && $data['status'] === 'pembayaran_ditolak' && $pesanan->status !== 'menunggu_verifikasi') {
            return back()->withErrors(['status' => 'Tidak ada bukti pembayaran yang menunggu verifikasi.']);
        }

        if (in_array($pesanan->status, ['selesai', 'batal'], true)) {
            return back()->withErrors(['status' => 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.']);
        }

        DB::transaction(function () use ($pesanan, $data) {
            $order = PesananPelanggan::with('items')->whereKey($pesanan->getKey())->lockForUpdate()->firstOrFail();
            abort_if(in_array($order->status, ['selesai', 'batal'], true), 422, 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.');

            if ($data['status'] === 'batal') {
                foreach ($order->items as $item) {
                    if (!$item->variasi_id) {
                        continue;
                    }

                    $stock = StokPenjual::where('penjual_user_id', auth()->id())
                        ->where('variasi_id', $item->variasi_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$stock) {
                        $stock = new StokPenjual([
                            'penjual_user_id' => auth()->id(),
                            'variasi_id' => $item->variasi_id,
                            'stok' => 0,
                            'harga_modal' => 0,
                        ]);
                    }

                    $oldQuantity = (int) $stock->stok;
                    $returnedQuantity = (int) $item->jumlah;
                    $newQuantity = $oldQuantity + $returnedQuantity;
                    $oldValue = $oldQuantity * (int) $stock->harga_modal;
                    $returnedValue = $returnedQuantity * (int) $item->harga_modal_saat_transaksi;

                    $stock->stok = $newQuantity;
                    $stock->harga_modal = $newQuantity > 0 ? (int) round(($oldValue + $returnedValue) / $newQuantity) : (int) $item->harga_modal_saat_transaksi;
                    $stock->save();
                }
            }

            $order->status = $data['status'];
            $order->save();
        });

        return back()->with('success', 'Status pesanan pelanggan berhasil diperbarui.');
    }
}
