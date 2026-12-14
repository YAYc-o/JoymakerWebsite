@extends('partials.app')

@section('title', 'Dashboard Pabrik - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="mb-1">Dashboard Pabrik</h2>
            <p class="text-secondary mb-0">Pantau produk, pesanan Penjual, dan keuangan Pabrik.</p>
        </div>
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="small text-secondary">Periode</label>
            <select name="periode" class="form-select" onchange="this.form.submit()">
                <option value="hari" @selected($period === 'hari')>Hari Ini</option>
                <option value="bulan" @selected($period === 'bulan')>Bulan Ini</option>
                <option value="tahun" @selected($period === 'tahun')>Tahun Ini</option>
            </select>
        </form>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Pemasukan</div><div class="fs-3 fw-bold">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div><small class="text-secondary">Dari pesanan yang selesai</small></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Modal Produk</div><div class="fs-3 fw-bold">Rp {{ number_format($totalModal, 0, ',', '.') }}</div><small class="text-secondary">Modal barang yang terjual</small></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Keuntungan Kotor</div><div class="fs-3 fw-bold">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</div><small class="text-secondary">Pemasukan dikurangi modal</small></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Pesanan Selesai</div><div class="fs-3 fw-bold">{{ number_format($pesananSelesai) }}</div><small class="text-secondary">Transaksi pada periode terpilih</small></div></div></div>
    </div>

    <div class="card card-lg mb-4">
        <div class="card-header"><h5 class="mb-0">Grafik Pemasukan</h5></div>
        <div class="card-body"><div id="factory-sales-chart" style="min-height:280px"></div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Jumlah Produk</div><div class="fs-2 fw-bold">{{ number_format($totalProduk) }}</div><a href="{{ route('pabrik.produk.index') }}" class="small">Kelola produk</a></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Pesanan Penjual</div><div class="fs-2 fw-bold">{{ number_format($totalPesanan) }}</div><a href="{{ route('pabrik.pesanan.index') }}" class="small">Lihat pesanan</a></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Menunggu Diproses</div><div class="fs-2 fw-bold">{{ number_format($pesananMenunggu) }}</div></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Total Stok</div><div class="fs-2 fw-bold">{{ number_format($totalStok) }}</div><div class="small text-secondary">pcs tersedia di Pabrik</div></div></div></div>
    </div>

    <div class="card card-lg">
        <div class="card-header border-bottom-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pesanan Terbaru</h5>
            <a href="{{ route('pabrik.pesanan.index') }}" class="btn btn-outline-primary btn-sm">Semua Pesanan</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Kode</th><th>Penjual</th><th>Item</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
                <tbody>
                    @forelse($pesananTerbaru as $order)
                        <tr>
                            <td>{{ $order->pesanan_id }}</td>
                            <td>{{ $order->penjual->user->name ?? $order->penjual->nama_toko ?? '-' }}</td>
                            <td>{{ $order->items->sum('jumlah') }} pcs</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td>
                            <td>{{ $order->created_at->format('d-m-Y') }}</td>
                            <td><a class="btn btn-sm btn-outline-dark" href="{{ route('pabrik.pesanan.edit', $order->pesanan_id) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4">Belum ada pesanan dari Penjual.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('admin-assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const element = document.querySelector('#factory-sales-chart');
    if (!element || typeof ApexCharts === 'undefined') return;
    const chart = new ApexCharts(element, {
        chart: { type: 'area', height: 280, toolbar: { show: false } },
        colors: ['#000000'],
        series: [{ name: 'Pemasukan', data: @json($chartValues) }],
        xaxis: { categories: @json($chartLabels) },
        yaxis: { labels: { formatter: value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value) } },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        fill: { opacity: 0.2 },
        noData: { text: 'Belum ada pemasukan pada periode ini' }
    });
    chart.render();
});
</script>
@endpush
