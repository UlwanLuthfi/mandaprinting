<?php

namespace App\Http\Controllers;

use App\Services\PriceCalculator;
use App\Support\UiPrototypeStore;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function __construct(
        private readonly UiPrototypeStore $store,
        private readonly PriceCalculator $calculator,
    ) {}

    public function home(Request $request): View
    {
        $selectedCategory = $this->normalizeCategory($request->query('kategori'));
        $products = $this->store->products(onlyActive: true, category: $selectedCategory);

        return view('storefront.home', [
            'categories' => $this->store->categories(),
            'selectedCategory' => $selectedCategory,
            'products' => $this->formatProductsForCards($products),
            'allProductsCount' => count($this->store->products(onlyActive: true)),
        ]);
    }

    public function catalog(Request $request): View
    {
        $selectedCategory = $this->normalizeCategory($request->query('kategori'));
        $products = $this->store->products(onlyActive: true, category: $selectedCategory);

        return view('storefront.catalog', [
            'categories' => $this->store->categories(),
            'selectedCategory' => $selectedCategory,
            'products' => $this->formatProductsForCards($products),
        ]);
    }

    public function showProduct(string $slug): View|Response
    {
        $product = $this->store->findProductBySlug($slug, onlyActive: true);

        if ($product === null) {
            return response()->view('storefront.product-unavailable', [], 404);
        }

        $firstVariation = $product['variasi'][0];
        $defaultLength = $product['jenis_harga'] === 'luas' ? 200 : null;
        $defaultWidth = $product['jenis_harga'] === 'luas' ? 100 : null;
        $defaultQuantity = $product['jenis_harga'] === 'luas' ? 2 : 1;

        $initialEstimate = $this->calculator->calculate(
            tariff: (int) $firstVariation['tarif'],
            quantity: $defaultQuantity,
            lengthCm: $defaultLength,
            widthCm: $defaultWidth,
            pricingType: $product['jenis_harga'],
            unit: $firstVariation['satuan'],
        );

        return view('storefront.product-detail', [
            'product' => $product,
            'initialEstimate' => $initialEstimate,
            'defaultLength' => $defaultLength,
            'defaultWidth' => $defaultWidth,
            'defaultQuantity' => $defaultQuantity,
        ]);
    }

    public function gallery(Request $request): View
    {
        $selectedCategory = $this->normalizeCategory($request->query('kategori'));

        return view('storefront.gallery', [
            'categories' => $this->store->categories(),
            'selectedCategory' => $selectedCategory,
            'items' => $this->store->gallery($selectedCategory),
        ]);
    }

    public function guide(): View
    {
        return view('storefront.guide', [
            'guides' => $this->store->guides(),
        ]);
    }

    public function contact(): View
    {
        return view('storefront.contact');
    }

    private function normalizeCategory(mixed $category): string
    {
        if (! is_string($category) || $category === '' || $category === 'Semua') {
            return 'Semua';
        }

        return in_array($category, $this->store->categories(), true) ? $category : 'Semua';
    }

    /**
     * @param  array<int, array<string, mixed>>  $products
     * @return array<int, array<string, mixed>>
     */
    private function formatProductsForCards(array $products): array
    {
        return array_map(function (array $product): array {
            $minVariation = $product['variasi'][0] ?? ['tarif' => 0, 'satuan' => 'per pcs'];

            foreach ($product['variasi'] as $variation) {
                if ((int) $variation['tarif'] < (int) $minVariation['tarif']) {
                    $minVariation = $variation;
                }
            }

            $unitShort = str_replace('per ', '/', $minVariation['satuan']);
            $product['harga_mulai'] = $this->calculator->formatRupiah((int) $minVariation['tarif']).' '.$unitShort;

            return $product;
        }, $products);
    }
}
