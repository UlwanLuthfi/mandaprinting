@extends('layouts.storefront')

@section('title', $product->product_name.' - Manda Printing')

@section('content')
    @php
        $variationsJson = $product->variants->map(fn ($v): array => [
            'id' => (int) $v->id,
            'nama_variasi' => $v->variant_name,
            'tarif' => (float) $v->price,
            'satuan' => $v->unit,
        ])->values();
        $firstVariant = $product->variants->first();
    @endphp

    <section
        x-data="{
            pricingType: @js($product->price_type->value),
            productSlug: @js($product->slug),
            variations: @js($variationsJson),
            selectedVariationId: {{ (int) ($firstVariant?->id ?? 0) }},
            lengthInput: '{{ $defaultLength ?? 100 }}',
            widthInput: '{{ $defaultWidth ?? 100 }}',
            quantityInput: '{{ $defaultQuantity }}',

            get isArea() {
                return this.pricingType === 'area';
            },
            get selectedVariation() {
                return this.variations.find(v => Number(v.id) === Number(this.selectedVariationId)) || this.variations[0];
            },
            get validationError() {
                if (this.isArea) {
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
            get hasFixedTariff() {
                return Boolean(this.selectedVariation && Number(this.selectedVariation.tarif) > 0);
            },
            get totalEstimate() {
                if (this.validationError !== '' || !this.selectedVariation || !this.hasFixedTariff) {
                    return 0;
                }
                const qty = Number(this.quantityInput);
                const tariff = Number(this.selectedVariation.tarif);
                if (this.isArea) {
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
                if (!this.hasFixedTariff) {
                    return 'Harga menyesuaikan ukuran, bahan, dan jumlah pesanan.';
                }
                const tariffText = this.formatRp(this.selectedVariation.tarif);
                const qty = Number(this.quantityInput);
                if (this.isArea) {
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
                if (this.isArea) {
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
            <span class="text-navy-900 font-semibold">{{ $product->product_name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="lg:col-span-5 space-y-4">
                <div class="aspect-[4/3] w-full rounded-xl border-[1.5px] border-dashed border-pink-400 bg-pink-50 overflow-hidden">
                    @if ($product->image !== null)
                        <img
                            src="{{ asset('storage/'.$product->image) }}"
                            width="480"
                            height="360"
                            fetchpriority="high"
                            alt="{{ $product->product_name }}"
                            class="w-full h-full object-cover"
                        />
                    @else
                        <x-product-visual
                            :category="$product->category->category_name"
                            :alt="'Pratinjau produk '.$product->product_name"
                        />
                    @endif
                </div>

                <div class="rounded-xl border border-border-subtle bg-canvas p-4 space-y-2.5 text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-navy-600 font-medium">Kategori</span>
                        <span class="font-bold text-navy-900">{{ $product->category->category_name }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-navy-600 font-medium">Sistem Hitung</span>
                        <span class="font-bold text-navy-900">
                            {{ $product->price_type->isArea() ? 'Luas (Panjang × Lebar)' : 'Per Satuan / Paket' }}
                        </span>
                    </div>
                    <div class="pt-2 border-t border-border-subtle flex flex-wrap items-center justify-between gap-2">
                        <a
                            href="{{ route('gallery.index', ['kategori' => $product->category->category_name]) }}"
                            class="text-xs font-semibold text-pink-600 hover:text-pink-700 underline underline-offset-4"
                        >
                            Lihat Contoh di Galeri
                        </a>
                        <a
                            href="{{ route('guide.index') }}"
                            class="text-xs font-semibold text-navy-700 hover:text-pink-600 underline underline-offset-4"
                        >
                            Panduan File Desain
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-6">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight">
                        {{ $product->product_name }}
                    </h1>
                    <p class="mt-2 text-sm sm:text-base text-navy-600 leading-relaxed">
                        {{ $product->description }}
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
                            @foreach ($product->variants as $variant)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-navy-900">{{ $variant->variant_name }}</td>
                                    <td class="px-4 py-3 font-semibold text-navy-900 tabular-nums">
                                        @if ((float) $variant->price > 0)
                                            Rp {{ number_format((float) $variant->price, 0, ',', '.') }}
                                            {{ str_replace('per ', '/', $variant->unit) }}
                                        @else
                                            Sesuai spesifikasi
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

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
                                @foreach ($product->variants as $variant)
                                    <option value="{{ $variant->id }}">
                                        {{ $variant->variant_name }}
                                        @if ((float) $variant->price > 0)
                                            (Rp {{ number_format((float) $variant->price, 0, ',', '.') }} {{ str_replace('per ', '/', $variant->unit) }})
                                        @else
                                            (Harga sesuai spesifikasi)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 {{ $product->price_type->isArea() ? 'sm:grid-cols-3' : 'sm:grid-cols-1' }} gap-3">
                            @if ($product->price_type->isArea())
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
                                    Jumlah ({{ str_replace('per ', '', $firstVariant?->unit ?? 'pcs') }})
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

                        <div aria-live="polite" class="rounded-xl border border-pink-400 bg-pink-100 p-4">
                            <p class="text-xs font-semibold text-navy-700">Estimasi Harga</p>
                            <p
                                class="mt-1 text-2xl sm:text-3xl font-extrabold text-navy-900 tabular-nums"
                                x-text="validationError !== '' ? 'Rp -' : (hasFixedTariff ? formatRp(totalEstimate) : 'Tanya Harga via WhatsApp')"
                            >
                                {{ $initialEstimate['total'] > 0 ? 'Rp '.number_format($initialEstimate['total'], 0, ',', '.') : 'Tanya Harga via WhatsApp' }}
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
