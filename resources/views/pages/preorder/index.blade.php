@extends('partials.app')

@section('title', 'Pesanan Khusus - Pabrik Joymaker')

@section('content')
<div class="custom-container py-4 preorder-workspace">
    <div class="preorder-page-heading">
        <div>
            <span class="preorder-eyebrow">PABRIK / PESANAN KHUSUS</span>
            <h2>Pengajuan Pesanan Khusus</h2>
            <p>Kelola pesanan yang diteruskan Penjual dan pantau proses produksinya.</p>
        </div>
        <div class="preorder-heading-count">
            <span>Total pengajuan</span>
            <strong>{{ $preorders->total() }}</strong>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="preorder-table-card">
        <div class="preorder-table-heading">
            <div>
                <h5>Daftar Pengajuan</h5>
                <p>Pesanan yang sudah diteruskan Penjual ke Pabrik.</p>
            </div>
            <span class="preorder-total-label">{{ $preorders->count() }} ditampilkan</span>
        </div>
        <div class="table-responsive">
            <table class="table preorder-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Penjual</th>
                        <th>Spesifikasi</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($preorders as $item)
                        <tr>
                            <td><span class="preorder-code">{{ $item->kode_preorder }}</span></td>
                            <td><span class="preorder-person">{{ $item->pelanggan->name }}</span></td>
                            <td>{{ $item->penjual->name }}</td>
                            <td>
                                <span class="preorder-spec-main">{{ $item->jenis_bahan }}</span>
                                <span class="preorder-spec-sub">{{ $item->warna }} · {{ $item->ukuran }}</span>
                            </td>
                            <td><span class="preorder-quantity">{{ number_format($item->jumlah) }} pcs</span></td>
                            <td>
                                <span class="preorder-status-pill {{ in_array($item->status, ['dikirim_pabrik', 'barang_diterima', 'siap_diambil', 'selesai']) ? 'is-complete' : ($item->status === 'diproses_pabrik' ? 'is-progress' : 'is-pending') }}">
                                    {{ str_replace('_', ' ', ucfirst($item->status)) }}
                                </span>
                            </td>
                            <td class="text-end"><a href="{{ route('pabrik.preorder.show', $item) }}" class="preorder-view-link">Lihat detail <span aria-hidden="true">→</span></a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="preorder-empty-state">
                                    <span class="preorder-empty-icon"><i class="bi bi-inbox"></i></span>
                                    <strong>Belum ada pengajuan</strong>
                                    <p>Pengajuan dari Penjual akan muncul di halaman ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($preorders->hasPages())
        <div class="preorder-pagination">{{ $preorders->links() }}</div>
    @endif
</div>
@endsection
