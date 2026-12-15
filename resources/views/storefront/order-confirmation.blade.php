@extends('layouts.storefront')

@section('title', 'Konfirmasi Pesanan '.$order->order_code.' - Manda Printing')

@section('content')
    <section
        x-data="{
            copied: false,
            async copyCode() {
                try {
                    await navigator.clipboard.writeText(@js($order->order_code));
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2500);
                } catch (_) {
                    this.copied = false;
                }
            }
        }"
        class="max-w-xl mx-auto px-4 sm:px-6 pt-10 sm:pt-14 text-center"
    >
        <div class="mx-auto w-16 h-16 rounded-full bg-[#D8F3E2] text-[#14532D] inline-flex items-center justify-center">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M5 13L9 17L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight">
            Pesanan Berhasil Dikirim
        </h1>
        <p class="mt-2 text-sm text-navy-600">
            Simpan kode pesanan Anda untuk konfirmasi.
        </p>

        <div class="mt-6 rounded-xl border border-pink-400 bg-pink-100 p-5 sm:p-6">
            <p class="text-xs font-semibold text-navy-700">Kode Pesanan</p>
            <p class="mt-1 font-mono text-2xl sm:text-3xl font-bold text-navy-900 tracking-wide">
                {{ $order->order_code }}
            </p>
            <div class="mt-3 flex items-center justify-center gap-2">
                <button
                    type="button"
                    @click="copyCode()"
                    class="min-h-11 px-4 inline-flex items-center rounded-lg border border-navy-900 bg-white hover:bg-surface-tint text-xs font-semibold text-navy-900 transition-colors"
                >
                    <span x-show="!copied">Salin Kode</span>
                    <span x-show="copied" x-cloak>Kode Disalin</span>
                </button>
            </div>
            <p class="sr-only" aria-live="polite" x-text="copied ? 'Kode pesanan disalin ke papan klip' : ''"></p>
        </div>

        <div class="mt-5 rounded-xl border border-border-subtle bg-white p-5 sm:p-6 text-left space-y-2.5 text-sm">
            <h2 class="text-base font-bold text-navy-900">Ringkasan Pesanan</h2>
            <p class="text-navy-700">{{ $specLine }}</p>
            <p class="text-navy-900 tabular-nums">
                Estimasi harga: <span class="font-extrabold">{{ $formattedPrice }}</span>
            </p>
            @if ($order->design_file_original_name !== null)
                <p class="text-navy-700">
                    File desain: <span class="font-semibold">{{ $order->design_file_original_name }}</span>
                </p>
            @endif
            <div class="pt-1 flex items-center gap-2">
                <span class="text-navy-700">Status:</span>
                <x-status-badge :status="$order->status->value" />
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a
                href="{{ $whatsappUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="min-h-11 px-5 inline-flex items-center justify-center rounded-lg bg-wa-500 hover:bg-wa-600 text-white text-sm font-semibold transition-colors"
            >
                Konfirmasi via WhatsApp
            </a>
            <a
                href="{{ route('home') }}"
                class="min-h-11 px-5 inline-flex items-center justify-center rounded-lg border-[1.5px] border-navy-900 bg-white hover:bg-surface-tint text-navy-900 text-sm font-semibold transition-colors"
            >
                Kembali ke Beranda
            </a>
        </div>
    </section>
@endsection
