@extends('partials.app')

@section('title', 'Dashboard Penjual - Joymaker')

@section('content')
<div class="custom-container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><h2 class="mb-1">Dashboard Penjual</h2><p class="text-secondary mb-0">Pantau penjualan, modal, stok, dan keuntungan toko.</p></div>
        <form method="GET" class="d-flex align-items-center gap-2"><label class="small text-secondary">Periode</label><select name="periode" class="form-select" onchange="this.form.submit()"><option value="hari" @selected($period === 'hari')>Hari Ini</option><option value="bulan" @selected($period === 'bulan')>Bulan Ini</option><option value="tahun" @selected($period === 'tahun')>Tahun Ini</option></select></form>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Total Pemasukan</div><div class="fs-3 fw-bold">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div><small class="text-secondary">Termasuk komisi pesanan khusus 30%</small></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Komisi Pesanan Khusus (30%)</div><div class="fs-3 fw-bold">Rp {{ number_format($preorderCommission, 0, ',', '.') }}</div><small class="text-secondary">Setelah pelanggan menerima dan melunasi pesanan</small></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Total Modal</div><div class="fs-3 fw-bold">Rp {{ number_format($totalModal, 0, ',', '.') }}</div><small class="text-secondary">Modal produk terjual</small></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Keuntungan Kotor</div><div class="fs-3 fw-bold">Rp {{ number_format($totalKeuntungan, 0, ',', '.') }}</div><small class="text-secondary">Pemasukan dikurangi modal</small></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Pesanan Pelanggan</div><div class="fs-3 fw-bold">{{ number_format($jumlahPesanan) }}</div><small class="text-secondary">{{ $pesananMenunggu }} perlu diproses</small></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Produk di Toko</div><div class="fs-3 fw-bold">{{ number_format($jumlahProduk) }}</div></div></div></div>
        <div class="col-md-6 col-xl-3"><div class="card card-lg h-100"><div class="card-body"><div class="text-secondary">Total Stok</div><div class="fs-3 fw-bold">{{ number_format($jumlahStok) }} pcs</div></div></div></div>
    </div>
    <div class="card card-lg mb-4"><div class="card-header"><h5 class="mb-0">Grafik Pemasukan</h5></div><div class="card-body"><div id="sales-chart" style="min-height:280px"></div></div></div>
    <div class="row g-4">
        <div class="col-xl-8"><div class="card card-lg h-100"><div class="card-header"><h5 class="mb-0">Ringkasan Pesanan Terbaru</h5></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Nomor</th><th>Pelanggan</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
            @forelse($pesananTerbaru as $order)
                <tr><td>{{ $order->nomor_pesanan }}</td><td>{{ $order->pelanggan->name }}</td><td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td><td>{{ ucfirst($order->status) }}</td><td><a href="{{ route('penjual.pesanan.show', $order) }}" class="btn btn-sm btn-outline-dark">Detail</a></td></tr>
            @empty
                <tr><td colspan="5" class="text-center py-4">Belum ada transaksi pelanggan.</td></tr>
            @endforelse
        </tbody></table></div></div></div>
        <div class="col-xl-4"><div class="card card-lg h-100"><div class="card-header"><h5 class="mb-0">Produk Terlaris</h5></div><div class="card-body">
            @forelse($produkTerlaris as $item)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $item['nama'] }}</span><strong>{{ $item['jumlah'] }} pcs</strong></div>
            @empty
                <p class="text-secondary mb-0">Belum ada produk terjual.</p>
            @endforelse
        </div></div></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('admin-assets/libs/apexcharts/apexcharts.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const element = document.querySelector('#sales-chart');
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
