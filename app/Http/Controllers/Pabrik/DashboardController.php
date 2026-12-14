<?php

namespace App\Http\Controllers\Pabrik;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('periode', 'bulan');

        $produk = Produk::where(function ($query) {
            $query->whereNull('pabrik_user_id')->orWhere('pabrik_user_id', auth()->id());
        });

        $pesanan = Pesanan::whereHas('items.produk', function ($query) {
            $query->whereNull('pabrik_user_id')->orWhere('pabrik_user_id', auth()->id());
        });

        $totalProduk = (clone $produk)->count();
        $totalPesanan = (clone $pesanan)->count();
        $pesananMenunggu = (clone $pesanan)->whereIn('status', ['pending', 'diproses'])->count();
        $pesananSelesai = (clone $pesanan)->where('status', 'selesai')->count();
        $totalStok = (clone $produk)->withSum('variasi', 'stok')->get()->sum('variasi_sum_stok');
        $pesananTerbaru = (clone $pesanan)->with(['penjual.user', 'items.produk', 'items.variasi'])->latest()->take(8)->get();

        $keuanganQuery = (clone $pesanan)->with(['items.produk'])->where('status', 'selesai');

        if ($period === 'hari') {
            $keuanganQuery->whereDate('updated_at', today());
        } elseif ($period === 'tahun') {
            $keuanganQuery->whereYear('updated_at', now()->year);
        } else {
            $period = 'bulan';
            $keuanganQuery->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year);
        }

        $pesananKeuangan = $keuanganQuery->get();
        $pesananSelesai = $pesananKeuangan->count();
        $totalPemasukan = (int) $pesananKeuangan->sum(fn ($order) => $order->items->sum(fn ($item) => (int) $item->harga_jual_saat_transaksi * (int) $item->jumlah));
        $totalModal = (int) $pesananKeuangan->sum(fn ($order) => $order->items->sum(function ($item) {
            $modal = $item->harga_pokok_saat_transaksi ?? $item->produk?->harga_modal ?? 0;
            return (int) $modal * (int) $item->jumlah;
        }));
        $totalKeuntungan = $totalPemasukan - $totalModal;

        $chartQuery = (clone $pesanan)->with(['items.produk'])->where('status', 'selesai');
        if ($period === 'hari') {
            $chartStart = today()->subDays(6);
            $chartOrders = $chartQuery->whereDate('updated_at', '>=', $chartStart)->get();
            $chartGrouped = $chartOrders->groupBy(fn ($order) => $order->updated_at->format('Y-m-d'));
            $chartLabels = [];
            $chartValues = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = today()->subDays($i);
                $key = $date->format('Y-m-d');
                $chartLabels[] = $date->format('d/m');
                $chartValues[] = (int) ($chartGrouped->get($key, collect())->sum(fn ($order) => $order->items->sum(fn ($item) => (int) $item->harga_jual_saat_transaksi * (int) $item->jumlah)));
            }
        } elseif ($period === 'tahun') {
            $chartOrders = $chartQuery->whereYear('updated_at', now()->year)->get();
            $chartGrouped = $chartOrders->groupBy(fn ($order) => $order->updated_at->format('Y-m'));
            $chartLabels = [];
            $chartValues = [];
            for ($month = 1; $month <= 12; $month++) {
                $date = Carbon::create(now()->year, $month, 1);
                $key = $date->format('Y-m');
                $chartLabels[] = $date->translatedFormat('M');
                $chartValues[] = (int) ($chartGrouped->get($key, collect())->sum(fn ($order) => $order->items->sum(fn ($item) => (int) $item->harga_jual_saat_transaksi * (int) $item->jumlah)));
            }
        } else {
            $chartOrders = $chartQuery->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year)->get();
            $chartGrouped = $chartOrders->groupBy(fn ($order) => $order->updated_at->format('Y-m-d'));
            $chartLabels = [];
            $chartValues = [];
            for ($day = 1; $day <= now()->daysInMonth; $day++) {
                $date = Carbon::create(now()->year, now()->month, $day);
                $key = $date->format('Y-m-d');
                $chartLabels[] = $date->format('d');
                $chartValues[] = (int) ($chartGrouped->get($key, collect())->sum(fn ($order) => $order->items->sum(fn ($item) => (int) $item->harga_jual_saat_transaksi * (int) $item->jumlah)));
            }
        }

        return view('pages.dashboard', compact(
            'period',
            'totalProduk',
            'totalPesanan',
            'pesananMenunggu',
            'pesananSelesai',
            'totalStok',
            'pesananTerbaru',
            'totalPemasukan',
            'totalModal',
            'totalKeuntungan',
            'chartLabels',
            'chartValues'
        ));
    }
}
