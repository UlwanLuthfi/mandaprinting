<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DesignGuide;
use App\Models\Gallery;
use App\Models\Product;
use App\Services\PriceCalculator;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function __construct(
        private readonly PriceCalculator $calculator,
    ) {}

    public function home(Request $request): View
    {
        $categories = Category::query()->orderBy('id')->get();
        $selectedCategory = $this->normalizeCategory($request->query('kategori'), $categories);

        $products = $this->queryActiveProducts($selectedCategory);

        return view('storefront.home', [
            'categories' => $categories->pluck('category_name')->all(),
            'selectedCategory' => $selectedCategory,
            'products' => $this->formatProductsForCards($products),
            'featuredCalculatorSlug' => Product::query()->active()->orderBy('id')->value('slug') ?? 'x-banner-60x160',
        ]);
    }

    public function catalog(Request $request): View
    {
        $categories = Category::query()->orderBy('id')->get();
        $selectedCategory = $this->normalizeCategory($request->query('kategori'), $categories);

        $products = $this->queryActiveProducts($selectedCategory);

        return view('storefront.catalog', [
            'categories' => $categories->pluck('category_name')->all(),
            'selectedCategory' => $selectedCategory,
            'products' => $this->formatProductsForCards($products),
        ]);
    }

    public function showProduct(string $slug): View|Response
    {
        $product = Product::query()
            ->active()
            ->with(['category', 'variants'])
            ->where('slug', $slug)
            ->first();

        if ($product === null || $product->variants->isEmpty()) {
            return response()->view('storefront.product-unavailable', [], 404);
        }

        $firstVariant = $product->variants->first();
        $isArea = $product->price_type->isArea();
        $defaultLength = $isArea ? 200 : null;
        $defaultWidth = $isArea ? 100 : null;
        $defaultQuantity = $isArea ? 2 : 1;

        $initialEstimate = $this->calculator->calculate(
            tariff: (float) $firstVariant->price,
            quantity: $defaultQuantity,
            lengthCm: $defaultLength,
            widthCm: $defaultWidth,
            pricingType: $product->price_type,
            unit: $firstVariant->unit,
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
        $categories = Category::query()->orderBy('id')->get();
        $selectedCategory = $this->normalizeCategory($request->query('kategori'), $categories);

        $items = Gallery::query()
            ->with(['category', 'product'])
            ->when($selectedCategory !== 'Semua', function ($query) use ($selectedCategory): void {
                $query->whereHas('category', fn ($q) => $q->where('category_name', $selectedCategory));
            })
            ->orderBy('id')
            ->get();

        return view('storefront.gallery', [
            'categories' => $categories->pluck('category_name')->all(),
            'selectedCategory' => $selectedCategory,
            'items' => $items,
        ]);
    }

    public function guide(): View
    {
        $guides = DesignGuide::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('storefront.guide', [
            'guides' => $guides,
        ]);
    }

    public function contact(): View
    {
        return view('storefront.contact');
    }

    /**
     * @param  Collection<int, Category>  $categories
     */
    private function normalizeCategory(mixed $category, Collection $categories): string
    {
        if (! is_string($category) || $category === '' || $category === 'Semua') {
            return 'Semua';
        }

        return $categories->contains('category_name', $category) ? $category : 'Semua';
    }

    /**
     * @return Collection<int, Product>
     */
    private function queryActiveProducts(string $selectedCategory): Collection
    {
        return Product::query()
            ->active()
            ->with(['category', 'variants'])
            ->when($selectedCategory !== 'Semua', function ($query) use ($selectedCategory): void {
                $query->whereHas('category', fn ($q) => $q->where('category_name', $selectedCategory));
            })
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  Collection<int, Product>  $products
     * @return array<int, array{
     *     id: int,
     *     slug: string,
     *     nama_produk: string,
     *     kategori: string,
     *     image: string|null,
     *     harga_mulai: string
     * }>
     */
    private function formatProductsForCards(Collection $products): array
    {
        return $products->map(function (Product $product): array {
            $minVariant = $product->minimumVariant();
            $minPrice = $minVariant !== null ? (float) $minVariant->price : 0;
            $unitShort = $minVariant !== null ? str_replace('per ', '/', $minVariant->unit) : '/pcs';

            return [
                'id' => $product->id,
                'slug' => $product->slug,
                'nama_produk' => $product->product_name,
                'kategori' => $product->category->category_name,
                'image' => $product->image,
                'harga_mulai' => $minPrice > 0
                    ? 'Mulai '.$this->calculator->formatRupiah($minPrice).' '.$unitShort
                    : 'Harga sesuai spesifikasi',
            ];
        })->all();
    }
}
