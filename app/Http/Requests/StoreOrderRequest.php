<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
{
    private ?Product $resolvedProduct = null;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $product = $this->selectedProduct();
        $isAreaBased = $product?->price_type->isArea() ?? true;

        return [
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_whatsapp' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'product_id' => ['required', 'integer'],
            'variation_id' => ['required', 'integer'],
            'panjang_cm' => $isAreaBased ? ['required', 'numeric', 'gt:0'] : ['nullable'],
            'lebar_cm' => $isAreaBased ? ['required', 'numeric', 'gt:0'] : ['nullable'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_pelanggan.required' => 'Nama lengkap wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid (gunakan angka 9-20 digit).',
            'panjang_cm.required' => 'Panjang cetak wajib diisi.',
            'panjang_cm.numeric' => 'Panjang harus berupa angka.',
            'panjang_cm.gt' => 'Panjang harus lebih dari 0 cm.',
            'lebar_cm.required' => 'Lebar cetak wajib diisi.',
            'lebar_cm.numeric' => 'Lebar harus berupa angka.',
            'lebar_cm.gt' => 'Lebar harus lebih dari 0 cm.',
            'jumlah.required' => 'Jumlah pesanan wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah minimal 1.',
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $product = $this->selectedProduct();

                if ($product === null) {
                    $validator->errors()->add('product_id', 'Produk yang dipilih tidak tersedia.');

                    return;
                }

                $variantExists = $product->variants->contains('id', $this->integer('variation_id'));
                if (! $variantExists) {
                    $validator->errors()->add('variation_id', 'Variasi bahan tidak ditemukan untuk produk ini.');
                }

                if (! $this->hasFile('file_desain')) {
                    return;
                }

                $file = $this->file('file_desain');
                if ($file === null || ! $file->isValid()) {
                    $validator->errors()->add('file_desain', 'Berkas desain gagal diunggah.');

                    return;
                }

                // CorelDRAW (.cdr) MIME signatures vary by version, so validate extension explicitly.
                $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'cdr'];
                $extension = strtolower($file->getClientOriginalExtension());
                if (! in_array($extension, $allowedExtensions, true)) {
                    $validator->errors()->add(
                        'file_desain',
                        'Format file tidak didukung. Hanya PDF, JPG, PNG, dan CDR yang diterima.',
                    );
                }

                $maxBytes = 20 * 1024 * 1024;
                if ($file->getSize() > $maxBytes) {
                    $validator->errors()->add(
                        'file_desain',
                        'Ukuran file melebihi batas maksimal 20 MB.',
                    );
                }
            },
        ];
    }

    public function selectedProduct(): ?Product
    {
        if ($this->resolvedProduct === null && $this->filled('product_id')) {
            $this->resolvedProduct = Product::query()
                ->active()
                ->with('variants')
                ->find($this->integer('product_id'));
        }

        return $this->resolvedProduct;
    }
}
