@extends('layouts.admin')

@section('title', 'Dashboard Admin - Joymaker')

@section('content')
<div class="page-header"><div><h1 class="page-title">Dashboard Admin</h1><p class="page-subtitle">Ringkasan pengguna, produk, dan transaksi Joymaker.</p></div><a href="{{ route('admin.users.index') }}" class="btn btn-success"><i class="bi bi-people"></i> Kelola Pengguna</a></div>
<div class="row g-3 mb-4">
    @foreach([['Total Pengguna',$totalUser],['Admin',$totalAdmin],['Pabrik',$totalPabrik],['Penjual',$totalPenjual],['Pelanggan',$totalPelanggan],['Produk',$totalProduk],['Pesanan Pelanggan',$totalPesanan]] as [$label,$value])
        <div class="col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="fs-3 fw-semibold">{{ number_format($value) }}</div></div></div></div>
    @endforeach
</div>
<div class="card"><div class="card-header"><h2 class="card-title">Pesanan Terbaru</h2></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Nomor Pesanan</th><th>Pelanggan</th><th>Penjual</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>
    @forelse($pesananTerbaru as $order)
        <tr><td>{{ $order->nomor_pesanan }}</td><td>{{ $order->pelanggan->name }}</td><td>{{ $order->penjual->name }}</td><td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td><td>{{ ucfirst($order->status) }}</td><td>{{ $order->created_at->format('d-m-Y') }}</td></tr>
    @empty
        <tr><td colspan="6" class="text-center py-4">Belum ada transaksi.</td></tr>
    @endforelse
</tbody></table></div></div>
@endsection
