@extends('partials.app')

@section('title', 'Pesanan Khusus - Joymaker')

@section('content')
<div class="custom-container py-4 preorder-workspace">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><span class="text-uppercase small text-secondary fw-semibold">PESANAN KHUSUS</span><h2 class="mb-1">Pesanan Khusus</h2><p class="text-secondary mb-0">Lihat pesanan, tentukan harga, dan pantau proses Pabrik.</p></div><span class="badge bg-dark px-3 py-2">{{ $preorders->total() }} Pesanan</span></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card card-lg"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Pesanan</th><th>Jumlah</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody>
        @forelse($preorders as $item)
            <tr><td class="fw-semibold">{{ $item->kode_preorder }}</td><td>{{ $item->pelanggan->name }}</td><td>{{ $item->jenis_bahan }}<div class="small text-secondary">{{ $item->warna }} · {{ $item->ukuran }}</div></td><td>{{ number_format($item->jumlah) }} pcs</td><td><span class="badge bg-secondary">{{ str_replace('_', ' ', ucfirst($item->status)) }}</span></td><td>{{ $item->created_at->format('d/m/Y') }}</td><td><a href="{{ route('penjual.preorder.show', $item) }}" class="btn btn-sm btn-outline-dark">Lihat</a></td></tr>
        @empty
            <tr><td colspan="7" class="text-center py-5"><div class="fs-1 text-secondary mb-2"><i class="bi bi-clipboard2-check"></i></div><strong>Belum ada pesanan khusus</strong><p class="text-secondary mb-0">Pesanan pelanggan akan muncul di halaman ini.</p></td></tr>
        @endforelse
    </tbody></table></div></div>
    <div class="mt-4">{{ $preorders->links() }}</div>
</div>
@endsection
