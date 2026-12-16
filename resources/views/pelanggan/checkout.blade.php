@extends('layouts.AppDashboard')

@section('title', 'Checkout - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page customer-checkout">
    <div class="customer-page-heading"><span class="eyebrow">LANGKAH TERAKHIR</span><h1>Checkout</h1><p>Lengkapi informasi pengiriman dan pilih metode pembayaran.</p></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="customer-form-card">
                <h5 class="section-card-title">Informasi Pengiriman</h5>
                <form action="{{ route('pelanggan.checkout.store') }}" method="POST">
                    @csrf
                    <div class="mb-3"><label class="form-label">Nama Penerima</label><input name="nama_penerima" class="form-control" value="{{ old('nama_penerima', auth()->user()->name) }}" required></div>
                    <div class="mb-3"><label class="form-label">Nomor Telepon</label><input name="telepon_penerima" class="form-control" value="{{ old('telepon_penerima', auth()->user()->phone) }}" required></div>
                    <div class="mb-3"><label class="form-label">Alamat Pengiriman</label><textarea name="alamat_pengiriman" rows="4" class="form-control" required>{{ old('alamat_pengiriman', auth()->user()->address) }}</textarea></div>
                    <div class="mb-3"><label class="form-label">Metode Pembayaran</label><select name="metode_pembayaran" class="form-select" required><option value="cod">Bayar di Tempat (COD)</option><option value="transfer_manual">Transfer Manual</option></select></div>
                    <div class="mb-4"><label class="form-label">Catatan</label><textarea name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea></div>
                    <button class="btn btn-dark px-5">Konfirmasi Pesanan</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="customer-summary-card">
                <h5 class="section-card-title">Ringkasan Pembelian</h5>
                @foreach($items as $item)
                    <div class="checkout-item">
                        <div class="d-flex align-items-center gap-2">
                            @php $checkoutImage = $item['listing']->gambar ?: $item['listing']->produk->gambar; @endphp
                            <img src="{{ $checkoutImage ? asset('storage/' . $checkoutImage) : asset('images/kaos-polos-placeholder.svg') }}" alt="{{ $item['listing']->produk->nama }}" width="54" height="64" class="rounded" style="object-fit:cover">
                            <div><strong>{{ $item['listing']->produk->nama }}</strong><div class="small text-secondary">{{ $item['variation']->warna }} / {{ $item['variation']->ukuran }} × {{ $item['jumlah'] }}</div></div>
                        </div>
                        <span class="text-nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between"><span>Jumlah kaos</span><span>{{ $jumlah }} pcs</span></div>
                <div class="d-flex justify-content-between mt-2"><span>Subtotal</span><span>Rp {{ number_format($totalAwal, 0, ',', '.') }}</span></div>
                @if($diskon > 0)
                    <div class="d-flex justify-content-between mt-2 text-success"><span>Diskon grosir (10%)</span><span>- Rp {{ number_format($diskon, 0, ',', '.') }}</span></div>
                @endif
                <hr>
                <div class="d-flex justify-content-between checkout-grand-total"><span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
                <p class="small text-secondary mt-2 mb-0">Diskon 10% otomatis berlaku jika membeli minimal 12 pcs dari satu penjual.</p>
            </div>
        </div>
    </div>
</section>
@endsection
