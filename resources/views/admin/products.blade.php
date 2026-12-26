@extends('layouts.admin')

@section('title', 'Kelola Produk & Tarif - Admin Manda Printing')
@section('page_title', 'Kelola Produk & Tarif')

@section('page_actions')
    <button
        type="button"
        @click="$dispatch('open-product-create')"
        class="min-h-11 px-4 inline-flex items-center rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold transition-colors"
    >
        + Tambah Produk
    </button>
@endsection

@section('content')
    @php
        $defaultCategoryId = $categories->first()?->id ?? 1;
    @endphp
    <div
        x-data="{
            formOpen: false,
            deleteOpen: false,
            isEditing: false,
            formAction: '',
            deleteAction: '',
            deleteName: '',
            releaseTrap: null,
            previewUrl: '',
            existingImageUrl: '',
            removeExistingImage: false,
            imageError: '',
            form: {
                nama_produk: '',
                category_id: {{ (int) $defaultCategoryId }},
                jenis_harga: 'area',
                deskripsi: '',
                aktif: true,
                variasi: [{ id: '', nama_variasi: '', tarif: 25000, satuan: 'per m²' }]
            },
            resetImageState(existingUrl = '') {
                if (this.previewUrl && this.previewUrl.startsWith('blob:')) {
                    URL.revokeObjectURL(this.previewUrl);
                }
                this.previewUrl = '';
                this.existingImageUrl = existingUrl;
                this.removeExistingImage = false;
                this.imageError = '';
                if (this.$refs.imageInput) {
                    this.$refs.imageInput.value = '';
                }
            },
            onImageSelected(event) {
                this.imageError = '';
                const file = event.target.files?.[0];
                if (!file) {
                    if (this.previewUrl && this.previewUrl.startsWith('blob:')) {
                        URL.revokeObjectURL(this.previewUrl);
                    }
                    this.previewUrl = '';
                    return;
                }
                const allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowed.includes(file.type)) {
                    this.imageError = 'Format gambar harus JPG, PNG, atau WEBP.';
                    event.target.value = '';
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    this.imageError = 'Ukuran gambar maksimal 5 MB.';
                    event.target.value = '';
                    return;
                }
                if (this.previewUrl && this.previewUrl.startsWith('blob:')) {
                    URL.revokeObjectURL(this.previewUrl);
                }
                this.previewUrl = URL.createObjectURL(file);
                this.removeExistingImage = false;
            },
            openCreate() {
                this.isEditing = false;
                this.formAction = @js(route('admin.products.store'));
                this.form = {
                    nama_produk: '',
                    category_id: {{ (int) $defaultCategoryId }},
                    jenis_harga: 'area',
                    deskripsi: '',
                    aktif: true,
                    variasi: [{ id: '', nama_variasi: '', tarif: 25000, satuan: 'per m²' }]
                };
                this.resetImageState('');
                this.formOpen = true;
                this.$nextTick(() => {
                    this.releaseTrap = window.mandaTrapFocus(this.$refs.productModal, () => this.closeModals());
                });
            },
            openEdit(product) {
                this.isEditing = true;
                this.formAction = @js(url('/admin/produk')).replace(/\/$/, '') + '/' + product.id;
                this.form = {
                    nama_produk: product.nama_produk,
                    category_id: product.category_id,
                    jenis_harga: product.jenis_harga,
                    deskripsi: product.deskripsi,
                    aktif: Boolean(product.aktif),
                    variasi: product.variasi.map(v => ({
                        id: v.id,
                        nama_variasi: v.nama_variasi,
                        tarif: v.tarif,
                        satuan: v.satuan
                    }))
                };
                this.resetImageState(product.image_url || '');
                this.formOpen = true;
                this.$nextTick(() => {
                    this.releaseTrap = window.mandaTrapFocus(this.$refs.productModal, () => this.closeModals());
                });
            },
            openDelete(product) {
                this.deleteAction = @js(url('/admin/produk')).replace(/\/$/, '') + '/' + product.id;
                this.deleteName = product.nama_produk;
                this.deleteOpen = true;
                this.$nextTick(() => {
                    this.releaseTrap = window.mandaTrapFocus(this.$refs.deleteModal, () => this.closeModals());
                });
            },
            addVariation() {
                const defaultUnit = this.form.jenis_harga === 'area' ? 'per m²' : 'per pcs';
                this.form.variasi.push({ id: '', nama_variasi: '', tarif: 10000, satuan: defaultUnit });
            },
            removeVariation(index) {
                if (this.form.variasi.length > 1) {
                    this.form.variasi.splice(index, 1);
                }
            },
            closeModals() {
                this.formOpen = false;
                this.deleteOpen = false;
                if (this.releaseTrap) {
                    this.releaseTrap();
                    this.releaseTrap = null;
                }
            }
        }"
        @keydown.escape.window="if (formOpen || deleteOpen) closeModals()"
        @open-product-create.window="openCreate()"
    >
        <div class="rounded-xl border border-border-subtle bg-white p-4 sm:p-5">
            @if ($products->isEmpty())
                <div class="rounded-lg border border-dashed border-border-control bg-canvas p-8 text-center">
                    <p class="text-sm font-bold text-navy-900">Belum ada produk di katalog</p>
                    <p class="mt-1 text-xs text-navy-600">Tambahkan produk pertama agar pelanggan dapat melihat katalog dan menghitung estimasi.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm min-w-[700px]">
                        <thead>
                            <tr class="bg-surface-tint border-b-2 border-navy-900 text-navy-900">
                                <th scope="col" class="px-4 py-3 font-bold">Nama Produk</th>
                                <th scope="col" class="px-4 py-3 font-bold">Kategori</th>
                                <th scope="col" class="px-4 py-3 font-bold">Variasi & Tarif</th>
                                <th scope="col" class="px-4 py-3 font-bold">Status</th>
                                <th scope="col" class="px-4 py-3 font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle">
                            @foreach ($products as $product)
                                @php
                                    $minVariant = $product->minimumVariant();
                                    $minPrice = $minVariant !== null ? (float) $minVariant->price : 0;
                                    $unitShort = $minVariant !== null ? str_replace('per ', '/', $minVariant->unit) : '/pcs';
                                    $productPayload = [
                                        'id' => $product->id,
                                        'nama_produk' => $product->product_name,
                                        'category_id' => $product->category_id,
                                        'jenis_harga' => $product->price_type->value,
                                        'deskripsi' => $product->description ?? '',
                                        'image_url' => $product->image !== null ? asset('storage/'.$product->image) : '',
                                        'aktif' => $product->is_active,
                                        'variasi' => $product->variants->map(fn ($v): array => [
                                            'id' => $v->id,
                                            'nama_variasi' => $v->variant_name,
                                            'tarif' => (int) $v->price,
                                            'satuan' => $v->unit,
                                        ])->values()->all(),
                                    ];
                                @endphp
                                <tr class="hover:bg-canvas/70">
                                    <td class="px-4 py-3 font-semibold text-navy-900">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-9 shrink-0 rounded-md border border-border-subtle bg-pink-50 overflow-hidden">
                                                @if ($product->image !== null)
                                                    <img
                                                        src="{{ asset('storage/'.$product->image) }}"
                                                        width="48"
                                                        height="36"
                                                        alt="{{ $product->product_name }}"
                                                        class="w-full h-full object-cover"
                                                    />
                                                @else
                                                    <x-product-visual
                                                        :category="$product->category->category_name"
                                                        :alt="'Placeholder '.$product->product_name"
                                                    />
                                                @endif
                                            </div>
                                            <span>{{ $product->product_name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-navy-700">{{ $product->category->category_name }}</td>
                                    <td class="px-4 py-3 text-navy-700 tabular-nums">
                                        {{ $product->variants->count() }} variasi · mulai Rp {{ number_format($minPrice, 0, ',', '.') }} {{ $unitShort }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <form method="POST" action="{{ route('admin.products.toggle', $product->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                aria-pressed="{{ $product->is_active ? 'true' : 'false' }}"
                                                class="min-h-9 px-3 inline-flex items-center gap-2 rounded-lg border text-xs font-bold transition-colors {{ $product->is_active ? 'bg-[#D8F3E2] border-[#86EFAC] text-[#14532D]' : 'bg-surface-tint border-border-control text-navy-700' }}"
                                            >
                                                <span>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="openEdit(@js($productPayload))"
                                                class="min-h-10 px-3.5 rounded-lg border border-navy-900 bg-white hover:bg-surface-tint text-xs font-semibold text-navy-900"
                                            >
                                                Ubah
                                            </button>
                                            <button
                                                type="button"
                                                @click="openDelete(@js(['id' => $product->id, 'nama_produk' => $product->product_name]))"
                                                class="min-h-10 px-3.5 rounded-lg border border-navy-900 bg-white hover:bg-[#FEE2E2] hover:border-[#991B1B] hover:text-[#991B1B] text-xs font-semibold text-navy-900 transition-colors"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div
            x-show="formOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="product-modal-title"
        >
            <div @click="closeModals()" class="fixed inset-0 bg-navy-950/60" aria-hidden="true"></div>

            <div
                x-ref="productModal"
                class="relative z-10 max-w-xl w-full max-h-[90vh] overflow-y-auto rounded-2xl bg-white border border-border-subtle shadow-xl p-5 sm:p-6"
            >
                <div class="flex items-center justify-between gap-4 pb-3 border-b border-border-subtle">
                    <h2 id="product-modal-title" class="text-lg font-extrabold text-navy-900" x-text="isEditing ? 'Ubah Produk' : 'Tambah Produk'"></h2>
                    <button
                        type="button"
                        @click="closeModals()"
                        aria-label="Tutup dialog produk"
                        class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-lg text-navy-700 hover:bg-surface-tint"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" :action="formAction" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    <template x-if="isEditing">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="prod-nama" class="block text-sm font-bold text-navy-900 mb-1">Nama Produk *</label>
                            <input
                                id="prod-nama"
                                name="nama_produk"
                                type="text"
                                required
                                x-model="form.nama_produk"
                                placeholder="Contoh: Banner / Spanduk"
                                class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900"
                            />
                        </div>

                        <div>
                            <label for="prod-kategori" class="block text-sm font-bold text-navy-900 mb-1">Kategori *</label>
                            <select
                                id="prod-kategori"
                                name="category_id"
                                x-model="form.category_id"
                                class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900"
                            >
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
                        <div>
                            <label for="prod-jenis-harga" class="block text-sm font-bold text-navy-900 mb-1">Jenis Perhitungan *</label>
                            <select
                                id="prod-jenis-harga"
                                name="jenis_harga"
                                x-model="form.jenis_harga"
                                class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900"
                            >
                                <option value="area">Berbasis Luas (cm × cm ke m²)</option>
                                <option value="unit">Berbasis Satuan (per lembar / pcs)</option>
                            </select>
                        </div>

                        <label class="min-h-11 inline-flex items-center gap-2.5 text-sm font-semibold text-navy-900">
                            <input type="checkbox" name="aktif" value="1" x-model="form.aktif" class="w-4 h-4 accent-pink-500">
                            <span>Tampilkan di katalog (Aktif)</span>
                        </label>
                    </div>

                    <div>
                        <label for="prod-deskripsi" class="block text-sm font-bold text-navy-900 mb-1">Deskripsi *</label>
                        <textarea
                            id="prod-deskripsi"
                            name="deskripsi"
                            rows="2"
                            required
                            x-model="form.deskripsi"
                            placeholder="Ringkasan kegunaan dan bahan produk..."
                            class="w-full rounded-lg border border-border-control bg-white px-3 py-2 text-sm text-navy-900"
                        ></textarea>
                    </div>

                    <div>
                        <label for="prod-gambar" class="block text-sm font-bold text-navy-900 mb-1.5">Gambar Produk (opsional)</label>
                        <div class="rounded-xl border border-border-subtle bg-canvas p-3 flex flex-col sm:flex-row sm:items-center gap-3.5">
                            <div class="w-28 aspect-[4/3] shrink-0 rounded-lg border border-dashed border-pink-400 bg-white overflow-hidden flex items-center justify-center">
                                <template x-if="previewUrl !== ''">
                                    <img :src="previewUrl" width="112" height="84" alt="Pratinjau gambar baru" class="w-full h-full object-cover">
                                </template>
                                <template x-if="previewUrl === '' && existingImageUrl !== '' && !removeExistingImage">
                                    <img :src="existingImageUrl" width="112" height="84" alt="Gambar produk saat ini" class="w-full h-full object-cover">
                                </template>
                                <template x-if="previewUrl === '' && (existingImageUrl === '' || removeExistingImage)">
                                    <span class="px-2 text-center text-[11px] font-medium text-navy-500">Belum ada gambar</span>
                                </template>
                            </div>

                            <div class="flex-1 space-y-2">
                                <input
                                    x-ref="imageInput"
                                    id="prod-gambar"
                                    name="gambar"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    @change="onImageSelected($event)"
                                    class="w-full text-xs text-navy-700 file:mr-3 file:min-h-10 file:rounded-lg file:border file:border-navy-900 file:bg-white file:px-3 file:text-xs file:font-semibold file:text-navy-900 hover:file:bg-surface-tint"
                                />
                                <p class="text-xs text-navy-600">Format JPG, PNG, atau WEBP, maksimal 5 MB.</p>
                                <p x-show="imageError !== ''" x-cloak role="alert" class="text-xs font-semibold text-[#991B1B]" x-text="imageError"></p>

                                <label
                                    x-show="isEditing && existingImageUrl !== '' && previewUrl === ''"
                                    x-cloak
                                    class="inline-flex items-center gap-2 text-xs font-semibold text-[#991B1B]"
                                >
                                    <input type="checkbox" name="hapus_gambar" value="1" x-model="removeExistingImage" class="w-4 h-4 accent-[#991B1B]">
                                    <span>Hapus gambar saat ini (kembali ke placeholder)</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-sm font-bold text-navy-900">Variasi dan Tarif *</span>
                            <button
                                type="button"
                                @click="addVariation()"
                                class="min-h-9 px-3 rounded-lg border border-navy-900 text-xs font-semibold text-navy-900 hover:bg-surface-tint"
                            >
                                + Tambah Variasi
                            </button>
                        </div>

                        <div class="space-y-2.5">
                            <template x-for="(row, index) in form.variasi" :key="index">
                                <div class="grid grid-cols-12 gap-2 items-center rounded-lg border border-border-subtle bg-canvas p-2.5">
                                    <input type="hidden" :name="`variasi[${index}][id]`" :value="row.id">

                                    <div class="col-span-12 sm:col-span-5">
                                        <label :for="`var-name-${index}`" class="sr-only">Bahan variasi</label>
                                        <input
                                            :id="`var-name-${index}`"
                                            :name="`variasi[${index}][nama_variasi]`"
                                            type="text"
                                            required
                                            x-model="row.nama_variasi"
                                            placeholder="Bahan (mis. Flexi 280 gr)"
                                            class="w-full min-h-10 rounded-lg border border-border-control bg-white px-2.5 text-xs text-navy-900"
                                        />
                                    </div>

                                    <div class="col-span-6 sm:col-span-3">
                                        <label :for="`var-tarif-${index}`" class="sr-only">Tarif Rupiah</label>
                                        <input
                                            :id="`var-tarif-${index}`"
                                            :name="`variasi[${index}][tarif]`"
                                            type="number"
                                            min="1"
                                            required
                                            x-model="row.tarif"
                                            placeholder="Tarif"
                                            class="w-full min-h-10 rounded-lg border border-border-control bg-white px-2.5 text-xs text-navy-900 tabular-nums"
                                        />
                                    </div>

                                    <div class="col-span-6 sm:col-span-3">
                                        <label :for="`var-satuan-${index}`" class="sr-only">Satuan</label>
                                        <input
                                            :id="`var-satuan-${index}`"
                                            :name="`variasi[${index}][satuan]`"
                                            type="text"
                                            required
                                            x-model="row.satuan"
                                            placeholder="per m²"
                                            class="w-full min-h-10 rounded-lg border border-border-control bg-white px-2.5 text-xs text-navy-900"
                                        />
                                    </div>

                                    <div class="col-span-12 sm:col-span-1 flex justify-end">
                                        <button
                                            type="button"
                                            @click="removeVariation(index)"
                                            :disabled="form.variasi.length === 1"
                                            aria-label="Hapus baris variasi"
                                            class="min-h-9 min-w-9 inline-flex items-center justify-center rounded-lg text-navy-700 hover:bg-[#FEE2E2] hover:text-[#991B1B] disabled:opacity-40"
                                        >
                                            ×
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="pt-3 flex justify-end gap-2.5 border-t border-border-subtle">
                        <button
                            type="button"
                            @click="closeModals()"
                            class="min-h-11 px-4 rounded-lg border border-navy-900 bg-white hover:bg-surface-tint text-sm font-semibold text-navy-900"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="min-h-11 px-5 rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold"
                            x-text="isEditing ? 'Simpan Perubahan' : 'Simpan Produk'"
                        ></button>
                    </div>
                </form>
            </div>
        </div>

        <div
            x-show="deleteOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-product-title"
        >
            <div @click="closeModals()" class="fixed inset-0 bg-navy-950/60" aria-hidden="true"></div>

            <div x-ref="deleteModal" class="relative z-10 max-w-md w-full rounded-2xl bg-white border border-border-subtle shadow-xl p-6">
                <h2 id="delete-product-title" class="text-lg font-extrabold text-navy-900">Hapus Produk?</h2>
                <p class="mt-2 text-sm text-navy-600">
                    Produk <span class="font-bold text-navy-900" x-text="deleteName"></span> akan dihapus dari katalog aktif. Riwayat pesanan lama tetap aman tersimpan.
                </p>

                <form method="POST" :action="deleteAction" class="mt-5 flex justify-end gap-2.5">
                    @csrf
                    @method('DELETE')
                    <button
                        type="button"
                        @click="closeModals()"
                        class="min-h-11 px-4 rounded-lg border border-navy-900 bg-white hover:bg-surface-tint text-sm font-semibold text-navy-900"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="min-h-11 px-4 rounded-lg bg-[#991B1B] hover:bg-[#7F1D1D] text-white text-sm font-semibold"
                    >
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
