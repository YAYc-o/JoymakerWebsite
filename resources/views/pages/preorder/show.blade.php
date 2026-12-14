@extends('partials.app')

@section('title', 'Detail Pesanan Khusus - Pabrik Joymaker')

@section('content')
<div class="custom-container py-4 preorder-workspace">
    <a href="{{ route('pabrik.preorder.index') }}" class="preorder-back-link"><span aria-hidden="true">←</span> Kembali ke pengajuan</a>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mt-3">{{ $errors->first() }}</div>
    @endif

    <div class="preorder-detail-heading">
        <div>
            <span class="preorder-eyebrow">DETAIL PESANAN KHUSUS</span>
            <h2>{{ $preorder->kode_preorder }}</h2>
            <p>Diteruskan oleh <strong>{{ $preorder->penjual->name }}</strong> untuk {{ $preorder->pelanggan->name }}.</p>
        </div>
        <span class="preorder-status-pill {{ in_array($preorder->status, ['dikirim_pabrik', 'barang_diterima', 'siap_diambil', 'selesai']) ? 'is-complete' : ($preorder->status === 'diproses_pabrik' ? 'is-progress' : 'is-pending') }}">
            {{ str_replace('_', ' ', ucfirst($preorder->status)) }}
        </span>
    </div>

    <div class="row g-4 preorder-detail-layout">
        <div class="col-lg-7">
            <section class="preorder-panel h-100">
                <div class="preorder-panel-heading">
                    <div><span class="preorder-panel-index">01</span><h5>Spesifikasi Pesanan</h5></div>
                    <span class="preorder-panel-caption">Rincian produk</span>
                </div>
                <div class="preorder-panel-body">
                    <div class="preorder-spec-grid">
                        <div><span>Jenis bahan</span><strong>{{ $preorder->jenis_bahan }}</strong></div>
                        <div><span>Warna</span><strong>{{ $preorder->warna }}</strong></div>
                        <div><span>Ukuran</span><strong>{{ $preorder->ukuran }}</strong></div>
                        <div><span>Jumlah pesanan</span><strong>{{ number_format($preorder->jumlah) }} pcs</strong></div>
                    </div>

                    <div class="preorder-description-block">
                        <span>Deskripsi</span>
                        <p>{{ $preorder->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>
                    </div>

                    @if($preorder->catatan_penjual)
                        <div class="preorder-note-card">
                            <span>Catatan dari Penjual</span>
                            <p>{{ $preorder->catatan_penjual }}</p>
                        </div>
                    @endif

                    @if($preorder->catatan_pabrik)
                        <div class="preorder-note-card factory">
                            <span>Catatan Pabrik Sebelumnya</span>
                            <p>{{ $preorder->catatan_pabrik }}</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="preorder-panel preorder-process-panel h-100">
                <div class="preorder-panel-heading">
                    <div><span class="preorder-panel-index">02</span><h5>Proses Produksi</h5></div>
                </div>
                <div class="preorder-panel-body">
                    <div class="preorder-current-status">
                        <span>Status saat ini</span>
                        <strong>{{ str_replace('_', ' ', ucfirst($preorder->status)) }}</strong>
                    </div>

                    @if(in_array($preorder->status, ['diteruskan_pabrik', 'diproses_pabrik']))
                        <form action="{{ route('pabrik.preorder.update', $preorder) }}" method="POST" class="preorder-production-form">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="status-produksi" class="form-label">Perbarui status produksi</label>
                                <select id="status-produksi" name="status" class="form-select" required>
                                    <option value="diproses_pabrik" @selected($preorder->status === 'diproses_pabrik')>Sedang diproses</option>
                                    <option value="dikirim_pabrik">Selesai dan dikirim ke Penjual</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="catatan-pabrik" class="form-label">Catatan untuk Penjual</label>
                                <textarea id="catatan-pabrik" name="catatan_pabrik" class="form-control" rows="5" maxlength="2000" placeholder="Tulis informasi produksi atau pengiriman jika diperlukan.">{{ old('catatan_pabrik', $preorder->catatan_pabrik) }}</textarea>
                                <small class="preorder-field-hint">Catatan ini dapat dilihat oleh Penjual.</small>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Simpan Perubahan</button>
                        </form>
                    @else
                        <div class="preorder-complete-message">
                            <span class="preorder-complete-icon"><i class="bi bi-check2"></i></span>
                            <strong>Proses Pabrik selesai</strong>
                            <p>Pesanan sudah dikirim. Penjual akan mengonfirmasi penerimaan barang.</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
