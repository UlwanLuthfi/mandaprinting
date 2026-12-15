<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('admin.gallery', [
            'items' => Gallery::query()->with(['category', 'product'])->orderBy('id')->get(),
            'categories' => Category::query()->orderBy('id')->get(),
            'products' => Product::query()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'judul' => ['required', 'string', 'max:150'],
                'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
                'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')],
                'keterangan' => ['required', 'string', 'max:500'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            ],
            [
                'judul.required' => 'Judul foto galeri wajib diisi.',
                'category_id.required' => 'Kategori foto wajib dipilih.',
                'keterangan.required' => 'Keterangan hasil cetak wajib diisi.',
                'image.image' => 'Berkas harus berupa gambar.',
                'image.mimes' => 'Format gambar yang diterima hanya JPG, PNG, dan WEBP.',
                'image.max' => 'Ukuran gambar maksimal 5 MB.',
            ],
        );

        $imagePath = null;
        if ($request->hasFile('image') && $request->file('image') !== null) {
            $imagePath = $request->file('image')->store('galleries', 'public');
        }

        Gallery::query()->create([
            'category_id' => (int) $validated['category_id'],
            'product_id' => isset($validated['product_id']) ? (int) $validated['product_id'] : null,
            'title' => trim($validated['judul']),
            'description' => trim($validated['keterangan']),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Foto contoh hasil cetak berhasil ditambahkan.');
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate(
            [
                'judul' => ['required', 'string', 'max:150'],
                'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
                'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')],
                'keterangan' => ['required', 'string', 'max:500'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            ],
            [
                'judul.required' => 'Judul foto galeri wajib diisi.',
                'category_id.required' => 'Kategori foto wajib dipilih.',
                'keterangan.required' => 'Keterangan hasil cetak wajib diisi.',
            ],
        );

        $imagePath = $gallery->image;
        if ($request->hasFile('image') && $request->file('image') !== null) {
            if ($gallery->image !== null) {
                Storage::disk('public')->delete($gallery->image);
            }
            $imagePath = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update([
            'category_id' => (int) $validated['category_id'],
            'product_id' => isset($validated['product_id']) ? (int) $validated['product_id'] : null,
            'title' => trim($validated['judul']),
            'description' => trim($validated['keterangan']),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        if ($gallery->image !== null) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Item galeri berhasil dihapus.');
    }
}
