<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CV Kita — Buat CV Profesional & ATS-Friendly Seperti Pro')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-white text-[#141414] font-sans antialiased selection:bg-[#FCE9E4] selection:text-[#EA4C2A]">
    @hasSection('hide_nav')
    @else
        <header x-data="{ mobileMenu: false }" class="sticky top-0 z-40 border-b border-neutral-100 bg-white/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                {{-- Brand Wordmark --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#141414] text-white transition group-hover:bg-[#EA4C2A]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="text-xl font-extrabold tracking-tight text-[#141414]">cv<span class="text-[#EA4C2A]">kita</span></span>
                </a>

                {{-- Center Nav --}}
                <nav class="hidden items-center gap-8 text-sm font-semibold text-neutral-600 md:flex">
                    <a href="{{ route('templates.index') }}" class="transition hover:text-[#141414] {{ request()->routeIs('templates.*') ? 'text-[#141414]' : '' }}">Template CV</a>
                    <a href="{{ route('home') }}#cara-kerja" class="transition hover:text-[#141414]">Cara Kerja</a>
                    <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="transition hover:text-[#141414]">Contoh CV</a>
                    <a href="{{ route('home') }}#faq" class="transition hover:text-[#141414]">FAQ</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="transition hover:text-[#EA4C2A] {{ request()->routeIs('dashboard') ? 'text-[#EA4C2A]' : '' }}">Dashboard</a>
                    @endauth
                </nav>

                {{-- Right Actions --}}
                <div class="hidden items-center gap-2.5 md:flex">
                    <span class="rounded-full px-2.5 py-1 text-xs font-bold tracking-wide text-neutral-400">ID</span>
                    <span class="h-5 w-px bg-neutral-200"></span>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full bg-neutral-100 px-4 py-2 text-sm font-semibold text-[#141414] transition hover:bg-neutral-200">
                            {{ auth()->user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full px-3.5 py-2 text-sm font-semibold text-neutral-500 transition hover:bg-neutral-100 hover:text-[#141414]">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full bg-neutral-100 px-5 py-2.5 text-sm font-semibold text-[#141414] transition hover:bg-neutral-200">
                            Masuk
                        </a>
                        <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#EA4C2A] px-5 py-2.5 text-sm font-bold text-white shadow-sm shadow-[#EA4C2A]/20 transition hover:bg-[#D63E1E]">
                            Buat CV
                        </a>
                    @endauth
                </div>

                {{-- Mobile Menu Toggle --}}
                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ route('resumes.quick-start') }}" class="rounded-full bg-[#EA4C2A] px-4 py-2 text-xs font-bold text-white">
                        Buat CV
                    </a>
                    <button type="button" @click="mobileMenu = !mobileMenu" class="rounded-full bg-neutral-100 p-2 text-[#141414]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Dropdown --}}
            <div x-show="mobileMenu" x-cloak class="border-t border-neutral-100 bg-white px-4 py-4 space-y-2 md:hidden">
                <a href="{{ route('templates.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-neutral-700 hover:bg-neutral-100">Template CV</a>
                <a href="{{ route('home') }}#cara-kerja" @click="mobileMenu = false" class="block rounded-xl px-3 py-2 text-sm font-semibold text-neutral-700 hover:bg-neutral-100">Cara Kerja</a>
                <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-neutral-700 hover:bg-neutral-100">Contoh CV</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-[#EA4C2A] hover:bg-neutral-100">Dashboard Saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-neutral-100 px-3 py-2 text-left text-sm font-semibold text-neutral-700">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block rounded-xl bg-neutral-100 px-3 py-2 text-center text-sm font-semibold text-[#141414]">Masuk</a>
                @endauth
            </div>
        </header>
    @endif

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-5 right-5 z-50 flex items-center gap-2.5 rounded-full bg-[#141414] px-5 py-3 text-xs font-semibold text-white shadow-2xl">
            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @hasSection('hide_footer')
    @else
        <footer class="border-t border-neutral-100 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <a href="{{ route('home') }}" class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#141414] text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>
                            <span class="text-xl font-extrabold tracking-tight text-[#141414]">cv<span class="text-[#EA4C2A]">kita</span></span>
                        </a>
                        <p class="mt-4 text-sm leading-relaxed text-neutral-500">
                            Platform pembuat CV modern ramah ATS untuk talenta Indonesia. Buat, sesuaikan, dan unduh PDF tajam dalam hitungan menit.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Produk</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-medium text-neutral-600">
                            <li><a href="{{ route('resumes.quick-start') }}" class="hover:text-[#EA4C2A]">Buat CV Baru</a></li>
                            <li><a href="{{ route('templates.index') }}" class="hover:text-[#EA4C2A]">Galeri Template</a></li>
                            <li><a href="{{ route('public.resume.show', 'raka-pratama') }}" class="hover:text-[#EA4C2A]">Contoh CV Publik</a></li>
                            <li><a href="{{ route('dashboard') }}" class="hover:text-[#EA4C2A]">Dashboard CV</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Template Populer</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-medium text-neutral-600">
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'ats-classic']) }}" class="hover:text-[#EA4C2A]">ATS Classic</a></li>
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'modern-minimal']) }}" class="hover:text-[#EA4C2A]">Modern Minimal</a></li>
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'two-column']) }}" class="hover:text-[#EA4C2A]">Two-Column Pro</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Akun & Bantuan</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-medium text-neutral-600">
                            <li><a href="{{ route('login') }}" class="hover:text-[#EA4C2A]">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-[#EA4C2A]">Daftar Gratis</a></li>
                            <li><a href="{{ route('home') }}#faq" class="hover:text-[#EA4C2A]">Pertanyaan Umum (FAQ)</a></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-neutral-100 pt-8 text-xs text-neutral-400 sm:flex-row">
                    <p>&copy; {{ date('Y') }} CV Kita. Dibangun dengan Laravel 13, Tailwind CSS & Chromium PDF.</p>
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-neutral-100 px-3 py-1 font-semibold text-neutral-600">Bahasa Indonesia (ID)</span>
                    </div>
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
