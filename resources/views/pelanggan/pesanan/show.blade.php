@extends('layouts.AppDashboard')

@section('title', 'Detail Pesanan - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page customer-orders">
    <a href="{{ route('pelanggan.pesanan.index') }}" class="text-dark text-decoration-none">← Kembali ke pesanan</a>
    <div class="d-flex justify-content-between align-items-center mt-3 mb-4"><div><h1 class="display-6 fw-light">{{ $pesanan->nomor_pesanan }}</h1><p class="text-secondary mb-0">{{ $pesanan->created_at->format('d F Y H:i') }}</p></div><span class="order-status">{{ ucfirst($pesanan->status) }}</span></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="order-info-card mb-4"><h5>Pengiriman</h5><div>{{ $pesanan->nama_penerima }} · {{ $pesanan->telepon_penerima }}</div><div>{{ $pesanan->alamat_pengiriman }}</div><div class="small text-secondary mt-2">Pembayaran: {{ $pesanan->metode_pembayaran === 'cod' ? 'COD' : 'Transfer Manual' }}</div>
        <div class="small mt-2">Status: <strong>{{ ['pending'=>'Menunggu Diproses','menunggu_pembayaran'=>'Menunggu Pembayaran','menunggu_verifikasi'=>'Menunggu Verifikasi Pembayaran','pembayaran_ditolak'=>'Bukti Pembayaran Ditolak','diproses'=>'Diproses','dikirim'=>'Dikirim','selesai'=>'Selesai','batal'=>'Dibatalkan'][$pesanan->status] ?? ucfirst($pesanan->status) }}</strong></div></div>
    @if($pesanan->metode_pembayaran === 'transfer_manual')
        <div class="order-info-card mb-4">
            <h5>Pembayaran Transfer</h5>
            @if($pesanan->bukti_transfer)
                <p class="small text-secondary">Bukti transfer yang sudah dikirim:</p>
                <a href="{{ asset('storage/' . $pesanan->bukti_transfer) }}" target="_blank"><img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}" alt="Bukti transfer" style="max-width:220px;max-height:220px;object-fit:contain;border:1px solid #ddd;border-radius:8px"></a>
            @endif
            @if(in_array($pesanan->status, ['menunggu_pembayaran', 'pembayaran_ditolak']))
                @if($pesanan->status === 'pembayaran_ditolak')<div class="alert alert-warning">Bukti sebelumnya ditolak. Silakan unggah ulang bukti transfer yang benar.</div>@else<p>Silakan transfer sebesar <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>, lalu unggah bukti pembayaran.</p>@endif
                <form action="{{ route('pelanggan.pesanan.bukti-transfer', $pesanan) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label">Upload bukti transfer (JPG, PNG, WEBP, maksimal 5 MB)</label>
                    <input type="file" name="bukti_transfer" class="form-control mb-3" accept="image/jpeg,image/png,image/webp" required>
                    <button class="btn btn-dark">Kirim Bukti Pembayaran</button>
                </form>
            @elseif($pesanan->status === 'menunggu_verifikasi')
                <div class="alert alert-info mb-0">Bukti transfer sudah dikirim. Menunggu pemeriksaan penjual.</div>
            @endif
        </div>
    @endif
    <div class="table-responsive customer-orders-table"><table class="table align-middle mb-0"><thead><tr><th>Produk</th><th>Variasi</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
        @foreach($pesanan->items as $item)
            <tr><td>{{ $item->nama_produk_saat_transaksi }}</td><td>{{ $item->warna_saat_transaksi }} / {{ $item->ukuran_saat_transaksi }}</td><td>{{ $item->jumlah }}</td><td>Rp {{ number_format($item->harga_jual_saat_transaksi, 0, ',', '.') }}</td><td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>
        @endforeach
    </tbody><tfoot>
        @if($pesanan->diskon > 0)<tr><th colspan="4" class="text-end">Diskon 10%</th><th class="text-success">- Rp {{ number_format($pesanan->diskon, 0, ',', '.') }}</th></tr>@endif
        <tr><th colspan="4" class="text-end">Total</th><th>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th></tr>
    </tfoot></table></div>
</section>
@endsection
