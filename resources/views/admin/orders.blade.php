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
        <!-- Orders Table -->
        <div class="xl:col-span-7 rounded-xl border border-border-subtle bg-white p-4 sm:p-5">
            @if (count($orders) === 0)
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
                                    $isSelected = $selectedOrder !== null && $selectedOrder['kode_pesanan'] === $order['kode_pesanan'];
                                    $detailUrl = route('admin.orders.index', array_filter([
                                        'status' => $statusFilter !== 'Semua' ? $statusFilter : null,
                                        'kode' => $order['kode_pesanan'],
                                    ]));
                                @endphp
                                <tr class="{{ $isSelected ? 'bg-pink-50' : 'hover:bg-canvas/80' }}">
                                    <td class="px-3.5 py-3 font-mono font-semibold text-navy-900 whitespace-nowrap">
                                        <a
                                            href="{{ $detailUrl }}"
                                            @if ($isSelected) aria-current="true" @endif
                                            class="inline-flex items-center min-h-9 underline underline-offset-4 {{ $isSelected ? 'text-pink-600 font-bold' : 'text-navy-900 hover:text-pink-500' }}"
                                        >
                                            {{ $order['kode_pesanan'] }}
                                        </a>
                                    </td>
                                    <td class="px-3.5 py-3 text-navy-900">{{ $order['nama_pelanggan'] }}</td>
                                    <td class="px-3.5 py-3 text-navy-700">{{ $order['nama_produk'] }}</td>
                                    <td class="px-3.5 py-3 font-semibold text-navy-900 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format((int) $order['estimasi_harga'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-3.5 py-3">
                                        <x-status-badge :status="$order['status']" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Order Detail Panel -->
        <aside aria-label="Detail Pesanan" class="xl:col-span-5 rounded-xl border border-border-subtle bg-white p-5 sm:p-6">
            <h2 class="text-lg font-bold text-navy-900">Detail Pesanan</h2>

            @if ($selectedOrder === null)
                <div class="mt-4 rounded-xl border border-dashed border-border-control bg-canvas p-6 text-center text-sm text-navy-600">
                    Pilih satu pesanan pada tabel untuk melihat detail.
                </div>
            @else
                @php
                    $digitsOnlyWa = preg_replace('/\D+/', '', $selectedOrder['no_whatsapp']);
                    if (str_starts_with($digitsOnlyWa, '0')) {
                        $digitsOnlyWa = '62'.substr($digitsOnlyWa, 1);
                    }
                    $customerWaText = rawurlencode(
                        "Halo Kak {$selectedOrder['nama_pelanggan']}, kami dari Manda Printing ingin mengonfirmasi pesanan {$selectedOrder['kode_pesanan']} ({$selectedOrder['nama_produk']})."
                    );
                @endphp

                <dl class="mt-4 space-y-2 text-sm text-navy-800">
                    <div class="flex flex-wrap gap-1.5">
                        <dt class="font-bold text-navy-900">Kode:</dt>
                        <dd class="font-mono font-bold text-navy-900">{{ $selectedOrder['kode_pesanan'] }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <dt class="font-bold text-navy-900">Pelanggan:</dt>
                        <dd>{{ $selectedOrder['nama_pelanggan'] }} ({{ $selectedOrder['no_whatsapp'] }})</dd>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <dt class="font-bold text-navy-900">Produk:</dt>
                        <dd>{{ $selectedOrder['nama_produk'] }} · {{ $selectedOrder['nama_variasi'] }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-1.5 tabular-nums">
                        <dt class="font-bold text-navy-900">Spesifikasi:</dt>
                        <dd>
                            @if ($selectedOrder['jenis_harga'] === 'luas')
                                {{ $selectedOrder['panjang_cm'] }} × {{ $selectedOrder['lebar_cm'] }} cm |
                            @endif
                            Jumlah: {{ $selectedOrder['jumlah'] }} {{ str_replace('per ', '', $selectedOrder['satuan']) }}
                        </dd>
                    </div>
                    <div class="flex flex-wrap gap-1.5 tabular-nums">
                        <dt class="font-bold text-navy-900">Estimasi:</dt>
                        <dd class="font-extrabold text-navy-900">
                            Rp {{ number_format((int) $selectedOrder['estimasi_harga'], 0, ',', '.') }}
                        </dd>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <dt class="font-bold text-navy-900">File desain:</dt>
                        <dd>{{ $selectedOrder['file_desain'] ?: 'Belum ada file diunggah' }}</dd>
                    </div>
                    @if (!empty($selectedOrder['catatan']))
                        <div>
                            <dt class="font-bold text-navy-900">Catatan:</dt>
                            <dd class="mt-0.5 text-navy-700">{{ $selectedOrder['catatan'] }}</dd>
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

                <form
                    method="POST"
                    action="{{ route('admin.orders.status', $selectedOrder['kode_pesanan']) }}"
                    class="mt-5 pt-5 border-t border-border-subtle space-y-3"
                >
                    @csrf
                    <input type="hidden" name="filter_status" value="{{ $statusFilter }}">

                    <div>
                        <label for="status_baru" class="block text-sm font-bold text-navy-900 mb-1.5">
                            Ubah Status
                        </label>
                        <select
                            id="status_baru"
                            name="status_baru"
                            class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900 font-medium"
                        >
                            @foreach ($statuses as $statusOption)
                                <option value="{{ $statusOption }}" @selected($selectedOrder['status'] === $statusOption)>
                                    {{ $statusOption }}
                                </option>
                            @endforeach
                        </select>
                        @if (count($allowedTransitions) === 0)
                            <p class="mt-1.5 text-xs text-navy-600">
                                Status {{ $selectedOrder['status'] }} merupakan status akhir dan tidak dapat dikembalikan ke status sebelumnya.
                            </p>
                        @endif
                    </div>

                    <button
                        type="submit"
                        class="w-full min-h-11 px-4 rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold transition-colors"
                    >
                        Simpan Status
                    </button>
                </form>

                <div class="mt-5 pt-5 border-t border-border-subtle">
                    <h3 class="text-sm font-bold text-navy-900 mb-3">Riwayat Status</h3>
                    <ol class="space-y-3">
                        @foreach (array_reverse($selectedOrder['riwayat_status'] ?? []) as $history)
                            <li class="rounded-lg bg-canvas border border-border-subtle p-3 text-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <x-status-badge :status="$history['status']" />
                                    <span class="text-navy-600 tabular-nums">{{ $history['waktu'] }}</span>
                                </div>
                                <p class="mt-1.5 text-navy-700">{{ $history['catatan'] }} (Oleh: {{ $history['admin'] }})</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </aside>
    </div>
@endsection
