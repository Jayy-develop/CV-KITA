@php
    $appBaseUrl = rtrim((string) config('app.url', 'https://cvkita.biz.id'), '/');
    $currentPath = '/'.ltrim(request()->path(), '/');
    if ($currentPath === '//' || request()->path() === '/') {
        $currentPath = '/';
    }
    $defaultCanonical = $appBaseUrl.($currentPath === '/' ? '/' : $currentPath);
    $seoDecode = static fn (string $val): string => html_entity_decode(trim($val), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $seoTitle = $seoDecode($__env->yieldContent('title', 'CV Kita — Buat CV Online Gratis, Rapi & ATS Friendly (Manual & AI)'));
    $seoDescription = $seoDecode($__env->yieldContent('meta_description', 'Buat CV online gratis di CV Kita dalam 5 menit. Pilih template CV ATS-friendly & modern, susun otomatis pakai AI, dan unduh PDF ukuran A4 tanpa watermark.'));
    $seoKeywords = $seoDecode($__env->yieldContent('meta_keywords', 'buat cv online gratis, bikin cv gratis, template cv ats friendly, buat cv pakai ai, cv maker indonesia, contoh cv lamaran kerja, cv pdf a4'));
    $seoRobots = $seoDecode($__env->yieldContent('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));
    $seoCanonical = $seoDecode($__env->yieldContent('canonical', $defaultCanonical));
    $seoOgType = $seoDecode($__env->yieldContent('og_type', 'website'));
    $seoOgImage = $seoDecode($__env->yieldContent('og_image', $appBaseUrl.'/images/og-cv-kita.png'));
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seoTitle }}</title>

    {{-- Primary SEO Meta --}}
    <meta name="google-site-verification" content="h5ViqJXKEcIrjxEl1WXLuzGaNdeKf7sbZTCswLHj4Ac">
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="author" content="CV Kita">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="googlebot" content="{{ $seoRobots }}">
    <meta name="theme-color" content="#2563EB">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="id" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $seoCanonical }}">

    {{-- Open Graph / WhatsApp / Facebook / LinkedIn --}}
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="CV Kita">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoOgImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="CV Kita — Pembuat CV Online Gratis & Asisten AI Indonesia">

    {{-- Twitter / X Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoOgImage }}">

    {{-- Icons & Web Manifest --}}
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/favicon.svg">
    <link rel="manifest" href="/site.webmanifest">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('schema')
    @stack('head')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900 font-sans antialiased selection:bg-blue-100 selection:text-blue-900">
    @hasSection('hide_nav')
    @else
        <header x-data="{ mobileMenu: false }" class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/80 backdrop-blur-xl">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="group inline-flex items-center">
                    <x-brand-logo size="md" />
                </a>

                <nav class="hidden items-center gap-1 text-sm font-semibold text-slate-600 md:flex">
                    <a href="{{ route('ai.builder') }}" class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 transition hover:bg-indigo-50 hover:text-indigo-700 {{ request()->routeIs('ai.*') ? 'bg-indigo-50 text-indigo-700' : 'text-indigo-600' }}">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                        Buat pakai AI
                    </a>
                    <a href="{{ route('home') }}#cara-pakai" class="rounded-full px-4 py-2 transition hover:bg-slate-100 hover:text-slate-900">Cara Pakai</a>
                    <a href="{{ route('templates.index') }}" class="rounded-full px-4 py-2 transition hover:bg-slate-100 hover:text-slate-900 {{ request()->routeIs('templates.*') ? 'bg-blue-50 text-blue-700' : '' }}">Template CV</a>
                    <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="rounded-full px-4 py-2 transition hover:bg-slate-100 hover:text-slate-900">Contoh CV</a>
                    <a href="{{ route('home') }}#faq" class="rounded-full px-4 py-2 transition hover:bg-slate-100 hover:text-slate-900">Bantuan</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full px-4 py-2 transition hover:bg-blue-50 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-700' }}">CV Saya</a>
                    @endauth
                </nav>

                <div class="hidden items-center gap-2.5 md:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-sm font-semibold text-slate-800 shadow-2xs transition hover:border-slate-300 hover:bg-slate-50">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-indigo-600 text-[11px] font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full px-3.5 py-2 text-sm font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900">
                            Masuk
                        </a>
                        <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-blue-600/25 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-blue-600/30">
                            Buat CV Gratis
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @endauth
                </div>

                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ route('resumes.quick-start') }}" class="rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-2 text-xs font-bold text-white shadow-sm">Buat CV</a>
                    <button type="button" @click="mobileMenu = !mobileMenu" class="rounded-full border border-slate-200 bg-white p-2 text-slate-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="mobileMenu" x-cloak class="border-t border-slate-100 bg-white px-4 py-3 space-y-1 md:hidden">
                <a href="{{ route('ai.builder') }}" class="block rounded-xl bg-indigo-50 px-3.5 py-2.5 text-sm font-bold text-indigo-700">Buat CV pakai AI</a>
                <a href="{{ route('home') }}#cara-pakai" @click="mobileMenu = false" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cara Pakai</a>
                <a href="{{ route('templates.index') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Template CV</a>
                <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Contoh CV</a>
                <a href="{{ route('home') }}#faq" @click="mobileMenu = false" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Bantuan & FAQ</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block rounded-xl bg-blue-50 px-3.5 py-2.5 text-sm font-bold text-blue-700">CV Saya</a>
                @else
                    <a href="{{ route('login') }}" class="mt-2 block rounded-xl border border-slate-200 px-3.5 py-2.5 text-center text-sm font-bold text-slate-800">Masuk</a>
                @endauth
            </div>
        </header>
    @endif

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-5 right-5 z-50 flex items-center gap-2.5 rounded-2xl bg-slate-900 px-5 py-3.5 text-xs font-semibold text-white shadow-2xl">
            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-400">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @hasSection('hide_footer')
    @else
        <footer class="border-t border-slate-200/80 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <x-brand-logo size="md" />
                        <p class="mt-3.5 text-sm leading-relaxed text-slate-500">
                            Pembuat CV online gratis yang ramah, rapi, dan mudah digunakan oleh pelajar, lulusan baru, hingga profesional di Indonesia.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Menu Utama</h3>
                        <ul class="mt-3.5 space-y-2.5 text-sm font-medium text-slate-600">
                            <li><a href="{{ route('ai.builder') }}" class="transition hover:text-blue-600">Buat CV dengan AI</a></li>
                            <li><a href="{{ route('resumes.quick-start') }}" class="transition hover:text-blue-600">Buat CV Manual</a></li>
                            <li><a href="{{ route('templates.index') }}" class="transition hover:text-blue-600">Galeri Template</a></li>
                            <li><a href="{{ route('public.resume.show', 'raka-pratama') }}" class="transition hover:text-blue-600">Lihat Contoh CV</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Pilihan Template</h3>
                        <ul class="mt-3.5 space-y-2.5 text-sm font-medium text-slate-600">
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'ats-classic']) }}" class="transition hover:text-blue-600">Klasik Rapi</a></li>
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'modern-minimal']) }}" class="transition hover:text-blue-600">Modern Minimalis</a></li>
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'two-column']) }}" class="transition hover:text-blue-600">Elegan 2 Kolom</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Akun & Bantuan</h3>
                        <ul class="mt-3.5 space-y-2.5 text-sm font-medium text-slate-600">
                            <li><a href="{{ route('login') }}" class="transition hover:text-blue-600">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="transition hover:text-blue-600">Daftar Gratis</a></li>
                            <li><a href="{{ route('home') }}#faq" class="transition hover:text-blue-600">Pertanyaan Umum</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-slate-100 pt-6 text-xs text-slate-400 sm:flex-row">
                    <span>&copy; {{ date('Y') }} CV Kita · Gratis & ramah untuk semua kalangan.</span>
                    <span class="rounded-full bg-slate-100 px-3.5 py-1 font-semibold text-slate-600">Bahasa Indonesia · Format A4</span>
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
