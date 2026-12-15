@props([
    'category' => 'Banner',
    'alt' => 'Placeholder visual produk cetak Manda Printing',
])

@php
    $assetPath = match ($category) {
        'Stiker' => 'images/product-stiker.svg',
        'Suvenir' => 'images/product-suvenir.svg',
        default => 'images/product-banner.svg',
    };
@endphp

<img
    src="{{ asset($assetPath) }}"
    width="480"
    height="300"
    alt="{{ $alt }}"
    {{ $attributes->merge(['class' => 'w-full h-full object-cover rounded-lg']) }}
/>
