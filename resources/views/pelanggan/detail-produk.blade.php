@extends('layouts.AppDashboard')

@section('title', $listing->produk->nama . ' - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page customer-product-detail">
    <a href="{{ route('pelanggan.katalog') }}" class="text-dark text-decoration-none">← Kembali ke katalog</a>
    @if($errors->any())<div class="alert alert-danger mt-3">{{ $errors->first() }}</div>@endif
    <div class="row g-5 mt-1">
        <div class="col-md-6">
            <img src="{{ ($listing->gambar ?: $listing->produk->gambar) ? asset('storage/' . ($listing->gambar ?: $listing->produk->gambar)) : asset('images/kaos-polos-placeholder.svg') }}" alt="{{ $listing->produk->nama }}" class="product-detail-image">
        </div>
        <div class="col-md-6">
            <div class="customer-detail-panel">
            <div class="product-detail-material mb-2">{{ $listing->produk->jenis_bahan }}</div>
            <h1 class="display-6 fw-light">{{ $listing->produk->nama }}</h1>
            <div class="product-detail-price mb-3">Rp {{ number_format($listing->harga_jual, 0, ',', '.') }}</div>
            <p class="text-secondary">{{ $listing->produk->deskripsi ?: 'Kaos polos dengan pilihan warna dan ukuran yang tersedia.' }}</p>
            <p class="small text-secondary">Dijual oleh {{ $listing->penjual->name }}</p>

            @php
                $variantData = $listing->produk->variasi->map(function($variant) use ($listing) {
                    $stock = $variant->stokPenjual->firstWhere('penjual_user_id', $listing->penjual_user_id);
                    return ['id' => $variant->id, 'warna' => $variant->warna, 'hex' => $variant->warna_hex, 'ukuran' => $variant->ukuran, 'stok' => $stock?->stok ?? 0];
                })->values();
                $visibleColors = $listing->warna_tampil ?? $variantData->pluck('warna')->unique()->values()->all();
                $visibleSizes = $listing->ukuran_tampil ?? $variantData->pluck('ukuran')->unique()->values()->all();
                $variantData = $variantData->filter(fn($variant) => in_array($variant['warna'], $visibleColors) && in_array($variant['ukuran'], $visibleSizes))->values();
                $availableColors = $variantData->where('stok', '>', 0)->pluck('warna')->unique();
                $availableSizes = $variantData->where('stok', '>', 0)->pluck('ukuran')->unique();
            @endphp

            <form action="{{ route('pelanggan.keranjang.store', $listing) }}" method="POST" id="product-form" class="border-top pt-4 mt-4">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Warna</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($availableColors as $color)
                            @php $swatch = $variantData->firstWhere('warna', $color); @endphp
                            <label class="variant-option">
                                <input type="radio" name="warna" value="{{ $color }}" class="form-check-input color-choice">
                                <span class="rounded-circle border" style="display:inline-block;width:25px;height:25px;background:{{ $swatch['hex'] }}"></span>
                                <span>{{ $color }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ukuran</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($availableSizes as $size)
                            <label class="variant-option">
                                <input type="radio" name="ukuran" value="{{ $size }}" class="form-check-input size-choice me-1">{{ $size }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <input type="hidden" name="variasi_id" id="variasi_id" required>
                <div class="mb-3">
                    <span class="fw-semibold">Stok tersedia: </span><span id="stock-label">Pilih warna dan ukuran</span>
                </div>
                <div class="mb-4" style="max-width:150px">
                    <label for="jumlah" class="form-label fw-semibold">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" min="1" value="1" class="form-control" required disabled>
                </div>
                <button type="submit" id="add-cart" class="btn btn-dark px-5 rounded-2" disabled>Tambah ke Keranjang</button>
            </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
const variants = @json($variantData);
const colorInputs = document.querySelectorAll('.color-choice');
const sizeInputs = document.querySelectorAll('.size-choice');
const variantInput = document.getElementById('variasi_id');
const stockLabel = document.getElementById('stock-label');
const quantityInput = document.getElementById('jumlah');
const submitButton = document.getElementById('add-cart');
const productForm = document.getElementById('product-form');
let cartSubmitting = false;
productForm.addEventListener('submit', (event) => {
    if (cartSubmitting) { event.preventDefault(); return; }
    cartSubmitting = true;
    submitButton.disabled = true;
    submitButton.textContent = 'Menambahkan...';
});
function updateVariant() {
    const color = document.querySelector('.color-choice:checked')?.value;
    const size = document.querySelector('.size-choice:checked')?.value;
    const selected = variants.find(item => item.warna === color && item.ukuran === size && item.stok > 0);
    if (selected) {
        variantInput.value = selected.id;
        stockLabel.textContent = selected.stok + ' pcs';
        quantityInput.disabled = false;
        quantityInput.max = selected.stok;
        quantityInput.value = Math.min(Number(quantityInput.value || 1), selected.stok);
        submitButton.disabled = false;
    } else {
        variantInput.value = '';
        stockLabel.textContent = color && size ? 'Kombinasi tidak tersedia' : 'Pilih warna dan ukuran';
        quantityInput.disabled = true;
        quantityInput.removeAttribute('max');
        submitButton.disabled = true;
    }
}
colorInputs.forEach(input => input.addEventListener('change', updateVariant));
sizeInputs.forEach(input => input.addEventListener('change', updateVariant));
quantityInput.addEventListener('change', () => {
    const max = Number(quantityInput.max || 1);
    quantityInput.value = Math.max(1, Math.min(max, Number(quantityInput.value || 1)));
});
</script>
@endpush
