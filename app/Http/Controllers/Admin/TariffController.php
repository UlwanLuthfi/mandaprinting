<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\UiPrototypeStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TariffController extends Controller
{
    public function __construct(
        private readonly UiPrototypeStore $store,
    ) {}

    public function index(): View
    {
        return view('admin.tariffs', [
            'tariffs' => $this->store->allTariffs(),
        ]);
    }

    public function update(Request $request, int $variationId): RedirectResponse
    {
        $validated = $request->validate(
            [
                'tarif' => ['required', 'integer', 'min:1'],
            ],
            [
                'tarif.required' => 'Tarif wajib diisi.',
                'tarif.integer' => 'Tarif harus berupa angka bulat.',
                'tarif.min' => 'Tarif minimal Rp 1.',
            ],
        );

        if (! $this->store->updateTariff($variationId, (int) $validated['tarif'])) {
            return redirect()->route('admin.tariffs.index')
                ->with('error', 'Variasi bahan tidak ditemukan.');
        }

        return redirect()->route('admin.tariffs.index')
            ->with('status', 'Tarif berhasil diperbarui dan langsung aktif di kalkulator estimasi.');
    }
}
