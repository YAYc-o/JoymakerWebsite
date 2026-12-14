<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Preorder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PreorderController extends Controller
{
    public function index()
    {
        $preorders = Preorder::with(['penjual', 'pabrik'])
            ->where('pelanggan_user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pelanggan.preorder.index', compact('preorders'));
    }

    public function create()
    {
        $sellers = User::where('role', 'penjual')->orderBy('name')->get();

        return view('pelanggan.preorder.create', compact('sellers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'penjual_user_id' => ['required', 'exists:users,id'],
            'jenis_bahan' => ['required', 'string', 'max:120'],
            'warna' => ['required', 'string', 'max:60'],
            'ukuran' => ['required', 'string', 'max:20'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        abort_unless(User::whereKey($data['penjual_user_id'])->where('role', 'penjual')->exists(), 422);

        $preorder = Preorder::create([
            ...$data,
            'pelanggan_user_id' => auth()->id(),
            'kode_preorder' => 'PO-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
            'status' => 'diajukan',
        ]);

        return redirect()->route('pelanggan.preorder.index')->with('success', 'Pengajuan ' . $preorder->kode_preorder . ' berhasil dikirim ke Penjual.');
    }

    public function show(Preorder $preorder)
    {
        abort_unless((int) $preorder->pelanggan_user_id === (int) auth()->id(), 403);

        return view('pelanggan.preorder.show', compact('preorder'));
    }

    public function payDp(Request $request, Preorder $preorder)
    {
        abort_unless((int) $preorder->pelanggan_user_id === (int) auth()->id(), 403);
        abort_unless($preorder->status === 'disetujui', 422);
        $data = $request->validate(['bukti_dp' => ['required', 'image', 'max:2048']]);
        $path = $request->file('bukti_dp')->store('bukti-preorder', 'public');

        $preorder->update([
            'status' => 'dp_dibayar',
            'dp_dibayar_at' => now(),
            'bukti_dp' => $path,
        ]);

        return back()->with('success', 'Konfirmasi pembayaran DP berhasil dikirim. Penjual akan memvalidasi pembayaran.');
    }

    public function confirmReceived(Request $request, Preorder $preorder)
    {
        abort_unless((int) $preorder->pelanggan_user_id === (int) auth()->id(), 403);
        abort_unless($preorder->status === 'siap_diambil', 422);
        $request->validate(['bukti_pelunasan' => ['required', 'image', 'max:2048']]);
        $path = $request->file('bukti_pelunasan')->store('bukti-preorder', 'public');

        $preorder->update([
            'status' => 'menunggu_validasi_pelunasan',
            'diterima_pelanggan_at' => now(),
            'bukti_pelunasan' => $path,
        ]);

        return back()->with('success', 'Konfirmasi penerimaan dan bukti pelunasan berhasil dikirim. Menunggu validasi Penjual.');
    }
}
