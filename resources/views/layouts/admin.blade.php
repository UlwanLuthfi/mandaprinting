<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - Manda Printing')</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    x-data="{
        sidebarOpen: false,
        releaseTrap: null,
        openSidebar() {
            this.sidebarOpen = true;
            this.$nextTick(() => {
                this.releaseTrap = window.mandaTrapFocus(this.$refs.mobileDrawer, () => this.closeSidebar());
            });
        },
        closeSidebar() {
            this.sidebarOpen = false;
            if (this.releaseTrap) {
                this.releaseTrap();
                this.releaseTrap = null;
            }
        }
    }"
    class="min-h-screen bg-canvas text-navy-900 font-sans antialiased"
>
    <a href="#main-content" class="skip-link">Lewati ke konten admin</a>

    @php
        $menuGroups = [
            [
                'label' => 'Operasional',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
                    ['label' => 'Pesanan', 'route' => 'admin.orders.index', 'active' => request()->routeIs('admin.orders.*')],
                ],
            ],
            [
                'label' => 'Katalog & Konten',
                'items' => [
                    ['label' => 'Produk & Kategori', 'route' => 'admin.products.index', 'active' => request()->routeIs('admin.products.*')],
                    ['label' => 'Tarif & Variasi', 'route' => 'admin.tariffs.index', 'active' => request()->routeIs('admin.tariffs.*')],
                    ['label' => 'Galeri', 'route' => 'admin.gallery.index', 'active' => request()->routeIs('admin.gallery.*')],
                    ['label' => 'Panduan File Desain', 'route' => 'admin.guides.index', 'active' => request()->routeIs('admin.guides.*')],
                ],
            ],
        ];
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Admin Top Header -->
        <header data-dark-surface class="lg:hidden bg-navy-900 text-white px-4 h-16 flex items-center justify-between gap-3 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 min-h-11">
                <x-brand-logo size="sm">
                    <span class="font-bold text-white">Admin</span>
                </x-brand-logo>
            </a>
            <button
                type="button"
                @click="openSidebar()"
                :aria-expanded="sidebarOpen.toString()"
                aria-controls="admin-mobile-drawer"
                class="min-h-11 px-3 inline-flex items-center gap-2 rounded-lg border border-white/30 text-sm font-semibold text-white hover:bg-navy-800"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 7H20M4 12H20M4 17H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span>Menu Admin</span>
            </button>
        </header>

        <!-- Desktop Persistent Rail -->
        <aside data-dark-surface class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-navy-900 text-white">
            <div class="px-5 h-16 flex items-center border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 min-h-11">
                    <x-brand-logo size="sm">
                        <span class="text-base font-bold text-white">Admin</span>
                    </x-brand-logo>
                </a>
            </div>

            <nav aria-label="Menu Admin" class="flex-1 py-4 space-y-5 overflow-y-auto">
                @foreach ($menuGroups as $group)
                    <div>
                        <p class="px-5 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#C7CEE8]">{{ $group['label'] }}</p>
                        <ul class="space-y-0.5">
                            @foreach ($group['items'] as $item)
                                <li>
                                    <a
                                        href="{{ route($item['route']) }}"
                                        @if ($item['active']) aria-current="page" @endif
                                        class="relative min-h-11 px-5 flex items-center text-sm transition-colors {{ $item['active'] ? 'bg-pink-500 text-white font-bold' : 'text-[#E4E8F7] hover:bg-navy-800 font-medium' }}"
                                    >
                                        @if ($item['active'])
                                            <span aria-hidden="true" class="absolute left-0 top-1.5 bottom-1.5 w-1 bg-white rounded-r"></span>
                                        @endif
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <div class="pt-3 border-t border-white/10">
                    <p class="px-5 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#C7CEE8]">Lainnya</p>
                    <ul class="space-y-0.5">
                        <li>
                            <a
                                href="{{ route('home') }}"
                                class="min-h-11 px-5 flex items-center text-sm font-medium text-[#E4E8F7] hover:bg-navy-800"
                            >
                                Lihat Website
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full min-h-11 px-5 flex items-center text-left text-sm font-medium text-[#E4E8F7] hover:bg-navy-800"
                                >
                                    Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- Mobile Slide-Over Drawer -->
        <div
            x-show="sidebarOpen"
            x-cloak
            class="lg:hidden fixed inset-0 z-50 flex"
            role="dialog"
            aria-modal="true"
            aria-label="Navigasi Admin"
        >
            <div @click="closeSidebar()" class="fixed inset-0 bg-navy-950/60" aria-hidden="true"></div>

            <aside
                id="admin-mobile-drawer"
                x-ref="mobileDrawer"
                data-dark-surface
                class="relative z-10 w-72 max-w-[85vw] bg-navy-900 text-white flex flex-col h-full shadow-xl"
            >
                <div class="px-5 h-16 flex items-center justify-between border-b border-white/10">
                    <x-brand-logo size="sm">
                        <span class="text-base font-bold text-white">Admin</span>
                    </x-brand-logo>
                    <button
                        type="button"
                        @click="closeSidebar()"
                        aria-label="Tutup menu admin"
                        class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-lg text-white hover:bg-navy-800"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <nav aria-label="Menu Admin Seluler" class="flex-1 py-4 space-y-5 overflow-y-auto">
                    @foreach ($menuGroups as $group)
                        <div>
                            <p class="px-5 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#C7CEE8]">{{ $group['label'] }}</p>
                            <ul class="space-y-0.5">
                                @foreach ($group['items'] as $item)
                                    <li>
                                        <a
                                            href="{{ route($item['route']) }}"
                                            @if ($item['active']) aria-current="page" @endif
                                            class="relative min-h-11 px-5 flex items-center text-sm {{ $item['active'] ? 'bg-pink-500 text-white font-bold' : 'text-[#E4E8F7] hover:bg-navy-800 font-medium' }}"
                                        >
                                            @if ($item['active'])
                                                <span aria-hidden="true" class="absolute left-0 top-1.5 bottom-1.5 w-1 bg-white rounded-r"></span>
                                            @endif
                                            <span>{{ $item['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    <div class="pt-3 border-t border-white/10">
                        <ul class="space-y-0.5">
                            <li>
                                <a href="{{ route('home') }}" class="min-h-11 px-5 flex items-center text-sm font-medium text-[#E4E8F7] hover:bg-navy-800">
                                    Lihat Website
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full min-h-11 px-5 flex items-center text-left text-sm font-medium text-[#E4E8F7] hover:bg-navy-800">
                                        Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </nav>
            </aside>
        </div>

        <!-- Main Workspace -->
        <div class="flex-1 min-w-0 flex flex-col">
            <main id="main-content" tabindex="-1" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-extrabold text-navy-900 tracking-tight">@yield('page_title')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-sm text-navy-600 mt-1">@yield('page_subtitle')</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        @yield('page_actions')
                    </div>
                </div>

                @if (session('status'))
                    <div role="status" aria-live="polite" class="mb-5 rounded-xl border border-[#86EFAC] bg-[#D8F3E2] px-4 py-3 text-sm font-medium text-[#14532D] flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3.5 8.5L6.5 11.5L12.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-5 rounded-xl border border-[#FCA5A5] bg-[#FEE2E2] px-4 py-3 text-sm font-medium text-[#991B1B] flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M8 5V8.5M8 11H8.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-xl border border-[#FCA5A5] bg-[#FEE2E2] px-4 py-3 text-sm text-[#991B1B]">
                        <p class="font-semibold mb-1">Periksa kembali isian berikut:</p>
                        <ul class="list-disc pl-5 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
