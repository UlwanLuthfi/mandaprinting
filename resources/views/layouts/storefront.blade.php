<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Manda Printing - Cetak Stiker, Banner, dan Suvenir')</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-navy-900 font-sans antialiased">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    @php
        $navItems = [
            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
            ['label' => 'Katalog', 'route' => 'catalog.index', 'active' => request()->routeIs('catalog.*', 'products.*', 'orders.*')],
            ['label' => 'Galeri', 'route' => 'gallery.index', 'active' => request()->routeIs('gallery.*')],
            ['label' => 'Panduan Desain', 'route' => 'guide.index', 'active' => request()->routeIs('guide.*')],
            ['label' => 'Hubungi Kami', 'route' => 'contact.index', 'active' => request()->routeIs('contact.*')],
        ];
    @endphp

    <header
        x-data="{ mobileOpen: false }"
        @keydown.escape.window="mobileOpen = false"
        class="sticky top-0 z-40 bg-white/95 backdrop-blur-xs border-b-2 border-pink-300"
    >
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 min-h-11 shrink-0 rounded-lg">
                <x-brand-logo size="sm">
                    <span class="text-base sm:text-lg font-extrabold tracking-tight text-navy-900">Manda Printing</span>
                </x-brand-logo>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="min-h-11 px-3 inline-flex items-center text-sm font-semibold transition-colors border-b-2 {{ $item['active'] ? 'text-pink-500 border-pink-500' : 'text-navy-900 border-transparent hover:text-pink-500' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <button
                type="button"
                class="md:hidden inline-flex items-center gap-2 min-h-11 px-3 rounded-lg border border-border-control text-sm font-semibold text-navy-900 hover:bg-surface-tint"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="mobile-storefront-nav"
                @click="mobileOpen = !mobileOpen"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path x-show="!mobileOpen" d="M4 7H20M4 12H20M4 17H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path x-show="mobileOpen" x-cloak d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span>Menu</span>
            </button>
        </div>

        <nav
            id="mobile-storefront-nav"
            aria-label="Navigasi seluler"
            x-show="mobileOpen"
            x-cloak
            class="md:hidden border-t border-border-subtle bg-white px-4 py-3"
        >
            <ul class="flex flex-col gap-1">
                @foreach ($navItems as $item)
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($item['active']) aria-current="page" @endif
                            class="min-h-11 px-3 rounded-lg flex items-center justify-between text-sm font-semibold {{ $item['active'] ? 'bg-pink-100 text-pink-600' : 'text-navy-900 hover:bg-surface-tint' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            @if ($item['active'])
                                <span class="text-xs font-bold">Aktif</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1">
        @yield('content')
    </main>

    <footer data-dark-surface class="bg-navy-900 text-white mt-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 text-sm">
            <div>
                <p class="font-medium text-white">Manda Printing - Jasa Cetak Stiker, Banner, dan Suvenir</p>
                <p class="text-xs text-[#C7CEE8] mt-1">Tampilan antarmuka prototipe · data produk dan pesanan contoh</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-sm">
                <a
                    href="https://wa.me/6282111741701"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="min-h-11 inline-flex items-center text-white hover:underline font-medium"
                >
                    WhatsApp: 0821-1174-1701
                </a>
                <span aria-hidden="true" class="text-[#C7CEE8]">·</span>
                <a
                    href="{{ route('admin.login') }}"
                    class="min-h-11 inline-flex items-center text-[#C7CEE8] hover:text-white underline underline-offset-4"
                >
                    Admin
                </a>
            </div>
        </div>
    </footer>
</body>
</html>
