@extends('layouts.admin')

@section('title', 'Daftar Pesanan - Admin Manda Printing')
@section('page_title', 'Daftar Pesanan')

@section('content')
    <div class="flex flex-wrap items-center gap-2 mb-6" role="navigation" aria-label="Filter status pesanan">
        @foreach (array_merge(['Semua'], $statuses) as $status)
            @php
                $isActive = $statusFilter === $status;
                $url = route('admin.orders.index', $status === 'Semua' ? [] : ['status' => $status]);
            @endphp
            <a
                href="{{ $url }}"
                @if ($isActive) aria-current="true" @endif
                class="min-h-11 px-4 inline-flex items-center rounded-full border text-sm font-semibold transition-colors {{ $isActive ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-navy-900 border-navy-900 hover:bg-surface-tint' }}"
            >
                {{ $status }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <div class="xl:col-span-7 rounded-xl border border-border-subtle bg-white p-4 sm:p-5">
            @if ($orders->isEmpty())
                <div class="rounded-lg border border-dashed border-border-control bg-canvas p-8 text-center">
                    <p class="text-sm font-bold text-navy-900">Belum ada pesanan pada status "{{ $statusFilter }}"</p>
                    <p class="mt-1 text-xs text-navy-600">Pilih status lain atau tampilkan semua pesanan masuk.</p>
                    <div class="mt-4">
                        <a
                            href="{{ route('admin.orders.index') }}"
                            class="min-h-11 px-4 inline-flex items-center rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold"
                        >
                            Tampilkan Semua Pesanan
                        </a>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm min-w-[560px]">
                        <thead>
                            <tr class="bg-surface-tint border-b-2 border-navy-900 text-navy-900">
                                <th scope="col" class="px-3.5 py-3 font-bold">Kode</th>
                                <th scope="col" class="px-3.5 py-3 font-bold">Pelanggan</th>
                                <th scope="col" class="px-3.5 py-3 font-bold">Produk</th>
                                <th scope="col" class="px-3.5 py-3 font-bold">Estimasi</th>
                                <th scope="col" class="px-3.5 py-3 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-subtle">
                            @foreach ($orders as $order)
                                @php
                                    $isSelected = $selectedOrder !== null && $selectedOrder->order_code === $order->order_code;
                                    $detailUrl = route('admin.orders.index', array_filter([
                                        'status' => $statusFilter !== 'Semua' ? $statusFilter : null,
                                        'kode' => $order->order_code,
                                    ]));
                                @endphp
                                <tr class="{{ $isSelected ? 'bg-pink-50' : 'hover:bg-canvas/80' }}">
                                    <td class="px-3.5 py-3 font-mono font-semibold text-navy-900 whitespace-nowrap">
                                        <a
                                            href="{{ $detailUrl }}"
                                            @if ($isSelected) aria-current="true" @endif
                                            class="inline-flex items-center min-h-9 underline underline-offset-4 {{ $isSelected ? 'text-pink-600 font-bold' : 'text-navy-900 hover:text-pink-500' }}"
                                        >
                                            {{ $order->order_code }}
                                        </a>
                                    </td>
                                    <td class="px-3.5 py-3 text-navy-900">{{ $order->customer_name }}</td>
                                    <td class="px-3.5 py-3 text-navy-700">{{ $order->product->product_name }}</td>
                                    <td class="px-3.5 py-3 font-semibold text-navy-900 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format((float) $order->estimated_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3.5 py-3">
                                        <x-status-badge :status="$order->status->value" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <aside aria-label="Detail Pesanan" class="xl:col-span-5 rounded-xl border border-border-subtle bg-white p-5 sm:p-6">
            <h2 class="text-lg font-bold text-navy-900">Detail Pesanan</h2>

            @if ($selectedOrder === null)
                <div class="mt-4 rounded-xl border border-dashed border-border-control bg-canvas p-6 text-center text-sm text-navy-600">
                    Pilih satu pesanan pada tabel untuk melihat detail.
                </div>
            @else
                @php
                    $digitsOnlyWa = preg_replace('/\D+/', '', $selectedOrder->whatsapp_number);
                    if (str_starts_with($digitsOnlyWa, '0')) {
                        $digitsOnlyWa = '62'.substr($digitsOnlyWa, 1);
                    }
                    $customerWaText = rawurlencode(
                        "Halo Kak {$selectedOrder->customer_name}, kami dari Manda Printing ingin mengonfirmasi pesanan {$selectedOrder->order_code} ({$selectedOrder->product->product_name})."
                    );
                @endphp

                <dl class="mt-4 space-y-2 text-sm text-navy-800">
                    <div class="flex flex-wrap gap-1.5">
                        <dt class="font-bold text-navy-900">Kode:</dt>
                        <dd class="font-mono font-bold text-navy-900">{{ $selectedOrder->order_code }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <dt class="font-bold text-navy-900">Pelanggan:</dt>
                        <dd>{{ $selectedOrder->customer_name }} ({{ $selectedOrder->whatsapp_number }})</dd>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <dt class="font-bold text-navy-900">Produk:</dt>
                        <dd>{{ $selectedOrder->product->product_name }} · {{ $selectedOrder->variant->variant_name }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-1.5 tabular-nums">
                        <dt class="font-bold text-navy-900">Spesifikasi:</dt>
                        <dd>
                            @if ($selectedOrder->product->price_type->isArea())
                                {{ (float) $selectedOrder->length_cm }} × {{ (float) $selectedOrder->width_cm }} cm |
                            @endif
                            Jumlah: {{ $selectedOrder->quantity }} {{ str_replace('per ', '', $selectedOrder->variant->unit) }}
                        </dd>
                    </div>
                    <div class="flex flex-wrap gap-1.5 tabular-nums">
                        <dt class="font-bold text-navy-900">Estimasi:</dt>
                        <dd class="font-extrabold text-navy-900">
                            Rp {{ number_format((float) $selectedOrder->estimated_price, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <dt class="font-bold text-navy-900">File desain:</dt>
                        <dd class="flex flex-wrap items-center gap-2">
                            <span>{{ $selectedOrder->design_file_original_name ?: 'Belum ada file diunggah' }}</span>
                            @if ($selectedOrder->design_file !== null)
                                <a
                                    href="{{ route('admin.orders.download', $selectedOrder->order_code) }}"
                                    class="inline-flex items-center px-2.5 py-1 rounded-md border border-navy-900 text-xs font-semibold text-navy-900 hover:bg-surface-tint"
                                >
                                    Unduh File
                                </a>
                            @endif
                        </dd>
                    </div>
                    @if (!empty($selectedOrder->notes))
                        <div>
                            <dt class="font-bold text-navy-900">Catatan:</dt>
                            <dd class="mt-0.5 text-navy-700">{{ $selectedOrder->notes }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-4">
                    <a
                        href="https://wa.me/{{ $digitsOnlyWa }}?text={{ $customerWaText }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full min-h-11 px-4 inline-flex items-center justify-center rounded-lg bg-wa-500 hover:bg-wa-600 text-white text-sm font-semibold transition-colors"
                    >
                        Hubungi Pelanggan via WhatsApp
                    </a>
                </div>

                <div
                    x-data="{
                        currentStatus: @js($selectedOrder->status->value),
                        selectedStatus: @js($selectedOrder->status->value),
                        statusNote: '',
                        confirmStatusOpen: false,
                        submittingStatus: false,
                        releaseStatusTrap: null,
                        openStatusConfirm() {
                            this.confirmStatusOpen = true;
                            this.$nextTick(() => {
                                this.releaseStatusTrap = window.mandaTrapFocus(this.$refs.statusConfirmModal, () => this.closeStatusConfirm());
                            });
                        },
                        closeStatusConfirm() {
                            this.confirmStatusOpen = false;
                            if (this.releaseStatusTrap) {
                                this.releaseStatusTrap();
                                this.releaseStatusTrap = null;
                            }
                        },
                        submitStatusForm() {
                            this.submittingStatus = true;
                            this.$refs.statusForm.submit();
                        }
                    }"
                    @keydown.escape.window="if (confirmStatusOpen) closeStatusConfirm()"
                >
                    <form
                        x-ref="statusForm"
                        method="POST"
                        action="{{ route('admin.orders.status', $selectedOrder->order_code) }}"
                        class="mt-5 pt-5 border-t border-border-subtle space-y-3"
                    >
                        @csrf
                        <input type="hidden" name="filter_status" value="{{ $statusFilter }}">
                        <input type="hidden" name="catatan_status" :value="statusNote">

                        <div>
                            <label for="status_baru" class="block text-sm font-bold text-navy-900 mb-1.5">
                                Ubah Status
                            </label>
                            <select
                                id="status_baru"
                                name="status_baru"
                                x-model="selectedStatus"
                                class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900 font-medium"
                            >
                                @foreach ($statuses as $statusOption)
                                    <option value="{{ $statusOption }}" @selected($selectedOrder->status->value === $statusOption)>
                                        {{ $statusOption }}
                                    </option>
                                @endforeach
                            </select>
                            @if (count($allowedTransitions) === 0)
                                <p class="mt-1.5 text-xs text-navy-600">
                                    Status {{ $selectedOrder->status->value }} merupakan status akhir dan tidak dapat dikembalikan ke status sebelumnya.
                                </p>
                            @endif
                        </div>

                        <button
                            type="button"
                            @click="openStatusConfirm()"
                            class="w-full min-h-11 px-4 rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold transition-colors"
                        >
                            Simpan Status
                        </button>
                    </form>

                    <!-- Status Change Confirmation Modal -->
                    <div
                        x-show="confirmStatusOpen"
                        x-cloak
                        class="fixed inset-0 z-50 flex items-center justify-center p-4"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="status-confirm-title"
                    >
                        <div @click="closeStatusConfirm()" class="fixed inset-0 bg-navy-950/60" aria-hidden="true"></div>

                        <div
                            x-ref="statusConfirmModal"
                            class="relative z-10 max-w-md w-full rounded-2xl bg-white border border-border-subtle shadow-xl p-6"
                        >
                            <h3 id="status-confirm-title" class="text-lg font-extrabold text-navy-900">
                                Konfirmasi Perubahan Status
                            </h3>
                            <p class="mt-2 text-sm text-navy-600">
                                Status pesanan <span class="font-mono font-bold text-navy-900">{{ $selectedOrder->order_code }}</span> akan diubah dari
                                <span class="font-bold text-navy-900" x-text="currentStatus"></span> menjadi
                                <span class="font-bold text-pink-600" x-text="selectedStatus"></span>.
                            </p>

                            <div class="mt-4">
                                <label for="catatan-status-modal" class="block text-xs font-bold text-navy-900 mb-1">
                                    Catatan Perubahan (opsional)
                                </label>
                                <textarea
                                    id="catatan-status-modal"
                                    rows="2"
                                    x-model="statusNote"
                                    placeholder="Misal: Pembayaran DP diterima, lanjut proses cetak..."
                                    class="w-full rounded-lg border border-border-control bg-white px-3 py-2 text-sm text-navy-900 placeholder:text-navy-500"
                                ></textarea>
                            </div>

                            <div class="mt-5 flex flex-wrap justify-end gap-2.5">
                                <button
                                    type="button"
                                    @click="closeStatusConfirm()"
                                    class="min-h-11 px-4 rounded-lg border border-navy-900 bg-white hover:bg-surface-tint text-sm font-semibold text-navy-900"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    @click="submitStatusForm()"
                                    :disabled="submittingStatus"
                                    class="min-h-11 px-5 rounded-lg bg-pink-500 hover:bg-pink-600 disabled:opacity-60 text-white text-sm font-semibold"
                                >
                                    <span x-show="!submittingStatus">Ya, Simpan Status</span>
                                    <span x-show="submittingStatus" x-cloak>Menyimpan...</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-5 border-t border-border-subtle">
                    <h3 class="text-sm font-bold text-navy-900 mb-3">Riwayat Status</h3>
                    <ol class="space-y-3">
                        @foreach ($selectedOrder->statusHistories as $history)
                            <li class="rounded-lg bg-canvas border border-border-subtle p-3 text-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <x-status-badge :status="$history->new_status->value" />
                                    <span class="text-navy-600 tabular-nums">{{ $history->changed_at?->format('d M Y, H:i') }}</span>
                                </div>
                                <p class="mt-1.5 text-navy-700">
                                    {{ $history->note ?: 'Perubahan status pesanan.' }}
                                    (Oleh: {{ $history->admin?->name ?? 'Sistem' }})
                                </p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </aside>
    </div>
@endsection
