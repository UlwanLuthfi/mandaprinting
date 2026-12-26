@props([
    'category' => 'Banner',
    'alt' => 'Placeholder visual produk cetak Manda Printing',
])

@php
    $assetPath = match (true) {
        str_contains($category, 'Stiker') => 'images/product-stiker.svg',
        str_contains($category, 'Suvenir'), str_contains($category, 'Apparel') => 'images/product-suvenir.svg',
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
