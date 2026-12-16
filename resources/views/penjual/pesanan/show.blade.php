@extends('partials.app')

@section('title', 'Detail Pesanan Pelanggan - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="mb-4"><a href="{{ route('penjual.pesanan.index') }}" class="text-decoration-none">← Kembali ke pesanan</a><h2 class="mt-2 mb-1">{{ $pesanan->nomor_pesanan }}</h2><p class="text-secondary mb-0">Pesanan dari {{ $pesanan->pelanggan->name }}</p></div>
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card card-lg mb-4"><div class="card-header"><h5 class="mb-0">Informasi Pelanggan</h5></div><div class="card-body"><div><strong>{{ $pesanan->nama_penerima }}</strong> · {{ $pesanan->telepon_penerima }}</div><div>{{ $pesanan->alamat_pengiriman }}</div><div class="small text-secondary mt-2">Pembayaran: {{ $pesanan->metode_pembayaran === 'cod' ? 'COD' : 'Transfer Manual' }}</div>
        <div class="small mt-2">Status pesanan: <strong>{{ ['pending'=>'Menunggu Diproses','menunggu_pembayaran'=>'Menunggu Pembayaran','menunggu_verifikasi'=>'Menunggu Verifikasi Pembayaran','pembayaran_ditolak'=>'Bukti Pembayaran Ditolak'][$pesanan->status] ?? ucfirst($pesanan->status) }}</strong></div><div class="small text-secondary">Catatan: {{ $pesanan->catatan ?: '-' }}</div>
        @if($pesanan->metode_pembayaran === 'transfer_manual')
            <hr><h6>Verifikasi Pembayaran</h6>
            @if($pesanan->status === 'menunggu_pembayaran')
                <div class="alert alert-warning mb-0">Pelanggan belum membayar. Tunggu sampai pelanggan mengirim bukti transfer sebelum memproses pesanan.</div>
            @elseif($pesanan->bukti_transfer)
                <p class="mb-2">Bukti transfer pelanggan:</p>
                <a href="{{ asset('storage/' . $pesanan->bukti_transfer) }}" target="_blank"><img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}" alt="Bukti transfer pelanggan" style="max-width:260px;max-height:260px;object-fit:contain;border:1px solid #ddd;border-radius:8px"></a>
                @if($pesanan->status === 'menunggu_verifikasi')
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <form action="{{ route('penjual.pesanan.update', $pesanan) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status" value="diproses"><button class="btn btn-success">Verifikasi Pembayaran & Proses Pesanan</button></form>
                        <form action="{{ route('penjual.pesanan.update', $pesanan) }}" method="POST" onsubmit="return confirm('Tolak bukti pembayaran ini?')">@csrf @method('PATCH')<input type="hidden" name="status" value="pembayaran_ditolak"><button class="btn btn-outline-danger">Tolak Bukti</button></form>
                    </div>
                @elseif($pesanan->status === 'pembayaran_ditolak')
                    <div class="alert alert-warning mt-3 mb-0">Bukti transfer ditolak. Menunggu pelanggan mengirim ulang.</div>
                @else
                    <div class="alert alert-success mt-3 mb-0">Pembayaran telah diverifikasi.</div>
                @endif
            @endif
        @endif</div></div>
    <div class="card card-lg mb-4"><div class="card-header"><h5 class="mb-0">Rincian Produk</h5></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Produk</th><th>Variasi</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
        @foreach($pesanan->items as $item)
            <tr><td>{{ $item->nama_produk_saat_transaksi }}</td><td>{{ $item->warna_saat_transaksi }} / {{ $item->ukuran_saat_transaksi }}</td><td>{{ $item->jumlah }}</td><td>Rp {{ number_format($item->harga_jual_saat_transaksi, 0, ',', '.') }}</td><td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>
        @endforeach
    </tbody><tfoot>@if($pesanan->diskon > 0)<tr><th colspan="4" class="text-end">Diskon 10%</th><th class="text-success">- Rp {{ number_format($pesanan->diskon, 0, ',', '.') }}</th></tr>@endif<tr><th colspan="4" class="text-end">Total</th><th>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th></tr></tfoot></table></div></div>
    <div class="card card-lg"><div class="card-body"><form action="{{ route('penjual.pesanan.update', $pesanan) }}" method="POST">@csrf @method('PATCH')<div class="row g-3 align-items-end"><div class="col-md-5"><label class="form-label">Ubah Status</label><select name="status" class="form-select" required @disabled(in_array($pesanan->status, ['selesai','batal']) || ($pesanan->metode_pembayaran === 'transfer_manual' && in_array($pesanan->status, ['menunggu_pembayaran','menunggu_verifikasi','pembayaran_ditolak'])))><option value="diproses">Diproses</option><option value="dikirim">Dikirim</option><option value="selesai">Selesai</option><option value="batal">Batalkan Pesanan</option></select></div><div class="col-md-4"><button class="btn btn-primary" @disabled(in_array($pesanan->status, ['selesai','batal']))>Simpan Status</button></div></div><p class="small text-secondary mt-3 mb-0">Untuk pembayaran transfer, penjual wajib memverifikasi bukti pembayaran sebelum mengubah status menjadi diproses. Pemasukan dan keuntungan dihitung setelah status selesai. Pesanan yang dibatalkan mengembalikan stok Penjual.</p></form></div></div>
</div>
@endsection
