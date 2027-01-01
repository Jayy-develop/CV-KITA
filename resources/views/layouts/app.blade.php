<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CV KITA — Precision CV Workbench & ATS PDF Engine')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#F7F7F5] text-[#09090B] font-sans antialiased selection:bg-[#C8FF00] selection:text-[#09090B]">
    @hasSection('hide_nav')
    @else
        <header x-data="{ mobileMenu: false }" class="sticky top-0 z-40 border-b border-[#09090B]/12 bg-[#F7F7F5]/90 backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-[1440px] items-center justify-between px-4 sm:px-6 lg:px-8">
                {{-- Left: Brutalist-Minimal Swiss Brand Mark --}}
                <div class="flex items-center gap-5">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#09090B] font-mono-tech text-xs font-bold text-[#C8FF00] transition group-hover:bg-[#0047FF] group-hover:text-white">
                            CK
                        </span>
                        <span class="font-display text-lg font-extrabold tracking-[-0.03em] text-[#09090B]">
                            CV<span class="text-[#0047FF]">—</span>KITA
                        </span>
                    </a>

                    <span class="hidden items-center gap-1.5 border-l border-[#09090B]/15 pl-5 font-mono-tech text-[10px] font-semibold uppercase tracking-widest text-zinc-500 xl:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0047FF]"></span>
                        A4 VECTOR · ATS READY
                    </span>
                </div>

                {{-- Center Nav --}}
                <nav class="hidden items-center gap-7 text-xs font-semibold uppercase tracking-[0.08em] text-zinc-600 md:flex">
                    <a href="{{ route('templates.index') }}" class="transition hover:text-[#09090B] {{ request()->routeIs('templates.*') ? 'text-[#0047FF]' : '' }}">Templates</a>
                    <a href="{{ route('home') }}#ats-diff" class="transition hover:text-[#09090B]">ATS X-Ray</a>
                    <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="transition hover:text-[#09090B]">Contoh Live</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="transition hover:text-[#0047FF] {{ request()->routeIs('dashboard') ? 'text-[#0047FF]' : '' }}">Dashboard</a>
                    @endauth
                </nav>

                {{-- Right Actions --}}
                <div class="hidden items-center gap-2.5 md:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-md border border-[#09090B]/15 bg-white px-3.5 py-2 text-xs font-semibold text-[#09090B] transition hover:border-[#09090B]">
                            {{ auth()->user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-md px-3 py-2 font-mono-tech text-[11px] font-semibold uppercase text-zinc-500 transition hover:bg-zinc-200/70 hover:text-[#09090B]">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-md px-3.5 py-2 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-200/70 hover:text-[#09090B]">
                            Masuk
                        </a>
                        <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-md bg-[#09090B] px-4 py-2 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#0047FF]">
                            Buat CV
                            <span class="font-mono-tech text-[#C8FF00]">↗</span>
                        </a>
                    @endauth
                </div>

                {{-- Mobile --}}
                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ route('resumes.quick-start') }}" class="rounded-md bg-[#09090B] px-3.5 py-2 text-[11px] font-bold uppercase tracking-wider text-white">Buat CV ↗</a>
                    <button type="button" @click="mobileMenu = !mobileMenu" class="rounded-md border border-[#09090B]/15 bg-white p-2 text-[#09090B]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Dropdown --}}
            <div x-show="mobileMenu" x-cloak class="border-t border-[#09090B]/10 bg-[#F7F7F5] px-4 py-3 space-y-1.5 md:hidden">
                <a href="{{ route('templates.index') }}" class="block rounded-md px-3 py-2 text-xs font-bold uppercase tracking-wider text-[#09090B] hover:bg-zinc-200/60">Templates</a>
                <a href="{{ route('home') }}#ats-diff" @click="mobileMenu = false" class="block rounded-md px-3 py-2 text-xs font-bold uppercase tracking-wider text-[#09090B] hover:bg-zinc-200/60">ATS X-Ray</a>
                <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="block rounded-md px-3 py-2 text-xs font-bold uppercase tracking-wider text-[#09090B] hover:bg-zinc-200/60">Contoh Live</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block rounded-md px-3 py-2 text-xs font-bold uppercase tracking-wider text-[#0047FF]">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="block rounded-md border border-[#09090B]/15 bg-white px-3 py-2 text-center text-xs font-bold uppercase tracking-wider text-[#09090B]">Masuk</a>
                @endauth
            </div>
        </header>
    @endif

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-5 right-5 z-50 flex items-center gap-2.5 rounded-md bg-[#09090B] px-4 py-3 font-mono-tech text-xs font-semibold text-white shadow-2xl ring-1 ring-white/15">
            <span class="h-2 w-2 rounded-full bg-[#C8FF00]"></span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @hasSection('hide_footer')
    @else
        <footer class="border-t border-[#09090B]/12 bg-[#F7F7F5]">
            <div class="mx-auto max-w-[1440px] px-4 py-10 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-8 md:flex-row md:items-center">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-md bg-[#09090B] font-mono-tech text-[11px] font-bold text-[#C8FF00]">CK</span>
                        <span class="font-display text-base font-extrabold tracking-tight">CV—KITA</span>
                        <span class="font-mono-tech text-[11px] text-zinc-400">// LARAVEL 13 + CHROMIUM A4</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-6 font-mono-tech text-[11px] font-semibold uppercase tracking-wider text-zinc-600">
                        <a href="{{ route('templates.index') }}" class="hover:text-[#0047FF]">Templates</a>
                        <a href="{{ route('resumes.quick-start') }}" class="hover:text-[#0047FF]">Editor</a>
                        <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="hover:text-[#0047FF]">Contoh Publik</a>
                        <a href="{{ route('login') }}" class="hover:text-[#0047FF]">Masuk</a>
                    </div>
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
