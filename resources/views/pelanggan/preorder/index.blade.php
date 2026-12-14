@extends('layouts.AppDashboard')

@section('title', 'Pesanan Khusus Saya - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page preorder-page">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><span class="eyebrow">PESANAN KHUSUS</span><h1>Pesanan Khusus Saya</h1><p class="text-secondary mb-0">Pantau proses pesanan khusus kamu.</p></div>
        <a href="{{ route('pelanggan.preorder.create') }}" class="btn btn-dark px-4">+ Buat Pesanan</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="preorder-list">
        @forelse($preorders as $item)
            <a href="{{ route('pelanggan.preorder.show', $item) }}" class="preorder-list-item">
                <div><span class="preorder-code">{{ $item->kode_preorder }}</span><h5>{{ $item->jenis_bahan }} · {{ $item->warna }} · {{ $item->ukuran }}</h5><p class="mb-0 text-secondary">{{ $item->jumlah }} pcs · Penjual: {{ $item->penjual->name }}</p></div>
                <div class="text-end"><span class="preorder-status">{{ str_replace('_', ' ', ucfirst($item->status)) }}</span><small class="d-block text-secondary mt-2">{{ $item->created_at->format('d M Y') }}</small></div>
            </a>
        @empty
            <div class="preorder-empty"><iconify-icon icon="mdi:clipboard-text-outline"></iconify-icon><h5>Belum ada pesanan khusus</h5><p class="text-secondary">Buat pesanan khusus sesuai kebutuhan kaos kamu.</p><a href="{{ route('pelanggan.preorder.create') }}" class="btn btn-dark">Buat Pesanan</a></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $preorders->links() }}</div>
</section>
@endsection
