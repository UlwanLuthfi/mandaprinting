@extends('layouts.storefront')

@section('title', 'Produk Tidak Tersedia - Manda Printing')

@section('content')
    <section class="max-w-2xl mx-auto px-4 sm:px-6 py-16 text-center">
        <div class="rounded-2xl border border-border-subtle bg-canvas p-8 sm:p-10">
            <h1 class="text-2xl font-extrabold text-navy-900">Produk Tidak Tersedia</h1>
            <p class="mt-2.5 text-sm sm:text-base text-navy-600 leading-relaxed">
                Maaf, produk yang Anda cari sedang tidak aktif atau tidak ditemukan di katalog Manda Printing.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a
                    href="{{ route('catalog.index') }}"
                    class="min-h-11 px-5 inline-flex items-center justify-center rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold transition-colors"
                >
                    Lihat Katalog Produk
                </a>
                <a
                    href="{{ route('home') }}"
                    class="min-h-11 px-5 inline-flex items-center justify-center rounded-lg border border-navy-900 text-navy-900 hover:bg-surface-tint text-sm font-semibold transition-colors"
                >
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection
