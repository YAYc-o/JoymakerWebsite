<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pabrik\DashboardController as PabrikDashboardController;
use App\Http\Controllers\Pabrik\PesananController as PabrikPesananController;
use App\Http\Controllers\Pabrik\ProdukController as PabrikProdukController;
use App\Http\Controllers\Pabrik\PreorderController as PabrikPreorderController;
use App\Http\Controllers\Pelanggan\CheckoutController;
use App\Http\Controllers\Pelanggan\KatalogController;
use App\Http\Controllers\Pelanggan\KeranjangController;
use App\Http\Controllers\Pelanggan\RiwayatPesananController;
use App\Http\Controllers\Pelanggan\PreorderController as PelangganPreorderController;
use App\Http\Controllers\Penjual\DashboardController as PenjualDashboardController;
use App\Http\Controllers\Penjual\PembelianController;
use App\Http\Controllers\Penjual\PesananPelangganController;
use App\Http\Controllers\Penjual\TokoController;
use App\Http\Controllers\Penjual\PreorderController as PenjualPreorderController;
use App\Http\Controllers\UserController;
use App\Models\ProdukToko;
use App\Models\ProdukVariasi;
use App\Models\StokPenjual;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featuredProducts = ProdukToko::with(['produk.variasi.stokPenjual', 'penjual'])
        ->where('aktif', true)
        ->whereHas('produk.variasi', function ($query) {
            $query->whereHas('stokPenjual', function ($stock) {
                $stock->whereColumn('stok_penjual.penjual_user_id', 'produk_toko.penjual_user_id')
                    ->where('stok_penjual.stok', '>', 0);
            });
        })
        ->latest()
        ->take(8)
        ->get();

   $miniCart = [];
$miniCartCount = 0;
$miniCartTotal = 0;
$miniCartCanCheckout = true;
$cartRows = session('keranjang', []);

foreach ($cartRows as $key => $row) {
    $listing = ProdukToko::with(['produk', 'penjual'])
        ->find($row['listing_id'] ?? null);

    $variation = ProdukVariasi::find($row['variasi_id'] ?? null);

    if (
        !$listing ||
        !$listing->aktif ||
        !$variation ||
        (int) $variation->produk_id !== (int) $listing->produk_id
    ) {
        $miniCartCanCheckout = false;
        continue;
    }

    $stock = StokPenjual::where('penjual_user_id', $listing->penjual_user_id)
        ->where('variasi_id', $variation->id)
        ->value('stok') ?? 0;

    $quantity = (int) ($row['jumlah'] ?? 1);

    if ($stock < 1 || $quantity > $stock) {
        $miniCartCanCheckout = false;
    }

    $subtotal = (int) $listing->harga_jual * $quantity;

    $miniCart[] = [
        'key' => $key,
        'listing' => $listing,
        'variation' => $variation,
        'stock' => (int) $stock,
        'jumlah' => $quantity,
        'subtotal' => $subtotal,
    ];

    $miniCartCount += $quantity;
    $miniCartTotal += $subtotal;
}

if (count($miniCart) !== count($cartRows)) {
    $miniCartCanCheckout = false;
}

    foreach ($cartRows as $key => $row) {
        $listing = ProdukToko::with(['produk', 'penjual'])->find($row['listing_id'] ?? null);
        $variation = ProdukVariasi::find($row['variasi_id'] ?? null);

        if (!$listing || !$listing->aktif || !$variation || (int) $variation->produk_id !== (int) $listing->produk_id) {
            $miniCartCanCheckout = false;
            continue;
        }

        $stock = StokPenjual::where('penjual_user_id', $listing->penjual_user_id)
            ->where('variasi_id', $variation->id)
            ->value('stok') ?? 0;

        $quantity = (int) ($row['jumlah'] ?? 1);
        if ($stock < 1 || $quantity > $stock) {
            $miniCartCanCheckout = false;
        }
        $subtotal = (int) $listing->harga_jual * $quantity;
        $miniCart[] = [
            'key' => $key,
            'listing' => $listing,
            'variation' => $variation,
            'stock' => (int) $stock,
            'jumlah' => $quantity,
            'subtotal' => $subtotal,
        ];
        $miniCartCount += $quantity;
        $miniCartTotal += $subtotal;
    }

    if (count($miniCart) !== count($cartRows)) {
        $miniCartCanCheckout = false;
    }

    return view('home', compact('featuredProducts', 'miniCart', 'miniCartCount', 'miniCartTotal', 'miniCartCanCheckout'));
})->name('home');

Route::get('/katalog', [KatalogController::class, 'index'])->name('pelanggan.katalog');
Route::get('/produk/{listing}', [KatalogController::class, 'show'])->name('pelanggan.produk.show');

Route::middleware('guest')->group(function () {
    Route::get('/login/{role?}', [AuthController::class, 'showLogin'])
        ->whereIn('role', ['pelanggan', 'penjual', 'pabrik', 'admin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'role:pelanggan'])->prefix('akun')->name('pelanggan.')->group(function () {
    Route::get('/', [UserController::class, 'profile'])->name('profile');
    Route::get('/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang');
    Route::post('/keranjang/{listing}', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::patch('/keranjang/{listing}/{variation}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{listing}/{variation}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan', [RiwayatPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [RiwayatPesananController::class, 'show'])->name('pesanan.show');
    Route::get('/preorder', [PelangganPreorderController::class, 'index'])->name('preorder.index');
    Route::get('/preorder/buat', [PelangganPreorderController::class, 'create'])->name('preorder.create');
    Route::post('/preorder', [PelangganPreorderController::class, 'store'])->name('preorder.store');
    Route::get('/preorder/{preorder}', [PelangganPreorderController::class, 'show'])->name('preorder.show');
    Route::post('/preorder/{preorder}/dp', [PelangganPreorderController::class, 'payDp'])->name('preorder.dp');
    Route::post('/preorder/{preorder}/terima', [PelangganPreorderController::class, 'confirmReceived'])->name('preorder.terima');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', AdminUserController::class)->except(['show']);
});

Route::middleware(['auth', 'role:pabrik'])->prefix('pabrik')->name('pabrik.')->group(function () {
    Route::get('/', [PabrikDashboardController::class, 'index'])->name('dashboard');
    Route::resource('produk', PabrikProdukController::class)->except(['show']);
    Route::get('/pesanan', [PabrikPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}/edit', [PabrikPesananController::class, 'edit'])->name('pesanan.edit');
    Route::put('/pesanan/{pesanan}', [PabrikPesananController::class, 'update'])->name('pesanan.update');
    Route::get('/preorder', [PabrikPreorderController::class, 'index'])->name('preorder.index');
    Route::get('/preorder/{preorder}', [PabrikPreorderController::class, 'show'])->name('preorder.show');
    Route::patch('/preorder/{preorder}', [PabrikPreorderController::class, 'update'])->name('preorder.update');
});

Route::middleware(['auth', 'role:penjual'])->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/', [PenjualDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pabrik', [PembelianController::class, 'index'])->name('pembelian.index');
    Route::get('/pabrik/{produk}', [PembelianController::class, 'create'])->name('pembelian.create');
    Route::post('/pabrik/{produk}', [PembelianController::class, 'store'])->name('pembelian.store');
    Route::get('/riwayat-pembelian', [PembelianController::class, 'riwayat'])->name('pembelian.riwayat');
    Route::get('/riwayat-pembelian/{pesanan}', [PembelianController::class, 'show'])->name('pembelian.show');
    Route::get('/toko', [TokoController::class, 'index'])->name('toko.index');
    Route::patch('/toko/{produkToko}', [TokoController::class, 'update'])->name('toko.update');
    Route::get('/pesanan', [PesananPelangganController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananPelangganController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}', [PesananPelangganController::class, 'update'])->name('pesanan.update');
    Route::get('/preorder', [PenjualPreorderController::class, 'index'])->name('preorder.index');
    Route::get('/preorder/{preorder}', [PenjualPreorderController::class, 'show'])->name('preorder.show');
    Route::patch('/preorder/{preorder}', [PenjualPreorderController::class, 'update'])->name('preorder.update');
});
