<?php

namespace App\Http\Requests;

use App\Enums\PriceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nama_produk' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'jenis_harga' => ['required', Rule::enum(PriceType::class)],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'aktif' => ['nullable', 'boolean'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hapus_gambar' => ['nullable', 'boolean'],
            'variasi' => ['required', 'array', 'min:1'],
            'variasi.*.id' => ['nullable', 'integer'],
            'variasi.*.nama_variasi' => ['required', 'string', 'max:100'],
            'variasi.*.tarif' => ['required', 'numeric', 'min:0'],
            'variasi.*.satuan' => ['required', 'string', 'max:20'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'gambar.image' => 'File produk harus berupa gambar.',
            'gambar.mimes' => 'Format gambar produk yang diterima hanya JPG, PNG, dan WEBP.',
            'gambar.max' => 'Ukuran gambar produk maksimal 5 MB.',
            'variasi.required' => 'Minimal harus terdapat satu variasi bahan.',
            'variasi.*.nama_variasi.required' => 'Nama bahan pada variasi wajib diisi.',
            'variasi.*.tarif.required' => 'Tarif variasi wajib diisi.',
            'variasi.*.tarif.min' => 'Tarif variasi tidak boleh negatif.',
            'variasi.*.satuan.required' => 'Satuan variasi wajib diisi.',
        ];
    }
}
