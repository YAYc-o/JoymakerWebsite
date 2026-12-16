@extends('layouts.AppDashboard')

@section('title', 'Pesanan Khusus Saya - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page preorder-page">
    <a href="{{ route('pelanggan.preorder.index') }}" class="preorder-back">← Kembali ke Preorder Saya</a>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <div class="preorder-detail-head mt-4">
        <div>
            <span class="eyebrow">PESANAN KHUSUS SAYA</span>
            <h1>{{ $preorder->kode_preorder }}</h1>
            <p class="text-secondary mb-0">Dibuat {{ $preorder->created_at->format('d M Y, H:i') }}</p>
        </div>
        <span class="preorder-status large">{{ str_replace('_', ' ', ucfirst($preorder->status)) }}</span>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-7">
            <div class="preorder-form-card">
                <h4>Pesanan Saya</h4>
                <div class="preorder-detail-grid">
                    <div><small>Jenis bahan</small><strong>{{ $preorder->jenis_bahan }}</strong></div>
                    <div><small>Warna</small><strong>{{ $preorder->warna }}</strong></div>
                    <div><small>Ukuran</small><strong>{{ $preorder->ukuran }}</strong></div>
                    <div><small>Jumlah</small><strong>{{ number_format($preorder->jumlah) }} pcs</strong></div>
                </div>
                <div class="mt-4">
                    <small class="text-secondary">Deskripsi</small>
                    <p>{{ $preorder->deskripsi }}</p>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span>Penjual</span>
                    <strong>{{ $preorder->penjual->name }}</strong>
                </div>

                @if($preorder->catatan_penjual)
                    <div class="preorder-shared-note mt-3">
                        <small>Catatan Penjual</small>
                        <p class="mb-0">{{ $preorder->catatan_penjual }}</p>
                    </div>
                @endif

                @if($preorder->catatan_pabrik)
                    <div class="preorder-shared-note factory mt-3">
                        <small>Informasi dari Pabrik</small>
                        <p class="mb-0">{{ $preorder->catatan_pabrik }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="preorder-info-card">
                <h5>Pembayaran</h5>
                <div class="preorder-price-row">
                    <span>Diskon grosir (10%)</span>
                    <strong>{{ $preorder->diskon ? '- Rp ' . number_format($preorder->diskon, 0, ',', '.') : '-' }}</strong>
                </div>
                <div class="preorder-price-row">
                    <span>Total setelah diskon</span>
                    <strong>{{ $preorder->total_harga ? 'Rp ' . number_format($preorder->total_harga, 0, ',', '.') : 'Menunggu penawaran' }}</strong>
                </div>
                <div class="preorder-price-row">
                    <span>DP 50%</span>
                    <strong>{{ $preorder->dp ? 'Rp ' . number_format($preorder->dp, 0, ',', '.') : '-' }}</strong>
                </div>
                <div class="preorder-price-row">
                    <span>Sisa pembayaran</span>
                    <strong>{{ $preorder->total_harga && $preorder->dp ? 'Rp ' . number_format($preorder->total_harga - $preorder->dp, 0, ',', '.') : '-' }}</strong>
                </div>

                @if($preorder->status === 'disetujui')
                    <form action="{{ route('pelanggan.preorder.dp', $preorder) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <div class="alert alert-warning small">Pengajuan disetujui. Silakan bayar DP 50% dan unggah buktinya.</div>
                        <label class="form-label small">Bukti pembayaran DP (JPG/PNG, maks. 2 MB)</label>
                        <input type="file" name="bukti_dp" accept="image/*" class="form-control mb-3" required>
                        <button class="btn btn-dark w-100">Kirim Bukti DP</button>
                    </form>
                @elseif($preorder->status === 'siap_diambil')
                    <form action="{{ route('pelanggan.preorder.terima', $preorder) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <div class="alert alert-success small">Pesanan siap diterima. Bayar sisa pembayaran, lalu unggah bukti pelunasan.</div>
                        <label class="form-label small">Bukti pelunasan (JPG/PNG, maks. 2 MB)</label>
                        <input type="file" name="bukti_pelunasan" accept="image/*" class="form-control mb-3" required>
                        <button class="btn btn-dark w-100">Kirim Bukti Pelunasan</button>
                    </form>
                @elseif($preorder->status === 'menunggu_validasi_pelunasan')
                    <div class="alert alert-warning mt-3 mb-0">Bukti pelunasan sudah dikirim. Menunggu konfirmasi Penjual.</div>
                @elseif($preorder->status === 'ditolak')
                    <div class="alert alert-danger mt-3 mb-0">Maaf, pesanan belum dapat dipenuhi oleh Penjual.</div>
                @else
                    <div class="preorder-note mt-3">
                        {{ match($preorder->status) {
                            'diajukan' => 'Pengajuan sedang diperiksa Penjual.',
                            'dp_dibayar' => 'Pembayaran DP sedang diperiksa Penjual.',
                            'diteruskan_pabrik' => 'Pesanan sedang diteruskan ke Pabrik.',
                            'diproses_pabrik' => 'Pesanan sedang dibuat oleh Pabrik.',
                            'dikirim_pabrik' => 'Pesanan sedang dikirim ke Penjual.',
                            'barang_diterima' => 'Barang sudah diterima Penjual.',
                            'selesai' => 'Pesanan selesai. Terima kasih sudah memesan.',
                            default => 'Status pesanan sedang diperbarui.'
                        } }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
