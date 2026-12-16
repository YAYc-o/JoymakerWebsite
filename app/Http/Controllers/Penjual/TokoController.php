<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\ProdukToko;
use App\Models\StokPenjual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TokoController extends Controller
{
    public function index()
    {
        $products = ProdukToko::with(['produk.variasi.stokPenjual'])
            ->where('penjual_user_id', auth()->id())
            ->latest()
            ->get();

        return view('penjual.toko.index', compact('products'));
    }

    public function update(Request $request, ProdukToko $produkToko)
    {
        abort_unless((int) $produkToko->penjual_user_id === (int) auth()->id(), 403);

        $data = $request->validate([
            'harga_jual' => ['required', 'integer', 'min:1'],
            'aktif' => ['required', 'boolean'],
            'warna_tampil' => ['required', 'array', 'min:1'],
            'warna_tampil.*' => ['string', 'max:60'],
            'ukuran_tampil' => ['required', 'array', 'min:1'],
            'ukuran_tampil.*' => ['string', 'max:15'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $ownedVariants = $produkToko->produk->variasi()->whereHas('stokPenjual', function ($query) {
            $query->where('penjual_user_id', auth()->id())->where('stok', '>', 0);
        })->get();
        $allowedColors = $ownedVariants->pluck('warna')->unique()->values()->all();
        $allowedSizes = $ownedVariants->pluck('ukuran')->unique()->values()->all();
        $data['warna_tampil'] = array_values(array_intersect($data['warna_tampil'], $allowedColors));
        $data['ukuran_tampil'] = array_values(array_intersect($data['ukuran_tampil'], $allowedSizes));
        if (!$data['warna_tampil'] || !$data['ukuran_tampil']) {
            return back()->withErrors(['variasi' => 'Pilih minimal satu warna dan satu ukuran yang ingin ditampilkan.'])->withInput();
        }

        if ($request->hasFile('gambar')) {
            $newImage = $request->file('gambar')->store('produk-penjual', 'public');

            if ($produkToko->gambar) {
                Storage::disk('public')->delete($produkToko->gambar);
            }

            $data['gambar'] = $newImage;
        } else {
            unset($data['gambar']);
        }

        $produkToko->update($data);

        return back()->with('success', 'Pengaturan produk toko berhasil diperbarui.');
    }

    public function destroyStock(StokPenjual $stock)
    {
        abort_unless((int) $stock->penjual_user_id === (int) auth()->id(), 403);
        $stock->delete();

        return back()->with('success', 'Stok variasi berhasil dihapus dari toko Anda.');
    }
}
