@extends('layouts.admin')

@section('title', 'Kelola Galeri - Admin Manda Printing')
@section('page_title', 'Galeri Hasil Cetak')

@section('page_actions')
    <button
        type="button"
        @click="$dispatch('open-gallery-create')"
        class="min-h-11 px-4 inline-flex items-center rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold transition-colors"
    >
        + Tambah Foto Galeri
    </button>
@endsection

@section('content')
    <div
        x-data="{
            formOpen: false,
            deleteOpen: false,
            isEditing: false,
            formAction: '',
            deleteAction: '',
            deleteName: '',
            releaseTrap: null,
            form: { judul: '', kategori: 'Banner', keterangan: '' },
            openCreate() {
                this.isEditing = false;
                this.formAction = @js(route('admin.gallery.store'));
                this.form = { judul: '', kategori: 'Banner', keterangan: '' };
                this.formOpen = true;
                this.$nextTick(() => {
                    this.releaseTrap = window.mandaTrapFocus(this.$refs.galleryModal, () => this.closeModals());
                });
            },
            openEdit(item) {
                this.isEditing = true;
                this.formAction = @js(url('/admin/galeri')).replace(/\/$/, '') + '/' + item.id;
                this.form = { judul: item.judul, kategori: item.kategori, keterangan: item.keterangan };
                this.formOpen = true;
                this.$nextTick(() => {
                    this.releaseTrap = window.mandaTrapFocus(this.$refs.galleryModal, () => this.closeModals());
                });
            },
            openDelete(item) {
                this.deleteAction = @js(url('/admin/galeri')).replace(/\/$/, '') + '/' + item.id;
                this.deleteName = item.judul;
                this.deleteOpen = true;
                this.$nextTick(() => {
                    this.releaseTrap = window.mandaTrapFocus(this.$refs.deleteModal, () => this.closeModals());
                });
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
        @open-gallery-create.window="openCreate()"
    >
        <div class="rounded-xl border border-border-subtle bg-white p-4 sm:p-5">
            @if (count($items) === 0)
                <div class="rounded-lg border border-dashed border-border-control bg-canvas p-8 text-center">
                    <p class="text-sm font-bold text-navy-900">Belum ada foto galeri</p>
                    <p class="mt-1 text-xs text-navy-600">Tambahkan contoh hasil cetak agar tampil di halaman Galeri pelanggan.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm min-w-[660px]">
                        <thead>
                            <tr class="bg-surface-tint border-b-2 border-navy-900 text-navy-900">
                                <th scope="col" class="px-4 py-3 font-bold w-12">No</th>
                                <th scope="col" class="px-4 py-3 font-bold">Judul</th>
                                <th scope="col" class="px-4 py-3 font-bold">Kategori</th>
                                <th scope="col" class="px-4 py-3 font-bold">Keterangan</th>
                                <th scope="col" class="px-4 py-3 font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle">
                            @foreach ($items as $index => $item)
                                <tr class="hover:bg-canvas/70">
                                    <td class="px-4 py-3 text-navy-700 tabular-nums">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-semibold text-navy-900">{{ $item['judul'] }}</td>
                                    <td class="px-4 py-3 text-navy-700">{{ $item['kategori'] }}</td>
                                    <td class="px-4 py-3 text-navy-600">{{ $item['keterangan'] }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="openEdit(@js($item))"
                                                class="min-h-10 px-3.5 rounded-lg border border-navy-900 bg-white hover:bg-surface-tint text-xs font-semibold text-navy-900"
                                            >
                                                Ubah
                                            </button>
                                            <button
                                                type="button"
                                                @click="openDelete(@js($item))"
                                                class="min-h-10 px-3.5 rounded-lg border border-navy-900 bg-white hover:bg-[#FEE2E2] hover:border-[#991B1B] hover:text-[#991B1B] text-xs font-semibold text-navy-900"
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

        <!-- Gallery Modal -->
        <div
            x-show="formOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="gallery-modal-title"
        >
            <div @click="closeModals()" class="fixed inset-0 bg-navy-950/60" aria-hidden="true"></div>

            <div x-ref="galleryModal" class="relative z-10 max-w-lg w-full rounded-2xl bg-white border border-border-subtle shadow-xl p-6">
                <h2 id="gallery-modal-title" class="text-lg font-extrabold text-navy-900" x-text="isEditing ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri'"></h2>

                <form method="POST" :action="formAction" class="mt-4 space-y-4">
                    @csrf
                    <template x-if="isEditing">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label for="gal-judul" class="block text-sm font-bold text-navy-900 mb-1">Judul Hasil Cetak *</label>
                        <input id="gal-judul" name="judul" type="text" required x-model="form.judul" class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900">
                    </div>

                    <div>
                        <label for="gal-kategori" class="block text-sm font-bold text-navy-900 mb-1">Kategori *</label>
                        <select id="gal-kategori" name="kategori" x-model="form.kategori" class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900">
                            @foreach ($categories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="gal-keterangan" class="block text-sm font-bold text-navy-900 mb-1">Keterangan *</label>
                        <textarea id="gal-keterangan" name="keterangan" rows="3" required x-model="form.keterangan" class="w-full rounded-lg border border-border-control bg-white px-3 py-2 text-sm text-navy-900"></textarea>
                    </div>

                    <div class="pt-2 flex justify-end gap-2.5">
                        <button type="button" @click="closeModals()" class="min-h-11 px-4 rounded-lg border border-navy-900 text-sm font-semibold text-navy-900">Batal</button>
                        <button type="submit" class="min-h-11 px-5 rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Gallery Modal -->
        <div
            x-show="deleteOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-gallery-title"
        >
            <div @click="closeModals()" class="fixed inset-0 bg-navy-950/60" aria-hidden="true"></div>
            <div x-ref="deleteModal" class="relative z-10 max-w-md w-full rounded-2xl bg-white border border-border-subtle shadow-xl p-6">
                <h2 id="delete-gallery-title" class="text-lg font-extrabold text-navy-900">Hapus Foto Galeri?</h2>
                <p class="mt-2 text-sm text-navy-600">Item <span class="font-bold text-navy-900" x-text="deleteName"></span> akan dihapus dari galeri publik.</p>
                <form method="POST" :action="deleteAction" class="mt-5 flex justify-end gap-2.5">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="closeModals()" class="min-h-11 px-4 rounded-lg border border-navy-900 text-sm font-semibold text-navy-900">Batal</button>
                    <button type="submit" class="min-h-11 px-4 rounded-lg bg-[#991B1B] hover:bg-[#7F1D1D] text-white text-sm font-semibold">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endsection
