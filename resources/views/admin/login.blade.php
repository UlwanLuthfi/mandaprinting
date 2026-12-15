<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Manda Printing</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-pink-100 via-pink-50 to-pink-100 text-navy-900 font-sans antialiased flex items-center justify-center p-4">
    <main id="main-content" class="w-full max-w-md">
        <div class="rounded-2xl border border-border-subtle bg-white p-7 sm:p-8 shadow-sm">
            <div class="flex flex-col items-center text-center">
                <x-brand-logo />
                <h1 class="mt-4 text-2xl font-extrabold text-navy-900 tracking-tight">Login Admin</h1>
                <p class="mt-1 text-sm text-navy-600">Masuk untuk mengelola Manda Printing</p>
            </div>

            @if (session('status'))
                <div role="status" class="mt-5 rounded-xl border border-[#86EFAC] bg-[#D8F3E2] px-4 py-3 text-sm font-medium text-[#14532D]">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="mt-5 rounded-xl border border-[#FCA5A5] bg-[#FEE2E2] px-4 py-3 text-sm font-medium text-[#991B1B]">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-[#FCA5A5] bg-[#FEE2E2] px-4 py-3 text-sm font-medium text-[#991B1B]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4" x-data="{ showPassword: false }">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-bold text-navy-900 mb-1.5">Username</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        autocomplete="username"
                        required
                        value="{{ old('username') }}"
                        placeholder="Masukkan username admin"
                        class="w-full min-h-11 rounded-lg border border-border-control bg-white px-3.5 text-sm text-navy-900 placeholder:text-navy-500"
                    />
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-navy-900 mb-1.5">Password</label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan password"
                            class="w-full min-h-11 rounded-lg border border-border-control bg-white pl-3.5 pr-20 text-sm text-navy-900 placeholder:text-navy-500"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 min-h-9 px-2.5 rounded-md text-xs font-semibold text-navy-700 hover:bg-surface-tint"
                        >
                            <span x-text="showPassword ? 'Tutup' : 'Lihat'">Lihat</span>
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full min-h-11 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold transition-colors"
                >
                    Masuk
                </button>
            </form>

            @if (app()->environment('local'))
                <div class="mt-5 rounded-lg bg-canvas border border-border-subtle px-3.5 py-2.5 text-xs text-navy-600 text-center">
                    Akun bawaan seeder lokal: <span class="font-mono font-semibold text-navy-900">admin</span> / <span class="font-mono font-semibold text-navy-900">mandaprinting123</span>
                </div>
            @endif

            <div class="mt-4 text-center">
                <a href="{{ route('home') }}" class="min-h-11 inline-flex items-center text-xs font-semibold text-navy-700 hover:text-pink-500 underline underline-offset-4">
                    Kembali ke Website
                </a>
            </div>
        </div>
    </main>
</body>
</html>
