<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\UiPrototypeStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController extends Controller
{
    public function __construct(
        private readonly UiPrototypeStore $store,
    ) {}

    public function index(): View
    {
        return view('admin.guides', [
            'guides' => $this->store->guides(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'urutan' => ['required', 'integer', 'min:1'],
                'judul' => ['required', 'string', 'max:120'],
                'konten' => ['required', 'string', 'max:600'],
            ],
            [
                'urutan.required' => 'Nomor urut wajib diisi.',
                'judul.required' => 'Judul panduan wajib diisi.',
                'konten.required' => 'Isi panduan wajib diisi.',
            ],
        );

        $this->store->createGuide([
            'urutan' => (int) $validated['urutan'],
            'judul' => trim($validated['judul']),
            'konten' => trim($validated['konten']),
        ]);

        return redirect()->route('admin.guides.index')
            ->with('status', 'Panduan file desain baru berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate(
            [
                'urutan' => ['required', 'integer', 'min:1'],
                'judul' => ['required', 'string', 'max:120'],
                'konten' => ['required', 'string', 'max:600'],
            ],
            [
                'urutan.required' => 'Nomor urut wajib diisi.',
                'judul.required' => 'Judul panduan wajib diisi.',
                'konten.required' => 'Isi panduan wajib diisi.',
            ],
        );

        if (! $this->store->updateGuide($id, [
            'urutan' => (int) $validated['urutan'],
            'judul' => trim($validated['judul']),
            'konten' => trim($validated['konten']),
        ])) {
            return redirect()->route('admin.guides.index')
                ->with('error', 'Item panduan tidak ditemukan.');
        }

        return redirect()->route('admin.guides.index')
            ->with('status', 'Panduan file desain berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if (! $this->store->deleteGuide($id)) {
            return redirect()->route('admin.guides.index')
                ->with('error', 'Item panduan tidak ditemukan.');
        }

        return redirect()->route('admin.guides.index')
            ->with('status', 'Item panduan berhasil dihapus.');
    }
}
