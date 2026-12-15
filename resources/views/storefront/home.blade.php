@extends('layouts.storefront')

@section('title', 'Beranda - Manda Printing')

@section('content')
    <section class="bg-gradient-to-br from-pink-100 via-pink-50 to-white border-b border-border-subtle">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-6">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-navy-900 tracking-tight leading-tight">
                    Cetak Stiker, Banner, dan Suvenir Lebih Mudah di Manda Printing
                </h1>
                <p class="mt-4 text-base text-navy-700 leading-relaxed max-w-xl">
                    Lihat katalog, hitung estimasi harga otomatis, dan pesan online tanpa harus bolak-balik chat.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a
                        href="#katalog-produk"
                        class="min-h-11 px-6 inline-flex items-center justify-center rounded-lg bg-pink-500 hover:bg-pink-600 active:bg-pink-700 text-white text-sm font-semibold transition-colors"
                    >
                        Lihat Katalog
                    </a>
                    <a
                        href="{{ route('products.show', 'banner-spanduk') }}#kalkulator"
                        class="min-h-11 px-6 inline-flex items-center justify-center rounded-lg border-[1.5px] border-navy-900 bg-white hover:bg-surface-tint text-navy-900 text-sm font-semibold transition-colors"
                    >
                        Hitung Estimasi
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-xl border-[1.5px] border-dashed border-pink-400 bg-white/80 p-2 sm:p-3">
                    <img
                        src="{{ asset('images/hero-print-preview.svg') }}"
                        width="520"
                        height="320"
                        fetchpriority="high"
                        alt="Ilustrasi contoh produk cetak banner, stiker, dan suvenir Manda Printing"
                        class="w-full h-auto rounded-lg"
                    />
                </div>
            </div>
        </div>
    </section>

    <section id="katalog-produk" class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 sm:pt-12">
        @include('storefront.partials.catalog-grid', [
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'products' => $products,
            'routeName' => 'home',
            'anchor' => '#katalog-produk',
            'headingTag' => 'h2',
        ])
    </section>
@endsection
