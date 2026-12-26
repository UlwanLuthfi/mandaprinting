<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products', [
            'products' => Product::query()->with(['category', 'variants'])->orderBy('id')->get(),
            'categories' => Category::query()->orderBy('id')->get(),
        ]);
    }

    public function store(SaveProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = null;
        if ($request->hasFile('gambar') && $request->file('gambar') !== null) {
            $imagePath = $request->file('gambar')->store('products', 'public');
        }

        DB::transaction(function () use ($validated, $request, $imagePath): void {
            $product = Product::query()->create([
                'category_id' => (int) $validated['category_id'],
                'product_name' => trim($validated['nama_produk']),
                'slug' => $this->uniqueSlug($validated['nama_produk']),
                'description' => trim($validated['deskripsi']),
                'image' => $imagePath,
                'price_type' => $validated['jenis_harga'],
                'is_active' => $request->boolean('aktif'),
            ]);

            foreach ($validated['variasi'] as $row) {
                $product->variants()->create([
                    'variant_name' => trim($row['nama_variasi']),
                    'price' => (float) $row['tarif'],
                    'unit' => trim($row['satuan']),
                ]);
            }
        });

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk baru berhasil ditambahkan ke katalog.');
    }

    public function update(SaveProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = $product->image;
        if ($request->boolean('hapus_gambar') && $imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('gambar') && $request->file('gambar') !== null) {
            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('gambar')->store('products', 'public');
        }

        DB::transaction(function () use ($product, $validated, $request, $imagePath): void {
            $product->update([
                'category_id' => (int) $validated['category_id'],
                'product_name' => trim($validated['nama_produk']),
                'description' => trim($validated['deskripsi']),
                'image' => $imagePath,
                'price_type' => $validated['jenis_harga'],
                'is_active' => $request->boolean('aktif'),
            ]);

            $keptIds = [];
            foreach ($validated['variasi'] as $row) {
                $variantId = isset($row['id']) && (int) $row['id'] > 0 ? (int) $row['id'] : null;
                $variantName = trim($row['nama_variasi']);

                $variant = $variantId !== null
                    ? $product->variants()->withTrashed()->find($variantId)
                    : $product->variants()->withTrashed()->where('variant_name', $variantName)->first();

                if ($variant !== null) {
                    $variant->fill([
                        'variant_name' => $variantName,
                        'price' => (float) $row['tarif'],
                        'unit' => trim($row['satuan']),
                        'deleted_at' => null,
                    ]);
                    $variant->save();
                } else {
                    $variant = $product->variants()->create([
                        'variant_name' => $variantName,
                        'price' => (float) $row['tarif'],
                        'unit' => trim($row['satuan']),
                    ]);
                }

                $keptIds[] = $variant->id;
            }

            $product->variants()->whereNotIn('id', $keptIds)->delete();
        });

        return redirect()->route('admin.products.index')
            ->with('status', 'Perubahan produk dan variasi berhasil disimpan.');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return redirect()->route('admin.products.index')
            ->with('status', 'Status tampil produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk berhasil dihapus dari katalog.');
    }

    private function uniqueSlug(string $productName): string
    {
        $base = Str::slug($productName);
        $slug = $base;
        $counter = 2;

        while (Product::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
