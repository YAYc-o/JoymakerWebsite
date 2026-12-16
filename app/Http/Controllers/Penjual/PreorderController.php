<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Preorder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PreorderController extends Controller
{
    public function index()
    {
        $preorders = Preorder::with('pelanggan')
            ->where('penjual_user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('penjual.preorder.index', compact('preorders'));
    }

    public function show(Preorder $preorder)
    {
        abort_unless((int) $preorder->penjual_user_id === (int) auth()->id(), 403);

        return view('penjual.preorder.show', compact('preorder'));
    }

    public function update(Request $request, Preorder $preorder)
    {
        abort_unless((int) $preorder->penjual_user_id === (int) auth()->id(), 403);

        $allowed = match ($preorder->status) {
            'diajukan' => ['disetujui', 'ditolak'],
            'dp_dibayar' => ['dp_terverifikasi'],
            'dikirim_pabrik' => ['barang_diterima'],
            'barang_diterima' => ['siap_diambil'],
            'menunggu_validasi_pelunasan' => ['selesai'],
            default => [],
        };

        $data = $request->validate([
            'status' => ['required', Rule::in($allowed)],
            'total_harga' => ['required_if:status,disetujui', 'nullable', 'integer', 'min:1'],
            'catatan_penjual' => ['nullable', 'string', 'max:1000'],
        ]);

        $update = [
            'status' => $data['status'],
            'catatan_penjual' => $data['catatan_penjual'] ?? $preorder->catatan_penjual,
        ];

        if ($data['status'] === 'disetujui') {
            $hargaAwal = (int) $data['total_harga'];
            $diskon = (int) floor($hargaAwal * 0.10);
            $hargaSetelahDiskon = $hargaAwal - $diskon;
            $update['diskon'] = $diskon;
            $update['total_harga'] = $hargaSetelahDiskon;
            $update['dp'] = (int) ceil($hargaSetelahDiskon / 2);
        }

        if ($data['status'] === 'dp_terverifikasi') {
            $update['dp_diverifikasi_at'] = now();
        }

        if ($data['status'] === 'dp_terverifikasi') {
            $update['status'] = 'diteruskan_pabrik';
        }

        if ($data['status'] === 'selesai') {
            abort_unless($preorder->status === 'menunggu_validasi_pelunasan', 422);
            abort_unless($preorder->diterima_pelanggan_at && $preorder->bukti_pelunasan, 422, 'Komisi baru dicatat setelah pelanggan menerima barang dan mengirim bukti pelunasan.');
        }

        $preorder->update($update);

        return redirect()->route('penjual.preorder.show', $preorder)->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}
