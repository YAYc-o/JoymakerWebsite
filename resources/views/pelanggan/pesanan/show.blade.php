@extends('layouts.AppDashboard')

@section('title', 'Detail Pesanan - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page customer-orders">
    <a href="{{ route('pelanggan.pesanan.index') }}" class="text-dark text-decoration-none">← Kembali ke pesanan</a>
    <div class="d-flex justify-content-between align-items-center mt-3 mb-4"><div><h1 class="display-6 fw-light">{{ $pesanan->nomor_pesanan }}</h1><p class="text-secondary mb-0">{{ $pesanan->created_at->format('d F Y H:i') }}</p></div><span class="order-status">{{ ucfirst($pesanan->status) }}</span></div>
    <div class="order-info-card mb-4"><h5>Pengiriman</h5><div>{{ $pesanan->nama_penerima }} · {{ $pesanan->telepon_penerima }}</div><div>{{ $pesanan->alamat_pengiriman }}</div><div class="small text-secondary mt-2">Pembayaran: {{ $pesanan->metode_pembayaran === 'cod' ? 'COD' : 'Transfer Manual' }}</div></div>
    <div class="table-responsive customer-orders-table"><table class="table align-middle mb-0"><thead><tr><th>Produk</th><th>Variasi</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
        @foreach($pesanan->items as $item)
            <tr><td>{{ $item->nama_produk_saat_transaksi }}</td><td>{{ $item->warna_saat_transaksi }} / {{ $item->ukuran_saat_transaksi }}</td><td>{{ $item->jumlah }}</td><td>Rp {{ number_format($item->harga_jual_saat_transaksi, 0, ',', '.') }}</td><td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>
        @endforeach
    </tbody><tfoot><tr><th colspan="4" class="text-end">Total</th><th>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th></tr></tfoot></table></div>
</section>
@endsection
