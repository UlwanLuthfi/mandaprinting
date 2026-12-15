@extends('layouts.storefront')

@section('title', $product['nama_produk'].' - Manda Printing')

@section('content')
    @php
        $variationsJson = collect($product['variasi'])->map(fn ($v) => [
            'id' => (int) $v['id'],
            'nama_variasi' => $v['nama_variasi'],
            'tarif' => (int) $v['tarif'],
            'satuan' => $v['satuan'],
        ])->values();
    @endphp

    <section
        x-data="{
            activeThumb: 0,
            thumbs: [
                { label: 'Foto Produk Utama', tag: 'Tampak Utama' },
                { label: 'Foto 2', tag: 'Detail Bahan' },
                { label: 'Foto 3', tag: 'Contoh Ukuran' },
                { label: 'Foto 4', tag: 'Hasil Finishing' },
            ],
            pricingType: @js($product['jenis_harga']),
            productSlug: @js($product['slug']),
            variations: @js($variationsJson),
            selectedVariationId: {{ (int) ($product['variasi'][0]['id'] ?? 0) }},
            lengthInput: '{{ $defaultLength ?? 100 }}',
            widthInput: '{{ $defaultWidth ?? 100 }}',
            quantityInput: '{{ $defaultQuantity }}',

            get selectedVariation() {
                return this.variations.find(v => Number(v.id) === Number(this.selectedVariationId)) || this.variations[0];
            },
            get validationError() {
                if (this.pricingType === 'luas') {
                    const p = Number(this.lengthInput);
                    const l = Number(this.widthInput);
                    if (this.lengthInput === '' || Number.isNaN(p)) {
                        return 'Masukan panjang harus berupa angka.';
                    }
                    if (p <= 0) {
                        return 'Panjang harus lebih dari 0 cm.';
                    }
                    if (this.widthInput === '' || Number.isNaN(l)) {
                        return 'Masukan lebar harus berupa angka.';
                    }
                    if (l <= 0) {
                        return 'Lebar harus lebih dari 0 cm.';
                    }
                }
                const qty = Number(this.quantityInput);
                if (this.quantityInput === '' || Number.isNaN(qty) || !Number.isInteger(qty)) {
                    return 'Jumlah pesanan harus berupa angka bulat.';
                }
                if (qty < 1) {
                    return 'Jumlah minimal 1.';
                }
                return '';
            },
            get totalEstimate() {
                if (this.validationError !== '' || !this.selectedVariation) {
                    return 0;
                }
                const qty = Number(this.quantityInput);
                const tariff = Number(this.selectedVariation.tarif);
                if (this.pricingType === 'luas') {
                    const lm = Number(this.lengthInput) / 100;
                    const wm = Number(this.widthInput) / 100;
                    return Math.round(lm * wm * tariff * qty);
                }
                return Math.round(tariff * qty);
            },
            formatRp(amount) {
                return 'Rp ' + Number(amount).toLocaleString('id-ID');
            },
            formatNum(value) {
                return Number(value).toLocaleString('id-ID', { maximumFractionDigits: 2 });
            },
            get breakdownText() {
                if (this.validationError !== '' || !this.selectedVariation) {
                    return 'Perbaiki isian ukuran atau jumlah di atas.';
                }
                const tariffText = this.formatRp(this.selectedVariation.tarif);
                const qty = Number(this.quantityInput);
                if (this.pricingType === 'luas') {
                    const lm = this.formatNum(Number(this.lengthInput) / 100);
                    const wm = this.formatNum(Number(this.widthInput) / 100);
                    return `${lm} m × ${wm} m × ${tariffText} × ${qty} pcs`;
                }
                const unitWord = this.selectedVariation.satuan.replace('per ', '');
                return `${tariffText} × ${qty} ${unitWord}`;
            },
            get orderUrl() {
                const params = new URLSearchParams({
                    produk: this.productSlug,
                    variasi: String(this.selectedVariationId),
                    jumlah: String(this.quantityInput),
                });
                if (this.pricingType === 'luas') {
                    params.set('panjang', String(this.lengthInput));
                    params.set('lebar', String(this.widthInput));
                }
                return '{{ route('orders.create') }}?' + params.toString();
            }
        }"
        class="max-w-6xl mx-auto px-4 sm:px-6 pt-8"
    >
        <nav aria-label="Breadcrumb" class="text-sm text-navy-600 mb-6 flex items-center gap-2">
            <a href="{{ route('catalog.index') }}" class="hover:text-pink-500 underline-offset-4 hover:underline font-medium">Katalog</a>
            <span aria-hidden="true">&gt;</span>
            <span class="text-navy-900 font-semibold">{{ $product['nama_produk'] }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <!-- Left Visual Showcase -->
            <div class="lg:col-span-6 space-y-4">
                <div class="relative aspect-[4/3] w-full rounded-xl border-[1.5px] border-dashed border-pink-400 bg-pink-50 overflow-hidden">
                    <x-product-visual
                        :category="$product['kategori']"
                        :alt="'Pratinjau produk '.$product['nama_produk']"
                    />
                    <div class="absolute bottom-3 left-3 rounded-md bg-white/95 border border-border-subtle px-3 py-1.5 text-xs font-semibold text-navy-900">
                        <span x-text="thumbs[activeThumb].label">Foto Produk Utama</span>
                        <span class="text-navy-600"> · </span>
                        <span x-text="thumbs[activeThumb].tag" class="text-pink-500">Tampak Utama</span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <template x-for="(thumb, idx) in thumbs.slice(1)" :key="idx">
                        <button
                            type="button"
                            @click="activeThumb = idx + 1"
                            :aria-pressed="(activeThumb === idx + 1).toString()"
                            :class="activeThumb === idx + 1 ? 'border-pink-500 ring-2 ring-pink-500/20 bg-pink-100/50' : 'border-pink-400 bg-white hover:bg-pink-50'"
                            class="min-h-20 rounded-xl border-[1.5px] border-dashed p-3 flex flex-col items-center justify-center text-center transition-colors"
                        >
                            <span class="text-xs font-bold text-pink-600" x-text="thumb.label"></span>
                            <span class="text-[11px] text-navy-600 mt-0.5" x-text="thumb.tag"></span>
                        </button>
                    </template>
                </div>

                <div class="flex justify-start">
                    <button
                        type="button"
                        x-show="activeThumb !== 0"
                        x-cloak
                        @click="activeThumb = 0"
                        class="min-h-11 px-3 text-xs font-semibold text-navy-700 hover:text-pink-500 underline underline-offset-4"
                    >
                        Kembali ke Foto Produk Utama
                    </button>
                </div>
            </div>

            <!-- Right Specs, Tariff Table, and Live Calculator -->
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight">
                        {{ $product['nama_produk'] }}
                    </h1>
                    <p class="mt-2 text-sm sm:text-base text-navy-600 leading-relaxed">
                        {{ $product['deskripsi'] }}
                    </p>
                </div>

                <div class="overflow-x-auto rounded-xl border border-border-subtle">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-surface-tint border-b-2 border-navy-900 text-navy-900">
                                <th scope="col" class="px-4 py-3 font-bold">Bahan</th>
                                <th scope="col" class="px-4 py-3 font-bold">Tarif</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle bg-white">
                            @foreach ($product['variasi'] as $variation)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-navy-900">{{ $variation['nama_variasi'] }}</td>
                                    <td class="px-4 py-3 font-semibold text-navy-900 tabular-nums">
                                        Rp {{ number_format((int) $variation['tarif'], 0, ',', '.') }}
                                        {{ str_replace('per ', '/', $variation['satuan']) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Live Calculator -->
                <section id="kalkulator" aria-labelledby="kalkulator-heading" class="rounded-xl border border-border-subtle bg-white p-5 sm:p-6">
                    <h2 id="kalkulator-heading" class="text-lg font-bold text-navy-900">
                        Kalkulator Estimasi Harga
                    </h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label for="calc-variasi" class="block text-sm font-semibold text-navy-900 mb-1.5">
                                Bahan / Variasi
                            </label>
                            <select
                                id="calc-variasi"
                                x-model="selectedVariationId"
                                class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900 font-medium"
                            >
                                @foreach ($product['variasi'] as $variation)
                                    <option value="{{ $variation['id'] }}">
                                        {{ $variation['nama_variasi'] }} (Rp {{ number_format((int) $variation['tarif'], 0, ',', '.') }} {{ str_replace('per ', '/', $variation['satuan']) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 {{ $product['jenis_harga'] === 'luas' ? 'sm:grid-cols-3' : 'sm:grid-cols-1' }} gap-3">
                            @if ($product['jenis_harga'] === 'luas')
                                <div>
                                    <label for="calc-panjang" class="block text-sm font-semibold text-navy-900 mb-1.5">
                                        Panjang (cm)
                                    </label>
                                    <input
                                        id="calc-panjang"
                                        type="number"
                                        step="any"
                                        min="1"
                                        x-model="lengthInput"
                                        class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900 tabular-nums"
                                    />
                                </div>
                                <div>
                                    <label for="calc-lebar" class="block text-sm font-semibold text-navy-900 mb-1.5">
                                        Lebar (cm)
                                    </label>
                                    <input
                                        id="calc-lebar"
                                        type="number"
                                        step="any"
                                        min="1"
                                        x-model="widthInput"
                                        class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900 tabular-nums"
                                    />
                                </div>
                            @endif

                            <div>
                                <label for="calc-jumlah" class="block text-sm font-semibold text-navy-900 mb-1.5">
                                    Jumlah ({{ str_replace('per ', '', $product['variasi'][0]['satuan'] ?? 'pcs') }})
                                </label>
                                <input
                                    id="calc-jumlah"
                                    type="number"
                                    step="1"
                                    min="1"
                                    x-model="quantityInput"
                                    class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900 tabular-nums"
                                />
                            </div>
                        </div>

                        <div
                            x-show="validationError !== ''"
                            x-cloak
                            role="alert"
                            class="rounded-lg border border-[#FCA5A5] bg-[#FEE2E2] px-3.5 py-2.5 text-sm font-medium text-[#991B1B]"
                            x-text="validationError"
                        ></div>

                        <div
                            aria-live="polite"
                            class="rounded-xl border border-pink-400 bg-pink-100 p-4"
                        >
                            <p class="text-xs font-semibold text-navy-700">Estimasi Harga</p>
                            <p
                                class="mt-1 text-2xl sm:text-3xl font-extrabold text-navy-900 tabular-nums"
                                x-text="validationError === '' ? formatRp(totalEstimate) : 'Rp -'"
                            >
                                Rp {{ number_format($initialEstimate['total'], 0, ',', '.') }}
                            </p>
                            <p
                                class="mt-1 text-xs font-medium text-navy-700 tabular-nums"
                                x-text="breakdownText"
                            >
                                {{ $initialEstimate['breakdown'] }}
                            </p>
                        </div>

                        <div class="pt-1 flex flex-wrap items-center gap-3">
                            <template x-if="validationError === ''">
                                <a
                                    :href="orderUrl"
                                    class="min-h-11 px-6 inline-flex items-center justify-center rounded-lg bg-pink-500 hover:bg-pink-600 active:bg-pink-700 text-white text-sm font-semibold transition-colors"
                                >
                                    Pesan Sekarang
                                </a>
                            </template>
                            <template x-if="validationError !== ''">
                                <button
                                    type="button"
                                    disabled
                                    aria-disabled="true"
                                    class="min-h-11 px-6 inline-flex items-center justify-center rounded-lg bg-navy-600/30 text-navy-700 text-sm font-semibold"
                                >
                                    Pesan Sekarang
                                </button>
                            </template>

                            <a
                                href="{{ route('guide.index') }}"
                                class="min-h-11 px-4 inline-flex items-center text-sm font-semibold text-navy-900 hover:text-pink-500 underline underline-offset-4"
                            >
                                Baca Panduan File Desain
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection
