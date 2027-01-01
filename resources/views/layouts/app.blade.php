<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CV Kita — Buat CV Rapi & Siap Kirim dalam 5 Menit')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#F8F9FB] text-[#09090B] font-sans antialiased selection:bg-[#C8FF00] selection:text-[#09090B]">
    @hasSection('hide_nav')
    @else
        <header x-data="{ mobileMenu: false }" class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/90 backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="group inline-flex items-center">
                    <x-brand-logo size="md" />
                </a>

                <nav class="hidden items-center gap-7 text-sm font-semibold text-zinc-600 md:flex">
                    <a href="{{ route('home') }}#cara-pakai" class="transition hover:text-[#09090B]">Cara Pakai</a>
                    <a href="{{ route('templates.index') }}" class="transition hover:text-[#09090B] {{ request()->routeIs('templates.*') ? 'text-[#0047FF]' : '' }}">Template CV</a>
                    <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="transition hover:text-[#09090B]">Contoh CV</a>
                    <a href="{{ route('home') }}#faq" class="transition hover:text-[#09090B]">Bantuan</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="transition hover:text-[#0047FF] {{ request()->routeIs('dashboard') ? 'text-[#0047FF]' : '' }}">CV Saya</a>
                    @endauth
                </nav>

                <div class="hidden items-center gap-2.5 md:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-[#09090B] transition hover:bg-zinc-50">
                            {{ auth()->user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg px-3.5 py-2 text-sm font-semibold text-zinc-500 transition hover:bg-zinc-100 hover:text-[#09090B]">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100 hover:text-[#09090B]">
                            Masuk
                        </a>
                        <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#0047FF] px-4 py-2.5 text-sm font-bold text-white shadow-sm shadow-[#0047FF]/20 transition hover:bg-[#09090B]">
                            Buat CV Gratis
                            <span class="text-[#C8FF00]">→</span>
                        </a>
                    @endauth
                </div>

                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ route('resumes.quick-start') }}" class="rounded-lg bg-[#0047FF] px-3.5 py-2 text-xs font-bold text-white">Buat CV</a>
                    <button type="button" @click="mobileMenu = !mobileMenu" class="rounded-lg border border-zinc-200 bg-white p-2 text-[#09090B]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="mobileMenu" x-cloak class="border-t border-zinc-200 bg-white px-4 py-3 space-y-1.5 md:hidden">
                <a href="{{ route('home') }}#cara-pakai" @click="mobileMenu = false" class="block rounded-lg px-3 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-100">Cara Pakai</a>
                <a href="{{ route('templates.index') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-100">Template CV</a>
                <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-100">Contoh CV</a>
                <a href="{{ route('home') }}#faq" @click="mobileMenu = false" class="block rounded-lg px-3 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-100">Bantuan & FAQ</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-[#0047FF]">CV Saya</a>
                @else
                    <a href="{{ route('login') }}" class="block rounded-lg border border-zinc-200 px-3 py-2 text-center text-sm font-semibold text-[#09090B]">Masuk</a>
                @endauth
            </div>
        </header>
    @endif

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-5 right-5 z-50 flex items-center gap-2.5 rounded-xl bg-[#09090B] px-5 py-3 text-xs font-semibold text-white shadow-2xl">
            <span class="h-2 w-2 rounded-full bg-[#C8FF00]"></span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @hasSection('hide_footer')
    @else
        <footer class="border-t border-zinc-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <x-brand-logo size="md" />
                        <p class="mt-3 text-sm leading-relaxed text-zinc-500">
                            Pembuat CV online gratis untuk pelajar, lulusan baru, dan profesional di seluruh Indonesia.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-400">Menu Utama</h3>
                        <ul class="mt-3 space-y-2 text-sm font-medium text-zinc-600">
                            <li><a href="{{ route('resumes.quick-start') }}" class="hover:text-[#0047FF]">Buat CV Baru</a></li>
                            <li><a href="{{ route('templates.index') }}" class="hover:text-[#0047FF]">Galeri Template</a></li>
                            <li><a href="{{ route('public.resume.show', 'raka-pratama') }}" class="hover:text-[#0047FF]">Lihat Contoh CV</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-400">Pilihan Template</h3>
                        <ul class="mt-3 space-y-2 text-sm font-medium text-zinc-600">
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'ats-classic']) }}" class="hover:text-[#0047FF]">Klasik Rapi</a></li>
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'modern-minimal']) }}" class="hover:text-[#0047FF]">Modern Minimalis</a></li>
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'two-column']) }}" class="hover:text-[#0047FF]">Elegan 2 Kolom</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-400">Akun</h3>
                        <ul class="mt-3 space-y-2 text-sm font-medium text-zinc-600">
                            <li><a href="{{ route('login') }}" class="hover:text-[#0047FF]">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-[#0047FF]">Daftar Gratis</a></li>
                            <li><a href="{{ route('home') }}#faq" class="hover:text-[#0047FF]">Pertanyaan Umum</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-zinc-100 pt-6 text-xs text-zinc-400 sm:flex-row">
                    <span>&copy; {{ date('Y') }} CV Kita. Gratis & mudah digunakan untuk semua kalangan.</span>
                    <span class="rounded-full bg-zinc-100 px-3 py-1 font-semibold text-zinc-600">Bahasa Indonesia · Ukuran A4</span>
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
