@extends('layouts.storefront')

@section('title', 'Formulir Pemesanan - Manda Printing')

@section('content')
    @php
        $unitWord = str_replace('per ', '', $variation['satuan']);
    @endphp

    <section class="max-w-4xl mx-auto px-4 sm:px-6 pt-8 sm:pt-10">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight">
            Formulir Pemesanan
        </h1>

        <div class="mt-6 rounded-xl border border-pink-400 bg-pink-100 p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-navy-900">Ringkasan Spesifikasi</h2>
                    <p class="mt-1.5 text-sm text-navy-900">
                        Produk: <span class="font-bold">{{ $product['nama_produk'] }}</span>
                        <span aria-hidden="true" class="mx-1.5 text-navy-600">|</span>
                        Bahan: <span class="font-bold">{{ $variation['nama_variasi'] }}</span>
                    </p>
                    <p class="mt-1 text-sm text-navy-900 tabular-nums">
                        @if ($product['jenis_harga'] === 'luas')
                            Ukuran: <span class="font-bold">{{ $lengthCm }} cm × {{ $widthCm }} cm</span>
                            <span aria-hidden="true" class="mx-1.5 text-navy-600">|</span>
                        @endif
                        Jumlah: <span class="font-bold">{{ $quantity }} {{ $unitWord }}</span>
                        <span aria-hidden="true" class="mx-1.5 text-navy-600">|</span>
                        Estimasi: <span class="font-extrabold text-navy-900">{{ $formattedTotal }}</span>
                    </p>
                </div>
                <a
                    href="{{ route('products.show', $product['slug']) }}#kalkulator"
                    class="min-h-11 px-3 inline-flex items-center text-xs font-bold text-pink-600 hover:text-pink-700 underline underline-offset-4"
                >
                    Ubah Spesifikasi
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-5 rounded-xl border border-[#FCA5A5] bg-[#FEE2E2] px-4 py-3.5 text-sm text-[#991B1B]">
                <p class="font-bold">Pesanan belum dapat dikirim. Periksa kolom berikut:</p>
                <ul class="mt-1 list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('orders.store') }}"
            enctype="multipart/form-data"
            novalidate
            x-data="{
                submitting: false,
                dragging: false,
                fileName: '',
                fileSizeLabel: '',
                fileError: '',
                validateFile(file) {
                    this.fileError = '';
                    if (!file) {
                        this.fileName = '';
                        this.fileSizeLabel = '';
                        return;
                    }
                    const ext = file.name.split('.').pop()?.toLowerCase() || '';
                    const allowed = ['pdf', 'jpg', 'jpeg', 'png', 'cdr'];
                    if (!allowed.includes(ext)) {
                        this.fileError = 'Format file tidak didukung. Hanya PDF, JPG, PNG, dan CDR yang diterima.';
                        this.fileName = '';
                        this.fileSizeLabel = '';
                        this.$refs.fileInput.value = '';
                        return;
                    }
                    const maxBytes = 20 * 1024 * 1024;
                    if (file.size > maxBytes) {
                        this.fileError = 'Ukuran file melebihi batas maksimal 20 MB.';
                        this.fileName = '';
                        this.fileSizeLabel = '';
                        this.$refs.fileInput.value = '';
                        return;
                    }
                    this.fileName = file.name;
                    const mb = file.size / (1024 * 1024);
                    this.fileSizeLabel = mb >= 1 ? `${mb.toFixed(2)} MB` : `${Math.max(1, Math.round(file.size / 1024))} KB`;
                },
                clearFile() {
                    this.fileName = '';
                    this.fileSizeLabel = '';
                    this.fileError = '';
                    this.$refs.fileInput.value = '';
                },
                handleDrop(event) {
                    this.dragging = false;
                    const files = event.dataTransfer?.files;
                    if (!files || files.length === 0) {
                        return;
                    }
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    this.$refs.fileInput.files = dt.files;
                    this.validateFile(files[0]);
                }
            }"
            @submit="submitting = true"
            class="mt-6 rounded-xl border border-border-subtle bg-white p-5 sm:p-7 space-y-5"
        >
            @csrf
            <input type="hidden" name="product_id" value="{{ $product['id'] }}">
            <input type="hidden" name="variation_id" value="{{ $variation['id'] }}">
            @if ($product['jenis_harga'] === 'luas')
                <input type="hidden" name="panjang_cm" value="{{ $lengthCm }}">
                <input type="hidden" name="lebar_cm" value="{{ $widthCm }}">
            @endif
            <input type="hidden" name="jumlah" value="{{ $quantity }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nama_pelanggan" class="block text-sm font-bold text-navy-900 mb-1.5">
                        Nama Lengkap <span class="text-pink-500" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="nama_pelanggan"
                        name="nama_pelanggan"
                        type="text"
                        autocomplete="name"
                        required
                        value="{{ old('nama_pelanggan') }}"
                        placeholder="Masukkan nama lengkap Anda"
                        @error('nama_pelanggan') aria-invalid="true" aria-describedby="nama_pelanggan_error" @enderror
                        class="w-full min-h-11 rounded-lg border px-3.5 text-sm text-navy-900 placeholder:text-navy-500 {{ $errors->has('nama_pelanggan') ? 'border-[#991B1B] bg-[#FEE2E2]/30' : 'border-border-control bg-white' }}"
                    />
                    @error('nama_pelanggan')
                        <p id="nama_pelanggan_error" role="alert" class="mt-1.5 text-xs font-semibold text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_whatsapp" class="block text-sm font-bold text-navy-900 mb-1.5">
                        No. WhatsApp <span class="text-pink-500" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="no_whatsapp"
                        name="no_whatsapp"
                        type="tel"
                        autocomplete="tel"
                        required
                        value="{{ old('no_whatsapp') }}"
                        placeholder="Contoh: 0812-3456-7890"
                        @error('no_whatsapp') aria-invalid="true" aria-describedby="no_whatsapp_error" @enderror
                        class="w-full min-h-11 rounded-lg border px-3.5 text-sm text-navy-900 placeholder:text-navy-500 tabular-nums {{ $errors->has('no_whatsapp') ? 'border-[#991B1B] bg-[#FEE2E2]/30' : 'border-border-control bg-white' }}"
                    />
                    @error('no_whatsapp')
                        <p id="no_whatsapp_error" role="alert" class="mt-1.5 text-xs font-semibold text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="catatan" class="block text-sm font-bold text-navy-900 mb-1.5">
                    Catatan Khusus
                </label>
                <textarea
                    id="catatan"
                    name="catatan"
                    rows="3"
                    placeholder="Contoh: Mohon dicetak dengan margin 3 mm dan lubang mata ayam di 4 sudut..."
                    class="w-full rounded-lg border border-border-control bg-white px-3.5 py-2.5 text-sm text-navy-900 placeholder:text-navy-500"
                >{{ old('catatan') }}</textarea>
            </div>

            <div>
                <label for="file_desain" class="block text-sm font-bold text-navy-900 mb-1.5">
                    Unggah File Desain (opsional)
                </label>

                <div
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    @drop.prevent="handleDrop($event)"
                    :class="dragging ? 'border-pink-600 bg-pink-100/70' : 'border-pink-400 bg-pink-50/50'"
                    class="relative rounded-xl border-[1.5px] border-dashed p-5 text-center transition-colors"
                >
                    <input
                        x-ref="fileInput"
                        id="file_desain"
                        name="file_desain"
                        type="file"
                        accept=".pdf,.jpg,.jpeg,.png,.cdr"
                        @change="validateFile($event.target.files[0])"
                        class="sr-only"
                    />

                    <div x-show="fileName === ''" class="space-y-2">
                        <label
                            for="file_desain"
                            class="min-h-11 px-4 inline-flex items-center justify-center rounded-lg border border-pink-500 bg-white hover:bg-pink-100 text-sm font-semibold text-pink-600 transition-colors"
                        >
                            Pilih File Desain
                        </label>
                        <p class="text-xs text-navy-600">
                            Atau tarik file ke area ini (PDF / JPG / PNG / CDR, maks. 20 MB)
                        </p>
                    </div>

                    <div x-show="fileName !== ''" x-cloak class="flex flex-wrap items-center justify-center gap-3">
                        <span class="text-sm font-bold text-navy-900" x-text="fileName"></span>
                        <span class="rounded-md bg-white border border-border-subtle px-2 py-0.5 text-xs font-semibold text-navy-600 tabular-nums" x-text="fileSizeLabel"></span>
                        <button
                            type="button"
                            @click="clearFile()"
                            class="min-h-11 px-3 rounded-lg border border-navy-900 text-xs font-semibold text-navy-900 hover:bg-surface-tint"
                        >
                            Hapus File
                        </button>
                    </div>
                </div>

                <p x-show="fileError !== ''" x-cloak role="alert" class="mt-1.5 text-xs font-semibold text-[#991B1B]" x-text="fileError"></p>
                @error('file_desain')
                    <p role="alert" class="mt-1.5 text-xs font-semibold text-[#991B1B]">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-navy-600">
                    Belum yakin dengan resolusi atau bleed?
                    <a href="{{ route('guide.index') }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-pink-500 hover:text-pink-600 underline underline-offset-4">
                        Baca Panduan File Desain
                    </a>
                </p>
            </div>

            <div class="pt-2 flex flex-wrap items-center gap-3">
                <button
                    type="submit"
                    :disabled="submitting"
                    class="min-h-11 px-6 inline-flex items-center justify-center rounded-lg bg-pink-500 hover:bg-pink-600 active:bg-pink-700 disabled:opacity-60 text-white text-sm font-semibold transition-colors"
                >
                    <span x-show="!submitting">Kirim Pesanan</span>
                    <span x-show="submitting" x-cloak>Mengirim Pesanan...</span>
                </button>

                <a
                    href="{{ route('products.show', $product['slug']) }}"
                    class="min-h-11 px-6 inline-flex items-center justify-center rounded-lg border-[1.5px] border-navy-900 bg-white hover:bg-surface-tint text-navy-900 text-sm font-semibold transition-colors"
                >
                    Kembali
                </a>
            </div>
        </form>
    </section>
@endsection
