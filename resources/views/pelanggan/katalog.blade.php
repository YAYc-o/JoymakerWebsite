@extends('layouts.AppDashboard')

@section('title', 'Katalog Kaos Polos - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page customer-catalog">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3 customer-page-heading">
        <div>
            <span class="eyebrow">JOYMAKER STORE</span>
            <h1>Katalog Kaos Polos</h1>
            <p class="text-secondary mb-0">Pilih kaos berdasarkan bahan, warna, dan ukuran yang tersedia.</p>
        </div>
        @auth
            @if(auth()->user()->role === 'pelanggan')
                <a href="{{ route('pelanggan.preorder.create') }}" class="btn btn-dark px-4 py-3"><iconify-icon icon="mdi:tshirt-crew-outline" class="me-2"></iconify-icon>Pesanan Khusus</a>
            @endif
        @endauth
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

    <form method="GET" action="{{ route('pelanggan.katalog') }}" class="customer-filter-panel">
        <div class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label class="form-label">Nama Produk</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama produk">
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label">Warna</label>
                <select name="warna" class="form-select">
                    <option value="">Semua warna</option>
                    @foreach($colors as $color)<option value="{{ $color }}" @selected(request('warna') === $color)>{{ $color }}</option>@endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label">Ukuran</label>
                <select name="ukuran" class="form-select">
                    <option value="">Semua ukuran</option>
                    @foreach($sizes as $size)<option value="{{ $size }}" @selected(request('ukuran') === $size)>{{ $size }}</option>@endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label">Jenis Bahan</label>
                <select name="bahan" class="form-select">
                    <option value="">Semua bahan</option>
                    @foreach($materials as $material)<option value="{{ $material }}" @selected(request('bahan') === $material)>{{ $material }}</option>@endforeach
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2 customer-filter-actions">
                <button class="btn btn-dark w-100" type="submit">Filter</button>
                <a href="{{ route('pelanggan.katalog') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="row g-4">
        @forelse($products as $listing)
            @php
                $available = $listing->produk->variasi->sum(fn($variant) => $variant->stokPenjual->where('penjual_user_id', $listing->penjual_user_id)->sum('stok'));
                $imagePath = $listing->gambar ?: $listing->produk->gambar;
                $image = $imagePath ? asset('storage/' . $imagePath) : asset('images/kaos-polos-placeholder.svg');
            @endphp
            <div class="col-6 col-md-4 col-xl-3">
                <div class="customer-product-card">
                    <a href="{{ route('pelanggan.produk.show', $listing) }}" class="d-block">
                        <img src="{{ $image }}" alt="{{ $listing->produk->nama }}" class="customer-product-image">
                    </a>
                    <div class="customer-product-card-body">
                        <div class="product-material">{{ $listing->produk->jenis_bahan }}</div>
                        <h5 class="mb-2"><a href="{{ route('pelanggan.produk.show', $listing) }}" class="text-dark text-decoration-none">{{ $listing->produk->nama }}</a></h5>
                        <div class="product-price">Rp {{ number_format($listing->harga_jual, 0, ',', '.') }}</div>
                        <div class="product-meta">Stok tersedia: {{ $available }} pcs</div>
                        <div class="product-meta">Toko: {{ $listing->penjual->name }}</div>
                        <a href="{{ route('pelanggan.produk.show', $listing) }}" class="btn btn-dark w-100 rounded-2">Lihat Produk</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="customer-empty-state">
                <div class="empty-icon"><iconify-icon icon="mdi:tshirt-crew-outline"></iconify-icon></div>
                <h5>Produk belum tersedia</h5>
                <p class="text-secondary mb-0">Coba ubah kata pencarian atau filter.</p>
            </div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</section>
@endsection
