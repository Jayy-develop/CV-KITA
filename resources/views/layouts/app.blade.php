<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CV Kita — Buat CV Profesional & ATS-Friendly dalam Hitungan Menit')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 font-sans antialiased selection:bg-indigo-100 selection:text-indigo-900">
    @hasSection('hide_nav')
    @else
        <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-white shadow-sm transition group-hover:bg-indigo-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold tracking-tight text-slate-900">CV <span class="text-indigo-600">Kita</span></span>
                </a>

                <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
                    <a href="{{ route('home') }}" class="transition hover:text-slate-900 {{ request()->routeIs('home') ? 'text-slate-900 font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('templates.index') }}" class="transition hover:text-slate-900 {{ request()->routeIs('templates.*') ? 'text-slate-900 font-semibold' : '' }}">Template CV</a>
                    <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="transition hover:text-slate-900">Contoh CV</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="transition hover:text-slate-900 {{ request()->routeIs('dashboard') ? 'text-indigo-600 font-semibold' : '' }}">Dashboard Saya</a>
                    @endauth
                </nav>

                <div class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ route('dashboard') }}" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 sm:inline-flex">
                            {{ auth()->user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Masuk
                        </a>
                        <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-600">
                            Buat CV Gratis
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @endauth
                </div>
            </div>
        </header>
    @endif

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-5 right-5 z-50 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 shadow-lg">
            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @hasSection('hide_footer')
    @else
        <footer class="mt-20 border-t border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <div class="flex items-center gap-2 font-semibold text-slate-800">
                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-slate-900 text-xs font-bold text-white">CK</span>
                    <span>CV Kita</span>
                    <span class="font-normal text-slate-400">· Dibangun dengan Laravel & Chromium PDF</span>
                </div>
                <div class="flex items-center gap-5">
                    <a href="{{ route('templates.index') }}" class="hover:text-slate-800">Template</a>
                    <a href="{{ route('resumes.quick-start') }}" class="hover:text-slate-800">Editor CV</a>
                    <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="hover:text-slate-800">Contoh Publik</a>
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
