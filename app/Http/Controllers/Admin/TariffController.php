<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TariffController extends Controller
{
    public function index(): View
    {
        $tariffs = ProductVariant::query()
            ->with('product')
            ->whereHas('product', fn ($query) => $query->whereNull('deleted_at'))
            ->orderBy('product_id')
            ->orderBy('id')
            ->get();

        return view('admin.tariffs', [
            'tariffs' => $tariffs,
        ]);
    }

    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $validated = $request->validate(
            [
                'tarif' => ['required', 'numeric', 'min:1'],
            ],
            [
                'tarif.required' => 'Tarif wajib diisi.',
                'tarif.numeric' => 'Tarif harus berupa angka.',
                'tarif.min' => 'Tarif minimal Rp 1.',
            ],
        );

        $variant->update(['price' => (float) $validated['tarif']]);

        return redirect()->route('admin.tariffs.index')
            ->with('status', 'Tarif berhasil diperbarui dan langsung aktif di kalkulator estimasi.');
    }
}
