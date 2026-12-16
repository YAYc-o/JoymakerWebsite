@extends('partials.app')

@section('title', 'Pesanan Khusus - Joymaker')

@section('content')
<div class="custom-container py-4 preorder-workspace">
    <a href="{{ route('penjual.preorder.index') }}" class="text-decoration-none">← Kembali ke Pengajuan Preorder</a>
    @if(session('success'))<div class="alert alert-success mt-3">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger mt-3">{{ $errors->first() }}</div>@endif
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 my-4"><div><span class="text-uppercase small text-secondary fw-semibold">Pengajuan Preorder</span><h2 class="mb-1">{{ $preorder->kode_preorder }}</h2><p class="text-secondary mb-0">Diajukan oleh {{ $preorder->pelanggan->name }} · {{ $preorder->created_at->format('d M Y, H:i') }}</p></div><span class="badge bg-dark px-3 py-2">{{ str_replace('_', ' ', ucfirst($preorder->status)) }}</span></div>
    <div class="row g-4">
        <div class="col-lg-7"><div class="card card-lg h-100"><div class="card-header"><h5 class="mb-0">Pesanan Khusus</h5></div><div class="card-body"><div class="row g-4"><div class="col-sm-6"><small class="text-secondary d-block">Jenis bahan</small><strong>{{ $preorder->jenis_bahan }}</strong></div><div class="col-sm-6"><small class="text-secondary d-block">Warna</small><strong>{{ $preorder->warna }}</strong></div><div class="col-sm-6"><small class="text-secondary d-block">Ukuran</small><strong>{{ $preorder->ukuran }}</strong></div><div class="col-sm-6"><small class="text-secondary d-block">Jumlah pesanan</small><strong>{{ number_format($preorder->jumlah) }} pcs</strong></div></div><hr><small class="text-secondary d-block mb-2">Deskripsi</small><p class="mb-0" style="white-space:pre-line">{{ $preorder->deskripsi }}</p></div></div></div>
        <div class="col-lg-5"><div class="card card-lg"><div class="card-header"><h5 class="mb-0">Tindakan Penjual</h5></div><div class="card-body">
            @if($preorder->status === 'diajukan')
                <form action="{{ route('penjual.preorder.update', $preorder) }}" method="POST">@csrf @method('PATCH')<label class="form-label">Harga sebelum diskon (Rp)</label><input type="number" name="total_harga" min="1" class="form-control mb-2" value="{{ old('total_harga') }}" placeholder="Masukkan total harga" required><small class="text-secondary d-block mb-3">Diskon grosir 10% otomatis diterapkan karena jumlah pesanan minimal 12 pcs.</small><label class="form-label">Catatan untuk pelanggan</label><textarea name="catatan_penjual" class="form-control mb-3" rows="3">{{ old('catatan_penjual') }}</textarea><button name="status" value="disetujui" class="btn btn-dark w-100 mb-2">Setujui & Berikan Harga</button><button name="status" value="ditolak" class="btn btn-outline-danger w-100" formnovalidate onclick="return confirm('Tolak pengajuan preorder ini?')">Tolak Pengajuan</button></form>
            @elseif($preorder->status === 'dp_dibayar')
                <div class="alert alert-warning">Pelanggan mengonfirmasi pembayaran DP sebesar Rp {{ number_format($preorder->dp, 0, ',', '.') }}. Periksa pembayaran sebelum meneruskan pesanan ke Pabrik.</div><form action="{{ route('penjual.preorder.update', $preorder) }}" method="POST">@csrf @method('PATCH')<textarea name="catatan_penjual" class="form-control mb-3" rows="2" placeholder="Catatan validasi (opsional)"></textarea><button name="status" value="dp_terverifikasi" class="btn btn-dark w-100">Validasi DP & Teruskan ke Pabrik</button></form>
            @elseif($preorder->status === 'dikirim_pabrik')
                <div class="alert alert-info">Pabrik telah mengirim barang. Konfirmasikan setelah barang diterima dan diperiksa.</div><form action="{{ route('penjual.preorder.update', $preorder) }}" method="POST">@csrf @method('PATCH')<button name="status" value="barang_diterima" class="btn btn-dark w-100">Konfirmasi Barang Diterima</button></form>
            @elseif($preorder->status === 'barang_diterima')
                <div class="alert alert-success">Barang sudah diterima dari Pabrik. Siapkan dan serahkan barang kepada pelanggan.</div><form action="{{ route('penjual.preorder.update', $preorder) }}" method="POST">@csrf @method('PATCH')<button name="status" value="siap_diambil" class="btn btn-dark w-100">Barang Siap Diambil Pelanggan</button></form>
            @elseif($preorder->status === 'menunggu_validasi_pelunasan')
                <div class="alert alert-warning">Pelanggan telah mengunggah bukti pelunasan. Periksa bukti sebelum menyelesaikan pesanan.</div>@if($preorder->bukti_pelunasan)<a href="{{ asset('storage/' . $preorder->bukti_pelunasan) }}" target="_blank" class="btn btn-outline-dark w-100 mb-3">Lihat Bukti Pelunasan</a>@endif<form action="{{ route('penjual.preorder.update', $preorder) }}" method="POST">@csrf @method('PATCH')<button name="status" value="selesai" class="btn btn-dark w-100">Validasi & Selesaikan Pesanan</button></form>
            @else
                <p class="text-secondary mb-0">Belum ada tindakan yang perlu dilakukan pada tahap ini.</p>
            @endif
            @if($preorder->bukti_dp)
                <div class="preorder-proof-panel mt-3">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2"><strong>Bukti Pembayaran DP</strong><span class="badge text-bg-light">{{ $preorder->dp_dibayar_at?->format('d/m/Y H:i') ?? 'Diunggah' }}</span></div>
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($preorder->bukti_dp) }}" target="_blank" rel="noopener">
                    </a>
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($preorder->bukti_dp) }}" target="_blank" rel="noopener" class="btn btn-outline-dark w-100 mt-2">Buka gambar ukuran penuh</a>
                </div>
            @endif
            @if($preorder->catatan_pabrik)<div class="preorder-note-box factory mt-3"><small>Catatan dari Pabrik</small><p class="mb-0">{{ $preorder->catatan_pabrik }}</p></div>@endif
            <p class="small text-secondary mt-2 mb-0">Komisi masuk setelah pelanggan menerima barang, membayar lunas, dan Penjual mengonfirmasi pesanan.</p><hr><div class="d-flex justify-content-between mb-2"><span class="text-secondary">Diskon grosir (10%)</span><strong>{{ $preorder->diskon ? '- Rp '.number_format($preorder->diskon, 0, ',', '.') : '-' }}</strong></div><div class="d-flex justify-content-between mb-2"><span class="text-secondary">Total setelah diskon</span><strong>{{ $preorder->total_harga ? 'Rp '.number_format($preorder->total_harga, 0, ',', '.') : 'Belum ditetapkan' }}</strong></div><div class="d-flex justify-content-between"><span class="text-secondary">DP 50%</span><strong>{{ $preorder->dp ? 'Rp '.number_format($preorder->dp, 0, ',', '.') : '-' }}</strong></div><div class="d-flex justify-content-between mt-2"><span class="text-secondary">{{ $preorder->status === 'selesai' ? 'Komisi tercatat (30%)' : 'Perkiraan komisi (30%)' }}</span><strong>Rp {{ number_format((int) floor(($preorder->total_harga ?? 0) * 0.30), 0, ',', '.') }}</strong></div>
        </div></div></div>
    </div>
</div>
@endsection
