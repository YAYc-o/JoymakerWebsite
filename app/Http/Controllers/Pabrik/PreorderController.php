<?php

namespace App\Http\Controllers\Pabrik;

use App\Http\Controllers\Controller;
use App\Models\Preorder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PreorderController extends Controller
{
    public function index()
    {
        $preorders = Preorder::with(['pelanggan', 'penjual'])
            ->where(function ($query) {
                $query->where('status', 'diteruskan_pabrik')
                    ->orWhere(function ($nested) {
                        $nested->where('pabrik_user_id', auth()->id())
                            ->whereIn('status', ['diteruskan_pabrik', 'diproses_pabrik', 'dikirim_pabrik']);
                    });
            })
            ->latest()
            ->paginate(12);

        return view('pages.preorder.index', compact('preorders'));
    }

    public function show(Preorder $preorder)
    {
        abort_unless(in_array($preorder->status, ['diteruskan_pabrik', 'diproses_pabrik', 'dikirim_pabrik'], true), 404);
        abort_unless(!$preorder->pabrik_user_id || (int) $preorder->pabrik_user_id === (int) auth()->id(), 403);

        return view('pages.preorder.show', compact('preorder'));
    }

    public function update(Request $request, Preorder $preorder)
    {
        abort_unless(in_array($preorder->status, ['diteruskan_pabrik', 'diproses_pabrik'], true), 422);
        abort_unless(!$preorder->pabrik_user_id || (int) $preorder->pabrik_user_id === (int) auth()->id(), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['diproses_pabrik', 'dikirim_pabrik'])],
            'catatan_pabrik' => ['nullable', 'string', 'max:2000'],
        ]);

        $preorder->update([
            'pabrik_user_id' => auth()->id(),
            'status' => $data['status'],
            'catatan_pabrik' => $data['catatan_pabrik'] ?? $preorder->catatan_pabrik,
        ]);

        return redirect()->route('pabrik.preorder.show', $preorder)->with('success', 'Status preorder berhasil diperbarui.');
    }
}
