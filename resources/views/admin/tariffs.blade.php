@extends('layouts.admin')

@section('title', 'Tarif & Variasi - Admin Manda Printing')
@section('page_title', 'Tarif & Variasi')
@section('page_subtitle', 'Tarif di sini langsung dipakai kalkulator estimasi pada halaman produk.')

@section('content')
    <div class="rounded-xl border border-border-subtle bg-white p-4 sm:p-5">
        @if ($tariffs->isEmpty())
            <div class="rounded-lg border border-dashed border-border-control bg-canvas p-8 text-center text-sm text-navy-600">
                Belum ada variasi bahan yang terdaftar. Tambahkan produk terlebih dahulu di menu Produk & Kategori.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm min-w-[680px]">
                    <thead>
                        <tr class="bg-surface-tint border-b-2 border-navy-900 text-navy-900">
                            <th scope="col" class="px-4 py-3 font-bold">Produk</th>
                            <th scope="col" class="px-4 py-3 font-bold">Bahan</th>
                            <th scope="col" class="px-4 py-3 font-bold">Tarif (Rp)</th>
                            <th scope="col" class="px-4 py-3 font-bold">Satuan</th>
                            <th scope="col" class="px-4 py-3 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($tariffs as $row)
                            @php
                                $formId = 'tariff-form-'.$row->id;
                            @endphp
                            <tr class="hover:bg-canvas/70">
                                <td class="px-4 py-3 font-medium text-navy-900">{{ $row->product->product_name }}</td>
                                <td class="px-4 py-3 text-navy-700">{{ $row->variant_name }}</td>
                                <td class="px-4 py-3">
                                    <form id="{{ $formId }}" method="POST" action="{{ route('admin.tariffs.update', $row->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label for="tarif-{{ $row->id }}" class="sr-only">
                                            Tarif {{ $row->product->product_name }} {{ $row->variant_name }}
                                        </label>
                                        <input
                                            id="tarif-{{ $row->id }}"
                                            name="tarif"
                                            type="number"
                                            min="1"
                                            required
                                            value="{{ (int) $row->price }}"
                                            class="w-36 min-h-10 rounded-lg border border-border-control bg-white px-3 text-sm text-navy-900 tabular-nums font-semibold"
                                        />
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-navy-700">{{ $row->unit }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button
                                        type="submit"
                                        form="{{ $formId }}"
                                        class="min-h-10 px-4 rounded-lg bg-pink-500 hover:bg-pink-600 text-white text-xs font-semibold transition-colors"
                                    >
                                        Simpan
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
