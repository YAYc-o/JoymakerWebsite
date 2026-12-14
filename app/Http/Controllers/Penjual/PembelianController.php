<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Penjual;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\PesananItems;
use App\Models\ProdukToko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $products = Produk::with('variasi')
            ->whereHas('variasi', fn ($query) => $query->where('stok', '>', 0))
            ->where(function ($query) {
                $query->whereNull('pabrik_user_id')->orWhere('pabrik_user_id', '!=', auth()->id());
            })
            ->when($request->filled('search'), fn ($query) => $query->where('nama', 'like', '%' . $request->search . '%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('penjual.pabrik.index', compact('products'));
    }

    public function create(Produk $produk)
    {
        $this->authorizeSourceProduct($produk);
        $produk->load('variasi');

        return view('penjual.pabrik.create', compact('produk'));
    }

    public function store(Request $request, Produk $produk)
    {
        $this->authorizeSourceProduct($produk);

        $data = $request->validate([
            'variasi_id' => ['required', 'exists:produk_variasi,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($produk, $data) {
            $variation = $produk->variasi()->lockForUpdate()->findOrFail($data['variasi_id']);
            abort_if($variation->stok < $data['jumlah'], 422, 'Stok Pabrik tidak mencukupi.');

            $variation->decrement('stok', $data['jumlah']);
            $produk->refresh();
            $produk->update(['stok' => $produk->variasi()->sum('stok')]);

            $sellerProfile = Penjual::firstOrCreate(
                ['user_id' => auth()->id()],
                [
                    'nama_toko' => auth()->user()->name,
                    'nama_penjual' => auth()->user()->name,
                    'noHp' => auth()->user()->phone ?: '-',
                    'alamat' => auth()->user()->address ?: '-',
                    'domisili' => auth()->user()->city ?: '-',
                    'tanggal_bergabung' => today(),
                ]
            );

            $order = Pesanan::create([
                'penjual_id' => $sellerProfile->penjual_id,
                'jenis_pesanan' => 'ambil_stok',
                'status' => 'pending',
                'catatan' => $data['catatan'] ?? null,
            ]);

            PesananItems::create([
                'pesanan_id' => $order->pesanan_id,
                'produk_id' => $produk->produk_id,
                'variasi_id' => $variation->id,
                'jumlah' => $data['jumlah'],
                'harga_modal_saat_transaksi' => $produk->harga_jual,
                'harga_pokok_saat_transaksi' => $produk->harga_modal,
                'harga_jual_saat_transaksi' => $produk->harga_jual,
                'warna_saat_transaksi' => $variation->warna,
                'ukuran_saat_transaksi' => $variation->ukuran,
            ]);

            ProdukToko::firstOrCreate(
                ['penjual_user_id' => auth()->id(), 'produk_id' => $produk->produk_id],
                ['harga_jual' => (int) ceil($produk->harga_jual * 1.3), 'aktif' => true]
            );
        });

        return redirect()->route('penjual.pembelian.index')->with('success', 'Pesanan stok berhasil dikirim ke Pabrik dan menunggu diproses.');
    }

    public function riwayat()
    {
        $profile = Penjual::where('user_id', auth()->id())->first();
        $orders = $profile
            ? Pesanan::with(['items.produk', 'items.variasi'])->where('penjual_id', $profile->penjual_id)->latest()->paginate(12)
            : Pesanan::whereRaw('1 = 0')->paginate(12);

        return view('penjual.pabrik.riwayat', compact('orders'));
    }

    public function show(string $pesanan)
    {
        $profile = Penjual::where('user_id', auth()->id())->first();
        abort_unless($profile, 404);

        $order = Pesanan::with(['items.produk', 'items.variasi'])
            ->where('pesanan_id', $pesanan)
            ->where('penjual_id', $profile->penjual_id)
            ->firstOrFail();

        return view('penjual.pabrik.show', compact('order'));
    }

    private function authorizeSourceProduct(Produk $produk): void
    {
        abort_unless($produk->pabrik_user_id === null || (int) $produk->pabrik_user_id !== (int) auth()->id(), 403);
    }
}
