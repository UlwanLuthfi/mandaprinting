@props([
    'categories',
    'selectedCategory',
    'products',
    'routeName' => 'catalog.index',
    'anchor' => '',
    'headingTag' => 'h1',
])

<div>
    <{{ $headingTag }} class="text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight">
        Katalog Produk
    </{{ $headingTag }}>

    <div class="mt-5 flex flex-wrap items-center gap-2.5" role="navigation" aria-label="Filter kategori produk">
        @php
            $filterOptions = array_merge(['Semua'], $categories);
        @endphp
        @foreach ($filterOptions as $category)
            @php
                $isActive = $selectedCategory === $category;
                $url = route($routeName, $category === 'Semua' ? [] : ['kategori' => $category]).$anchor;
            @endphp
            <a
                href="{{ $url }}"
                @if ($isActive) aria-current="true" @endif
                class="min-h-11 px-4 inline-flex items-center rounded-full border text-sm font-semibold transition-colors {{ $isActive ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-navy-900 border-navy-900 hover:bg-surface-tint' }}"
            >
                {{ $category }}
            </a>
        @endforeach
    </div>

    @if (count($products) === 0)
        <div class="mt-8 rounded-xl border border-dashed border-border-control bg-canvas p-8 text-center">
            <h3 class="text-lg font-bold text-navy-900">Belum ada produk aktif di kategori ini</h3>
            <p class="mt-1.5 text-sm text-navy-600">
                Produk pada kategori {{ $selectedCategory }} sedang tidak aktif atau belum ditambahkan.
            </p>
            <div class="mt-5">
                <a
                    href="{{ route($routeName).$anchor }}"
                    class="min-h-11 px-5 inline-flex items-center justify-center rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold transition-colors"
                >
                    Tampilkan Semua Produk
                </a>
            </div>
        </div>
    @else
        <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($products as $product)
                <article class="bg-white border border-border-subtle rounded-xl p-5 flex flex-col transition-shadow hover:shadow-md">
                    <div class="aspect-[16/10] w-full rounded-lg border-[1.5px] border-dashed border-pink-400 bg-pink-50 overflow-hidden">
                        @if (!empty($product['image']))
                            <img
                                src="{{ asset('storage/'.$product['image']) }}"
                                width="480"
                                height="300"
                                alt="{{ $product['nama_produk'] }}"
                                class="w-full h-full object-cover"
                            />
                        @else
                            <x-product-visual
                                :category="$product['kategori']"
                                :alt="'Ilustrasi placeholder untuk '.$product['nama_produk']"
                            />
                        @endif
                    </div>

                    <div class="mt-4 flex-1 flex flex-col">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-base font-bold text-navy-900">{{ $product['nama_produk'] }}</h3>
                            <span class="shrink-0 rounded-md bg-surface-tint px-2 py-0.5 text-xs font-semibold text-navy-700">
                                {{ $product['kategori'] }}
                            </span>
                        </div>

                        <p class="mt-1 text-sm text-navy-600 line-clamp-2">
                            Pilihan bahan dan ukuran tersedia
                        </p>

                        <p class="mt-3 text-base font-extrabold text-pink-500 tabular-nums">
                            {{ $product['harga_mulai'] }}
                        </p>

                        <div class="mt-4 pt-1">
                            <a
                                href="{{ route('products.show', $product['slug']) }}"
                                class="min-h-11 px-4 inline-flex items-center justify-center rounded-lg bg-pink-500 hover:bg-pink-600 active:bg-pink-700 text-white text-sm font-semibold transition-colors"
                            >
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
