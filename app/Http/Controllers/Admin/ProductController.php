<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\UiPrototypeStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly UiPrototypeStore $store,
    ) {}

    public function index(): View
    {
        return view('admin.products', [
            'products' => $this->store->products(onlyActive: false),
            'categories' => $this->store->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProductPayload($request);
        $this->store->createProduct($validated);

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk baru berhasil ditambahkan ke katalog.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $this->validateProductPayload($request);
        $updated = $this->store->updateProduct($id, $validated);

        if (! $updated) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Produk tidak ditemukan.');
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Perubahan produk dan variasi berhasil disimpan.');
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        if (! $this->store->toggleProductStatus($id)) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Produk tidak ditemukan.');
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Status tampil produk berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if (! $this->store->deleteProduct($id)) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Produk tidak ditemukan.');
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk berhasil dihapus dari katalog.');
    }

    /**
     * @return array{
     *     nama_produk: string,
     *     kategori: string,
     *     jenis_harga: string,
     *     deskripsi: string,
     *     aktif: bool,
     *     variasi: array<int, array{id?: int|null, nama_variasi: string, tarif: int, satuan: string}>
     * }
     */
    private function validateProductPayload(Request $request): array
    {
        $validated = $request->validate(
            [
                'nama_produk' => ['required', 'string', 'max:120'],
                'kategori' => ['required', Rule::in($this->store->categories())],
                'jenis_harga' => ['required', Rule::in(['luas', 'satuan'])],
                'deskripsi' => ['required', 'string', 'max:500'],
                'aktif' => ['nullable', 'boolean'],
                'variasi' => ['required', 'array', 'min:1'],
                'variasi.*.id' => ['nullable', 'integer'],
                'variasi.*.nama_variasi' => ['required', 'string', 'max:100'],
                'variasi.*.tarif' => ['required', 'integer', 'min:1'],
                'variasi.*.satuan' => ['required', 'string', 'max:40'],
            ],
            [
                'nama_produk.required' => 'Nama produk wajib diisi.',
                'deskripsi.required' => 'Deskripsi produk wajib diisi.',
                'variasi.required' => 'Minimal harus terdapat satu variasi bahan.',
                'variasi.*.nama_variasi.required' => 'Nama bahan pada variasi wajib diisi.',
                'variasi.*.tarif.required' => 'Tarif variasi wajib diisi.',
                'variasi.*.tarif.min' => 'Tarif variasi minimal Rp 1.',
                'variasi.*.satuan.required' => 'Satuan variasi wajib diisi.',
            ],
        );

        return [
            'nama_produk' => trim($validated['nama_produk']),
            'kategori' => $validated['kategori'],
            'jenis_harga' => $validated['jenis_harga'],
            'deskripsi' => trim($validated['deskripsi']),
            'aktif' => $request->boolean('aktif'),
            'variasi' => array_values($validated['variasi']),
        ];
    }
}
