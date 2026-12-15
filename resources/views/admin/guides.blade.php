@extends('layouts.admin')

@section('title', 'Panduan File Desain - Admin Manda Printing')
@section('page_title', 'Panduan File Desain')

@section('page_actions')
    <button
        type="button"
        @click="$dispatch('open-guide-create')"
        class="min-h-11 px-4 inline-flex items-center rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold transition-colors"
    >
        + Tambah Panduan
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
            form: { urutan: {{ $guides->count() + 1 }}, judul: '', konten: '' },
            openCreate() {
                this.isEditing = false;
                this.formAction = @js(route('admin.guides.store'));
                this.form = { urutan: {{ $guides->count() + 1 }}, judul: '', konten: '' };
                this.formOpen = true;
                this.$nextTick(() => {
                    this.releaseTrap = window.mandaTrapFocus(this.$refs.guideModal, () => this.closeModals());
                });
            },
            openEdit(guide) {
                this.isEditing = true;
                this.formAction = @js(url('/admin/panduan')).replace(/\/$/, '') + '/' + guide.id;
                this.form = { urutan: guide.urutan, judul: guide.judul, konten: guide.konten };
                this.formOpen = true;
                this.$nextTick(() => {
                    this.releaseTrap = window.mandaTrapFocus(this.$refs.guideModal, () => this.closeModals());
                });
            },
            openDelete(guide) {
                this.deleteAction = @js(url('/admin/panduan')).replace(/\/$/, '') + '/' + guide.id;
                this.deleteName = guide.judul;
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
        @open-guide-create.window="openCreate()"
    >
        <div class="rounded-xl border border-border-subtle bg-white p-4 sm:p-5">
            @if ($guides->isEmpty())
                <div class="rounded-lg border border-dashed border-border-control bg-canvas p-8 text-center">
                    <p class="text-sm font-bold text-navy-900">Belum ada panduan file desain</p>
                    <p class="mt-1 text-xs text-navy-600">Tambahkan poin panduan teknis untuk membantu pelanggan menyiapkan file siap cetak.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm min-w-[660px]">
                        <thead>
                            <tr class="bg-surface-tint border-b-2 border-navy-900 text-navy-900">
                                <th scope="col" class="px-4 py-3 font-bold w-14">No</th>
                                <th scope="col" class="px-4 py-3 font-bold w-48">Judul</th>
                                <th scope="col" class="px-4 py-3 font-bold">Isi</th>
                                <th scope="col" class="px-4 py-3 font-bold w-44">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle">
                            @foreach ($guides as $guide)
                                @php
                                    $guidePayload = [
                                        'id' => $guide->id,
                                        'urutan' => $guide->sort_order,
                                        'judul' => $guide->title,
                                        'konten' => $guide->content,
                                    ];
                                @endphp
                                <tr class="hover:bg-canvas/70">
                                    <td class="px-4 py-3 text-navy-700 tabular-nums">{{ $guide->sort_order }}</td>
                                    <td class="px-4 py-3 font-semibold text-navy-900">{{ $guide->title }}</td>
                                    <td class="px-4 py-3 text-navy-600">{{ $guide->content }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="openEdit(@js($guidePayload))"
                                                class="min-h-10 px-3.5 rounded-lg border border-navy-900 bg-white hover:bg-surface-tint text-xs font-semibold text-navy-900"
                                            >
                                                Ubah
                                            </button>
                                            <button
                                                type="button"
                                                @click="openDelete(@js(['id' => $guide->id, 'judul' => $guide->title]))"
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

        <div
            x-show="formOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="guide-modal-title"
        >
            <div @click="closeModals()" class="fixed inset-0 bg-navy-950/60" aria-hidden="true"></div>

            <div x-ref="guideModal" class="relative z-10 max-w-lg w-full rounded-2xl bg-white border border-border-subtle shadow-xl p-6">
                <h2 id="guide-modal-title" class="text-lg font-extrabold text-navy-900" x-text="isEditing ? 'Ubah Panduan' : 'Tambah Panduan'"></h2>

                <form method="POST" :action="formAction" class="mt-4 space-y-4">
                    @csrf
                    <template x-if="isEditing">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label for="guide-urutan" class="block text-sm font-bold text-navy-900 mb-1">Urutan *</label>
                            <input id="guide-urutan" name="urutan" type="number" min="1" required x-model="form.urutan" class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900 tabular-nums">
                        </div>
                        <div class="sm:col-span-3">
                            <label for="guide-judul" class="block text-sm font-bold text-navy-900 mb-1">Judul Panduan *</label>
                            <input id="guide-judul" name="judul" type="text" required x-model="form.judul" class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900">
                        </div>
                    </div>

                    <div>
                        <label for="guide-konten" class="block text-sm font-bold text-navy-900 mb-1">Isi Panduan *</label>
                        <textarea id="guide-konten" name="konten" rows="4" required x-model="form.konten" class="w-full rounded-lg border border-border-control bg-white px-3 py-2 text-sm text-navy-900"></textarea>
                    </div>

                    <div class="pt-2 flex justify-end gap-2.5">
                        <button type="button" @click="closeModals()" class="min-h-11 px-4 rounded-lg border border-navy-900 text-sm font-semibold text-navy-900">Batal</button>
                        <button type="submit" class="min-h-11 px-5 rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold">Simpan</button>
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
            aria-labelledby="delete-guide-title"
        >
            <div @click="closeModals()" class="fixed inset-0 bg-navy-950/60" aria-hidden="true"></div>
            <div x-ref="deleteModal" class="relative z-10 max-w-md w-full rounded-2xl bg-white border border-border-subtle shadow-xl p-6">
                <h2 id="delete-guide-title" class="text-lg font-extrabold text-navy-900">Hapus Panduan?</h2>
                <p class="mt-2 text-sm text-navy-600">Panduan <span class="font-bold text-navy-900" x-text="deleteName"></span> akan dihapus dari halaman Panduan Desain.</p>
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
