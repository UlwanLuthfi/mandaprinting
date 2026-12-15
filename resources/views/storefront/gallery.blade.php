@extends('layouts.storefront')

@section('title', 'Galeri Hasil Cetak - Manda Printing')

@section('content')
    <section
        x-data="{
            activeItem: null,
            releaseTrap: null,
            openLightbox(item) {
                this.activeItem = item;
                this.$nextTick(() => {
                    this.releaseTrap = window.mandaTrapFocus(this.$refs.lightboxDialog, () => this.closeLightbox());
                });
            },
            closeLightbox() {
                this.activeItem = null;
                if (this.releaseTrap) {
                    this.releaseTrap();
                    this.releaseTrap = null;
                }
            }
        }"
        @keydown.escape.window="if (activeItem !== null) closeLightbox()"
        class="max-w-6xl mx-auto px-4 sm:px-6 pt-8 sm:pt-10"
    >
        <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight">
            Galeri Hasil Cetak
        </h1>

        <div class="mt-5 flex flex-wrap items-center gap-2.5" role="navigation" aria-label="Filter kategori galeri">
            @foreach (array_merge(['Semua'], $categories) as $category)
                @php
                    $isActive = $selectedCategory === $category;
                    $url = route('gallery.index', $category === 'Semua' ? [] : ['kategori' => $category]);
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

        @if ($items->isEmpty())
            <div class="mt-8 rounded-xl border border-dashed border-border-control bg-canvas p-8 text-center">
                <h2 class="text-lg font-bold text-navy-900">Belum ada foto hasil cetak pada kategori ini</h2>
                <p class="mt-1.5 text-sm text-navy-600">Pilih kategori lain untuk melihat contoh hasil cetak Manda Printing.</p>
                <div class="mt-5">
                    <a
                        href="{{ route('gallery.index') }}"
                        class="min-h-11 px-5 inline-flex items-center justify-center rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold"
                    >
                        Tampilkan Semua Foto
                    </a>
                </div>
            </div>
        @else
            <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($items as $index => $item)
                    @php
                        $categoryName = $item->category?->category_name ?? 'Banner';
                        $imageUrl = $item->image !== null
                            ? asset('storage/'.$item->image)
                            : asset(match ($categoryName) {
                                'Stiker' => 'images/product-stiker.svg',
                                'Suvenir' => 'images/product-suvenir.svg',
                                default => 'images/product-banner.svg',
                            });
                    @endphp
                    <figure class="flex flex-col">
                        <button
                            type="button"
                            @click="openLightbox(@js([
                                'judul' => $item->title,
                                'kategori' => $categoryName,
                                'keterangan' => $item->description ?? '',
                                'image' => $imageUrl,
                            ]))"
                            class="group text-left rounded-xl border-[1.5px] border-dashed border-pink-400 bg-pink-50 overflow-hidden aspect-[4/3] w-full relative hover:border-pink-600 transition-colors"
                        >
                            @if ($item->image !== null)
                                <img
                                    src="{{ $imageUrl }}"
                                    width="480"
                                    height="300"
                                    alt="{{ $item->title.' - '.$categoryName }}"
                                    class="w-full h-full object-cover"
                                />
                            @else
                                <x-product-visual
                                    :category="$categoryName"
                                    :alt="$item->title.' - '.$categoryName"
                                />
                            @endif
                            <span class="absolute top-3 left-3 rounded-md bg-white/95 border border-border-subtle px-2.5 py-1 text-xs font-bold text-pink-600">
                                Foto Hasil Cetak {{ $index + 1 }}
                            </span>
                            <span class="sr-only">Perbesar foto {{ $item->title }}</span>
                        </button>
                        <figcaption class="mt-2.5 text-sm text-navy-700 font-medium">
                            {{ $item->title }} · <span class="text-navy-600">{{ $categoryName }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @endif

        <div
            x-show="activeItem !== null"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="lightbox-title"
        >
            <div @click="closeLightbox()" class="fixed inset-0 bg-navy-950/65" aria-hidden="true"></div>

            <div
                x-ref="lightboxDialog"
                class="relative z-10 max-w-2xl w-full rounded-2xl bg-white border border-border-subtle shadow-xl p-5 sm:p-6"
            >
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span
                            class="inline-flex items-center rounded-md bg-pink-100 px-2.5 py-0.5 text-xs font-bold text-pink-600"
                            x-text="activeItem ? activeItem.kategori : ''"
                        ></span>
                        <h2 id="lightbox-title" class="mt-1.5 text-xl font-extrabold text-navy-900" x-text="activeItem ? activeItem.judul : ''"></h2>
                    </div>
                    <button
                        type="button"
                        @click="closeLightbox()"
                        aria-label="Tutup pratinjau foto"
                        class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-lg border border-border-control text-navy-900 hover:bg-surface-tint"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <div class="mt-4 aspect-[16/10] w-full rounded-xl border-[1.5px] border-dashed border-pink-400 bg-pink-50 overflow-hidden">
                    <img
                        x-show="activeItem"
                        :src="activeItem ? activeItem.image : ''"
                        width="480"
                        height="300"
                        :alt="activeItem ? activeItem.judul : ''"
                        class="w-full h-full object-cover"
                    />
                </div>

                <p class="mt-4 text-sm text-navy-700 leading-relaxed" x-text="activeItem ? activeItem.keterangan : ''"></p>
            </div>
        </div>
    </section>
@endsection
