@extends('layouts.storefront')

@section('title', 'Hubungi Kami - Manda Printing')

@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 pt-8 sm:pt-10">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight">
            Hubungi Kami
        </h1>

        <div class="mt-6 rounded-xl border border-border-subtle bg-white p-6 sm:p-7 max-w-2xl">
            <p class="text-sm sm:text-base text-navy-700 leading-relaxed">
                Manda Printing melayani cetak stiker, banner, dan suvenir (gantungan kunci, gelas, dll). Tanyakan ketersediaan atau konfirmasi pesanan langsung lewat WhatsApp.
            </p>

            <dl class="mt-5 space-y-2 text-sm text-navy-900">
                <div class="flex flex-wrap gap-1.5">
                    <dt class="font-bold">Pemilik:</dt>
                    <dd>Sulaiman Abdul Karim</dd>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <dt class="font-bold">WhatsApp:</dt>
                    <dd class="tabular-nums">0821-1174-1701</dd>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <dt class="font-bold">Email:</dt>
                    <dd>kerjainman@gmail.com</dd>
                </div>
            </dl>

            <div class="mt-6">
                <a
                    href="https://wa.me/6282111741701"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="min-h-11 px-5 inline-flex items-center justify-center rounded-lg bg-wa-500 hover:bg-wa-600 text-white text-sm font-semibold transition-colors"
                >
                    Chat via WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection
