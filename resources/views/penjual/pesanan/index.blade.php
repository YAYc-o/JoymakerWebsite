@extends('partials.app')

@section('title', 'Pesanan Pelanggan - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="mb-4"><h2 class="mb-1">Pesanan Pelanggan</h2><p class="text-secondary mb-0">Kelola pesanan yang masuk ke toko Anda.</p></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="GET" class="mb-3"><div class="d-flex gap-2"><select name="status" class="form-select" style="max-width:220px"><option value="">Semua Status</option>@foreach(['pending','menunggu_pembayaran','menunggu_verifikasi','pembayaran_ditolak','diproses','dikirim','selesai','batal'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ['pending'=>'Menunggu Diproses','menunggu_pembayaran'=>'Menunggu Pembayaran','menunggu_verifikasi'=>'Menunggu Verifikasi Pembayaran','pembayaran_ditolak'=>'Bukti Pembayaran Ditolak'][$status] ?? ucfirst($status) }}</option>@endforeach</select><button class="btn btn-outline-dark">Filter</button><a href="{{ route('penjual.pesanan.index') }}" class="btn btn-outline-secondary">Reset</a></div></form>
    <div class="card card-lg"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Tanggal</th><th>Nomor Pesanan</th><th>Pelanggan</th><th>Jumlah Item</th><th>Total Penjualan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse($orders as $order)
            <tr><td>{{ $order->created_at->format('d-m-Y') }}</td><td>{{ $order->nomor_pesanan }}</td><td>{{ $order->pelanggan->name }}</td><td>{{ $order->items->sum('jumlah') }} pcs</td><td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td><td><span class="badge bg-secondary">{{ ['pending'=>'Menunggu Diproses','menunggu_pembayaran'=>'Menunggu Pembayaran','menunggu_verifikasi'=>'Menunggu Verifikasi Pembayaran','pembayaran_ditolak'=>'Bukti Pembayaran Ditolak'][$order->status] ?? ucfirst($order->status) }}</span></td><td><a href="{{ route('penjual.pesanan.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a></td></tr>
        @empty
            <tr><td colspan="7" class="text-center py-4">Belum ada pesanan pelanggan.</td></tr>
        @endforelse
    </tbody></table></div><div class="p-3">{{ $orders->links() }}</div></div>
</div>
@endsection
