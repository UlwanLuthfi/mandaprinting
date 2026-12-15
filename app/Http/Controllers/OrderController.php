<?php

namespace App\Http\Controllers;

use App\Services\PriceCalculator;
use App\Support\UiPrototypeStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly UiPrototypeStore $store,
        private readonly PriceCalculator $calculator,
    ) {}

    public function create(Request $request): View
    {
        $activeProducts = $this->store->products(onlyActive: true);
        $requestedSlug = (string) $request->query('produk', 'banner-spanduk');
        $product = $this->store->findProductBySlug($requestedSlug, onlyActive: true) ?? ($activeProducts[0] ?? null);

        if ($product === null) {
            return view('storefront.product-unavailable');
        }

        $requestedVariationId = (int) $request->query('variasi', 0);
        $variation = $product['variasi'][0];
        foreach ($product['variasi'] as $item) {
            if ((int) $item['id'] === $requestedVariationId) {
                $variation = $item;
                break;
            }
        }

        $isAreaBased = $product['jenis_harga'] === 'luas';
        $lengthCm = $isAreaBased ? max(1, (float) $request->query('panjang', 200)) : null;
        $widthCm = $isAreaBased ? max(1, (float) $request->query('lebar', 100)) : null;
        $quantity = max(1, (int) $request->query('jumlah', $isAreaBased ? 2 : 1));

        $estimate = $this->calculator->calculate(
            tariff: (int) $variation['tarif'],
            quantity: $quantity,
            lengthCm: $lengthCm,
            widthCm: $widthCm,
            pricingType: $product['jenis_harga'],
            unit: $variation['satuan'],
        );

        return view('storefront.order-form', [
            'products' => $activeProducts,
            'product' => $product,
            'variation' => $variation,
            'lengthCm' => $lengthCm,
            'widthCm' => $widthCm,
            'quantity' => $quantity,
            'estimate' => $estimate,
            'formattedTotal' => $this->calculator->formatRupiah($estimate['total']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = $this->store->findProductById((int) $request->input('product_id'));

        if ($product === null || ! ($product['aktif'] ?? false)) {
            return back()
                ->withInput()
                ->withErrors(['product_id' => 'Produk yang dipilih tidak tersedia.']);
        }

        $isAreaBased = $product['jenis_harga'] === 'luas';

        $validator = Validator::make(
            $request->all(),
            [
                'nama_pelanggan' => ['required', 'string', 'max:120'],
                'no_whatsapp' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
                'product_id' => ['required', 'integer'],
                'variation_id' => ['required', 'integer'],
                'panjang_cm' => $isAreaBased ? ['required', 'numeric', 'gt:0'] : ['nullable'],
                'lebar_cm' => $isAreaBased ? ['required', 'numeric', 'gt:0'] : ['nullable'],
                'jumlah' => ['required', 'integer', 'min:1'],
                'catatan' => ['nullable', 'string', 'max:1000'],
            ],
            [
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
            ],
        );

        $validator->after(function ($validator) use ($request): void {
            if (! $request->hasFile('file_desain')) {
                return;
            }

            $file = $request->file('file_desain');
            if ($file === null || ! $file->isValid()) {
                $validator->errors()->add('file_desain', 'Berkas desain gagal diunggah.');

                return;
            }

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
        });

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        $variation = null;
        $requestedVariationId = (int) $request->input('variation_id');
        foreach ($product['variasi'] as $item) {
            if ((int) $item['id'] === $requestedVariationId) {
                $variation = $item;
                break;
            }
        }

        if ($variation === null) {
            return back()
                ->withInput()
                ->withErrors(['variation_id' => 'Variasi bahan tidak ditemukan.']);
        }

        $lengthCm = $isAreaBased ? (float) $request->input('panjang_cm') : null;
        $widthCm = $isAreaBased ? (float) $request->input('lebar_cm') : null;
        $quantity = (int) $request->input('jumlah');

        $estimate = $this->calculator->calculate(
            tariff: (int) $variation['tarif'],
            quantity: $quantity,
            lengthCm: $lengthCm,
            widthCm: $widthCm,
            pricingType: $product['jenis_harga'],
            unit: $variation['satuan'],
        );

        $uploadedFileName = null;
        if ($request->hasFile('file_desain') && $request->file('file_desain') !== null) {
            $uploadedFileName = $request->file('file_desain')->getClientOriginalName();
        }

        $order = $this->store->createOrder([
            'nama_pelanggan' => trim((string) $request->input('nama_pelanggan')),
            'no_whatsapp' => trim((string) $request->input('no_whatsapp')),
            'nama_produk' => $product['nama_produk'],
            'nama_variasi' => $variation['nama_variasi'],
            'jenis_harga' => $product['jenis_harga'],
            'panjang_cm' => $lengthCm,
            'lebar_cm' => $widthCm,
            'jumlah' => $quantity,
            'satuan' => $variation['satuan'],
            'estimasi_harga' => $estimate['total'],
            'catatan' => $request->input('catatan') !== null ? trim((string) $request->input('catatan')) : '',
            'file_desain' => $uploadedFileName,
        ]);

        return redirect()->route('orders.confirmation', $order['kode_pesanan']);
    }

    public function confirmation(string $kode): View
    {
        $order = $this->store->findOrderByCode($kode);

        if ($order === null) {
            abort(404);
        }

        $formattedPrice = $this->calculator->formatRupiah($order['estimasi_harga']);
        $unitWord = str_replace('per ', '', $order['satuan']);
        $specLine = $order['jenis_harga'] === 'luas'
            ? sprintf(
                '%s (%s) - %s × %s cm - %d pcs',
                $order['nama_produk'],
                $order['nama_variasi'],
                $this->calculator->formatDecimal((float) $order['panjang_cm']),
                $this->calculator->formatDecimal((float) $order['lebar_cm']),
                $order['jumlah'],
            )
            : sprintf(
                '%s (%s) - %d %s',
                $order['nama_produk'],
                $order['nama_variasi'],
                $order['jumlah'],
                $unitWord,
            );

        $waMessage = rawurlencode(
            "Halo Manda Printing, saya ingin konfirmasi pesanan:\n"
            ."Kode: {$order['kode_pesanan']}\n"
            ."Nama: {$order['nama_pelanggan']}\n"
            ."Pesanan: {$specLine}\n"
            ."Estimasi Harga: {$formattedPrice}",
        );

        return view('storefront.order-confirmation', [
            'order' => $order,
            'specLine' => $specLine,
            'formattedPrice' => $formattedPrice,
            'whatsappUrl' => "https://wa.me/6282111741701?text={$waMessage}",
        ]);
    }
}
