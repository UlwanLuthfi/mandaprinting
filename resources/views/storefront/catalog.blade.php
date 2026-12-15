@extends('layouts.storefront')

@section('title', 'Katalog Produk - Manda Printing')

@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-8 sm:pt-10">
        @include('storefront.partials.catalog-grid', [
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'products' => $products,
            'routeName' => 'catalog.index',
            'anchor' => '',
            'headingTag' => 'h1',
        ])
    </section>
@endsection
