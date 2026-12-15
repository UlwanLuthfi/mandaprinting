<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\UiPrototypeStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(
        private readonly UiPrototypeStore $store,
    ) {}

    public function index(): View
    {
        return view('admin.gallery', [
            'items' => $this->store->gallery(),
            'categories' => $this->store->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'judul' => ['required', 'string', 'max:120'],
                'kategori' => ['required', Rule::in($this->store->categories())],
                'keterangan' => ['required', 'string', 'max:400'],
            ],
            [
                'judul.required' => 'Judul foto galeri wajib diisi.',
                'keterangan.required' => 'Keterangan hasil cetak wajib diisi.',
            ],
        );

        $this->store->createGalleryItem([
            'judul' => trim($validated['judul']),
            'kategori' => $validated['kategori'],
            'keterangan' => trim($validated['keterangan']),
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Foto contoh hasil cetak berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate(
            [
                'judul' => ['required', 'string', 'max:120'],
                'kategori' => ['required', Rule::in($this->store->categories())],
                'keterangan' => ['required', 'string', 'max:400'],
            ],
            [
                'judul.required' => 'Judul foto galeri wajib diisi.',
                'keterangan.required' => 'Keterangan hasil cetak wajib diisi.',
            ],
        );

        if (! $this->store->updateGalleryItem($id, [
            'judul' => trim($validated['judul']),
            'kategori' => $validated['kategori'],
            'keterangan' => trim($validated['keterangan']),
        ])) {
            return redirect()->route('admin.gallery.index')
                ->with('error', 'Item galeri tidak ditemukan.');
        }

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if (! $this->store->deleteGalleryItem($id)) {
            return redirect()->route('admin.gallery.index')
                ->with('error', 'Item galeri tidak ditemukan.');
        }

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Item galeri berhasil dihapus.');
    }
}
