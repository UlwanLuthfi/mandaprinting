@extends('layouts.storefront')

@section('title', 'Panduan Menyiapkan File Desain Cetak - Manda Printing')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-8 sm:pt-10">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight">
            Panduan Menyiapkan File Desain Cetak
        </h1>

        <div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-6 space-y-4">
                @forelse ($guides as $guide)
                    <article class="rounded-xl border border-border-subtle bg-white p-5">
                        <h2 class="text-base font-bold text-navy-900">
                            {{ $guide->sort_order }}. {{ $guide->title }}
                        </h2>
                        <p class="mt-1.5 text-sm text-navy-600 leading-relaxed">
                            {{ $guide->content }}
                        </p>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-border-control bg-canvas p-6 text-center">
                        <p class="text-sm font-semibold text-navy-900">Panduan file desain belum tersedia.</p>
                        <p class="mt-1 text-xs text-navy-600">Hubungi admin Manda Printing via WhatsApp untuk bantuan format file.</p>
                    </div>
                @endforelse
            </div>

            <aside class="lg:col-span-6 rounded-xl border border-border-subtle bg-white p-5 sm:p-6">
                <h2 class="text-base font-bold text-navy-900">Contoh Benar vs Salah</h2>

                <div class="mt-4 overflow-hidden rounded-xl border border-border-subtle bg-pink-50">
                    <img
                        src="{{ asset('images/contoh-panduan-benar-salah.jpg') }}"
                        width="1152"
                        height="864"
                        alt="Contoh perbandingan file desain beresolusi rendah yang salah dan file highres atau vector yang benar dari Manda Printing"
                        class="w-full h-auto block"
                    />
                </div>

                <p class="mt-4 text-sm text-navy-600 leading-relaxed">
                    Gambar beresolusi rendah akan tampak pecah saat diperbesar untuk cetak maupun sablon.
                </p>

                <div class="mt-5">
                    <a
                        href="https://wa.me/6282111741701?text={{ rawurlencode('Halo Manda Printing, saya ingin konsultasi mengenai kesiapan file desain sebelum mencetak.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="min-h-11 px-5 inline-flex items-center justify-center rounded-lg bg-pink-500 hover:bg-pink-600 active:bg-pink-700 text-white text-sm font-semibold transition-colors"
                    >
                        Tanya via WhatsApp
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
