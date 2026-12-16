@extends('layouts.AppDashboard')

@section('title', 'Pesanan Khusus - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page preorder-page">
    <div class="preorder-intro mb-4">
        <span class="eyebrow">PESANAN KHUSUS JOYMAKER</span>
        <h1>Buat Pesanan Khusus</h1>
        <p class="text-secondary mb-0">Butuh kaos dengan bahan, warna, atau ukuran tertentu? Ajukan pesanan kepada Penjual.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="preorder-form-card">
                <div class="preorder-card-heading"><span class="preorder-step">01</span><div><h4>Data Pesanan</h4><p>Isi data kaos yang ingin kamu pesan.</p></div></div>
                <form action="{{ route('pelanggan.preorder.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="penjual_user_id">Penjual tujuan</label>
                        <select class="form-select" id="penjual_user_id" name="penjual_user_id" required>
                            <option value="">Pilih Penjual</option>
                            @foreach($sellers as $seller)
                                <option value="{{ $seller->id }}" @selected(old('penjual_user_id') == $seller->id)>{{ $seller->name }}</option>
                            @endforeach
                        </select>
                        @if($sellers->isEmpty())<small class="text-danger">Belum ada akun Penjual yang tersedia.</small>@endif
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="jenis_bahan">Jenis bahan</label><input class="form-control" id="jenis_bahan" name="jenis_bahan" value="{{ old('jenis_bahan') }}" placeholder="Contoh: Cotton Combed 24s" required></div>
                        <div class="col-md-6"><label class="form-label" for="warna">Warna</label><input class="form-control" id="warna" name="warna" value="{{ old('warna') }}" placeholder="Contoh: Hitam, Navy" required></div>
                        <div class="col-md-6"><label class="form-label" for="ukuran">Ukuran</label><input class="form-control" id="ukuran" name="ukuran" value="{{ old('ukuran') }}" placeholder="Contoh: S, M, L, XL atau custom" required></div>
                        <div class="col-md-6"><label class="form-label" for="jumlah">Jumlah pesanan (pcs)</label><input type="number" min="12" step="1" class="form-control" id="jumlah" name="jumlah" value="{{ old('jumlah', 12) }}" required><small class="text-secondary">Minimal 12 pcs. Pesanan 12 pcs atau lebih mendapat diskon grosir 10%.</small></div>
                        <div class="col-12"><label class="form-label" for="deskripsi">Deskripsi</label><textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Tuliskan keterangan tambahan pesanan jika ada." required>{{ old('deskripsi') }}</textarea></div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
                        <a href="{{ route('pelanggan.katalog') }}" class="btn btn-outline-dark px-4">Kembali ke Katalog</a>
                        <button type="submit" class="btn btn-dark px-4" @disabled($sellers->isEmpty())>Kirim Ajukan Pesanan <span class="ms-2">→</span></button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-lg-4">
            <aside class="preorder-info-card">
                <div class="preorder-info-icon"><iconify-icon icon="mdi:clipboard-text-outline"></iconify-icon></div>
                <h5>Bagaimana prosesnya?</h5>
                <ol class="preorder-steps">
                    <li><strong>Ajukan Pesanan</strong><span>Penjual memeriksa pesanan kamu.</span></li>
                    <li><strong>Pembayaran DP 50%</strong><span>Jika disetujui, kamu akan menerima total harga dan jumlah DP.</span></li>
                    <li><strong>Proses Produksi</strong><span>Setelah DP dikonfirmasi, pesanan dibuat oleh Pabrik.</span></li>
                    <li><strong>Terima Pesanan</strong><span>Bayar sisa tagihan saat menerima pesanan.</span></li>
                </ol>
                <div class="preorder-note">Pastikan spesifikasi dan jumlah pesanan sudah benar sebelum dikirim.</div>
            </aside>
        </div>
    </div>
</section>
@endsection
