<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\PesananPelanggan;
use App\Models\ProdukToko;
use App\Models\ProdukVariasi;
use App\Models\StokPenjual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $items = $this->cartDetails();
        if (count($items) === 0) {
            return redirect()->route('pelanggan.keranjang')->withErrors(['keranjang' => 'Keranjang masih kosong atau produk sudah tidak tersedia.']);
        }

        foreach ($items as $item) {
            if ($item['stok'] < 1 || $item['jumlah'] > $item['stok']) {
                return redirect()->route('pelanggan.keranjang')->withErrors(['keranjang' => 'Jumlah produk melebihi stok yang tersedia. Periksa kembali keranjang.']);
            }
        }

        $total = collect($items)->sum('subtotal');

        return view('pelanggan.checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_penerima' => ['required', 'string', 'max:255'],
            'telepon_penerima' => ['required', 'string', 'max:30'],
            'alamat_pengiriman' => ['required', 'string', 'max:1000'],
            'metode_pembayaran' => ['required', 'in:cod,transfer_manual'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $cart = session('keranjang', []);
        if (count($cart) === 0) {
            throw ValidationException::withMessages(['keranjang' => 'Keranjang masih kosong.']);
        }

        DB::transaction(function () use ($cart, $data) {
            $groups = [];

            foreach ($cart as $row) {
                $listing = ProdukToko::with('produk')->findOrFail($row['listing_id']);
                if (!$listing->aktif) {
                    throw ValidationException::withMessages(['keranjang' => 'Salah satu produk sudah tidak tersedia.']);
                }
                $groups[$listing->penjual_user_id][] = [$row, $listing];
            }

            foreach ($groups as $sellerId => $rows) {
                $orderTotal = 0;
                $prepared = [];

                foreach ($rows as [$row, $listing]) {
                    $variation = ProdukVariasi::where('produk_id', $listing->produk_id)
                        ->lockForUpdate()
                        ->findOrFail($row['variasi_id']);
                    $stock = StokPenjual::where('penjual_user_id', $sellerId)
                        ->where('variasi_id', $variation->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$stock || $stock->stok < $row['jumlah']) {
                        throw ValidationException::withMessages(['keranjang' => 'Stok berubah atau tidak mencukupi. Periksa kembali keranjang.']);
                    }
                    $subtotal = $listing->harga_jual * $row['jumlah'];
                    $orderTotal += $subtotal;
                    $prepared[] = [$row, $listing, $variation, $stock, $subtotal];
                }

                $order = PesananPelanggan::create([
                    'nomor_pesanan' => 'JMK-' . now()->format('ymd') . '-' . Str::upper(Str::random(6)),
                    'pelanggan_user_id' => auth()->id(),
                    'penjual_user_id' => $sellerId,
                    'nama_penerima' => $data['nama_penerima'],
                    'telepon_penerima' => $data['telepon_penerima'],
                    'alamat_pengiriman' => $data['alamat_pengiriman'],
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'status' => 'pending',
                    'total_harga' => $orderTotal,
                    'catatan' => $data['catatan'] ?? null,
                ]);

                foreach ($prepared as [$row, $listing, $variation, $stock, $subtotal]) {
                    $order->items()->create([
                        'produk_id' => $listing->produk_id,
                        'variasi_id' => $variation->id,
                        'nama_produk_saat_transaksi' => $listing->produk->nama,
                        'warna_saat_transaksi' => $variation->warna,
                        'ukuran_saat_transaksi' => $variation->ukuran,
                        'jumlah' => $row['jumlah'],
                        'harga_jual_saat_transaksi' => $listing->harga_jual,
                        'harga_modal_saat_transaksi' => $stock->harga_modal,
                        'subtotal' => $subtotal,
                    ]);

                    $stock->decrement('stok', $row['jumlah']);
                }
            }
        });

        session()->forget('keranjang');

        return redirect()->route('pelanggan.pesanan.index')->with('success', 'Pesanan berhasil dibuat. Penjual akan memproses pesanan Anda.');
    }

    private function cartDetails(): array
    {
        $items = [];

        foreach (session('keranjang', []) as $row) {
            $listing = ProdukToko::with('produk')->find($row['listing_id']);
            $variation = ProdukVariasi::find($row['variasi_id']);
            if (!$listing || !$listing->aktif || !$variation || (int) $variation->produk_id !== (int) $listing->produk_id) {
                continue;
            }
            $stock = StokPenjual::where('penjual_user_id', $listing->penjual_user_id)
                ->where('variasi_id', $variation->id)
                ->first();
            $items[] = [
                'listing' => $listing,
                'variation' => $variation,
                'jumlah' => $row['jumlah'],
                'stok' => $stock?->stok ?? 0,
                'subtotal' => $listing->harga_jual * $row['jumlah'],
            ];
        }

        return $items;
    }
}
