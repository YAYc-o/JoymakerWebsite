@extends('layouts.AppDashboard')

@section('title', 'Pesanan Saya - Joymaker')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page customer-orders">
    <div class="customer-page-heading"><span class="eyebrow">AKUN PELANGGAN</span><h1>Pesanan Saya</h1><p>Lihat status dan rincian pesanan yang pernah kamu buat.</p></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="table-responsive customer-orders-table">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nomor Pesanan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                    <tr><td>{{ $order->nomor_pesanan }}</td><td>{{ $order->created_at->format('d-m-Y H:i') }}</td><td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td><td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td><td><a href="{{ route('pelanggan.pesanan.show', $order) }}" class="btn btn-outline-dark btn-sm">Detail</a></td></tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</section>
@endsection
