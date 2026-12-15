@extends('layouts.admin')

@section('title', 'Dashboard Admin - Manda Printing')
@section('page_title', 'Dashboard')
@section('page_actions')
    <span class="text-sm font-medium text-navy-600">Admin: {{ $adminName }}</span>
@endsection

@section('content')
    <section aria-label="Ringkasan operasional" class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-4">
        @foreach (['Menunggu Konfirmasi', 'Dikonfirmasi', 'Diproses', 'Selesai', 'Dibatalkan'] as $status)
            <a
                href="{{ route('admin.orders.index', ['status' => $status]) }}"
                class="rounded-xl border border-border-subtle bg-white p-4 hover:border-pink-400 transition-colors flex flex-col justify-between"
            >
                <span class="text-xs font-medium text-navy-600">{{ $status }}</span>
                <span class="mt-2 text-2xl font-extrabold text-navy-900 tabular-nums">{{ $statusCounts[$status] ?? 0 }}</span>
            </a>
        @endforeach

        <a
            href="{{ route('admin.products.index') }}"
            class="rounded-xl border border-border-subtle bg-white p-4 hover:border-pink-400 transition-colors flex flex-col justify-between"
        >
            <span class="text-xs font-medium text-navy-600">Total Produk Aktif</span>
            <span class="mt-2 text-2xl font-extrabold text-navy-900 tabular-nums">{{ $activeProductsCount }}</span>
        </a>
    </section>

    <section aria-labelledby="recent-orders-heading" class="mt-6 rounded-xl border border-border-subtle bg-white p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 id="recent-orders-heading" class="text-lg font-bold text-navy-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="min-h-11 inline-flex items-center text-sm font-semibold text-pink-500 hover:text-pink-600 underline underline-offset-4">
                Lihat Semua Pesanan
            </a>
        </div>

        @if (count($recentOrders) === 0)
            <div class="rounded-lg border border-dashed border-border-control bg-canvas p-6 text-center text-sm text-navy-600">
                Belum ada pesanan masuk. Pesanan baru dari pelanggan akan muncul di sini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm min-w-[620px]">
                    <thead>
                        <tr class="bg-surface-tint border-b-2 border-navy-900 text-navy-900">
                            <th scope="col" class="px-4 py-3 font-bold">Kode</th>
                            <th scope="col" class="px-4 py-3 font-bold">Pelanggan</th>
                            <th scope="col" class="px-4 py-3 font-bold">Produk</th>
                            <th scope="col" class="px-4 py-3 font-bold">Estimasi</th>
                            <th scope="col" class="px-4 py-3 font-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($recentOrders as $order)
                            <tr class="hover:bg-canvas/70">
                                <td class="px-4 py-3 font-mono font-semibold text-navy-900 whitespace-nowrap">
                                    <a
                                        href="{{ route('admin.orders.index', ['kode' => $order['kode_pesanan']]) }}"
                                        class="hover:text-pink-500 underline underline-offset-4"
                                    >
                                        {{ $order['kode_pesanan'] }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-navy-900">{{ $order['nama_pelanggan'] }}</td>
                                <td class="px-4 py-3 text-navy-700">{{ $order['nama_produk'] }}</td>
                                <td class="px-4 py-3 font-semibold text-navy-900 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((int) $order['estimasi_harga'], 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    <x-status-badge :status="$order['status']" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <div class="mt-5">
        <form method="POST" action="{{ route('admin.demo.reset') }}">
            @csrf
            <button
                type="submit"
                class="min-h-11 px-4 rounded-lg border-[1.5px] border-navy-900 bg-white hover:bg-surface-tint text-sm font-semibold text-navy-900 transition-colors"
            >
                Reset data demo
            </button>
        </form>
    </div>
@endsection
