@extends('partials.app')

@section('title', 'Detail Pesanan Pelanggan - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="mb-4"><a href="{{ route('penjual.pesanan.index') }}" class="text-decoration-none">← Kembali ke pesanan</a><h2 class="mt-2 mb-1">{{ $pesanan->nomor_pesanan }}</h2><p class="text-secondary mb-0">Pesanan dari {{ $pesanan->pelanggan->name }}</p></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card card-lg mb-4"><div class="card-header"><h5 class="mb-0">Informasi Pelanggan</h5></div><div class="card-body"><div><strong>{{ $pesanan->nama_penerima }}</strong> · {{ $pesanan->telepon_penerima }}</div><div>{{ $pesanan->alamat_pengiriman }}</div><div class="small text-secondary mt-2">Pembayaran: {{ $pesanan->metode_pembayaran === 'cod' ? 'COD' : 'Transfer Manual' }}</div><div class="small text-secondary">Catatan: {{ $pesanan->catatan ?: '-' }}</div></div></div>
    <div class="card card-lg mb-4"><div class="card-header"><h5 class="mb-0">Rincian Produk</h5></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Produk</th><th>Variasi</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
        @foreach($pesanan->items as $item)
            <tr><td>{{ $item->nama_produk_saat_transaksi }}</td><td>{{ $item->warna_saat_transaksi }} / {{ $item->ukuran_saat_transaksi }}</td><td>{{ $item->jumlah }}</td><td>Rp {{ number_format($item->harga_jual_saat_transaksi, 0, ',', '.') }}</td><td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>
        @endforeach
    </tbody><tfoot><tr><th colspan="4" class="text-end">Total</th><th>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th></tr></tfoot></table></div></div>
    <div class="card card-lg"><div class="card-body"><form action="{{ route('penjual.pesanan.update', $pesanan) }}" method="POST">@csrf @method('PATCH')<div class="row g-3 align-items-end"><div class="col-md-5"><label class="form-label">Ubah Status</label><select name="status" class="form-select" required @disabled(in_array($pesanan->status, ['selesai','batal']))><option value="diproses">Diproses</option><option value="dikirim">Dikirim</option><option value="selesai">Selesai</option><option value="batal">Batalkan Pesanan</option></select></div><div class="col-md-4"><button class="btn btn-primary" @disabled(in_array($pesanan->status, ['selesai','batal']))>Simpan Status</button></div></div><p class="small text-secondary mt-3 mb-0">Pemasukan dan keuntungan dihitung setelah status selesai. Pesanan yang dibatalkan mengembalikan stok Penjual.</p></form></div></div>
</div>
@endsection
