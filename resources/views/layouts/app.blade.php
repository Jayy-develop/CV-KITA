<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CV Kita — Studio Pembuat CV Editorial & ATS-Friendly')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Inter:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Merriweather:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#FAFAF7] text-[#0B2B26] font-sans antialiased selection:bg-[#0D9488]/20 selection:text-[#0B2B26]">
    @hasSection('hide_nav')
    @else
        <header x-data="{ mobileMenu: false }" class="sticky top-0 z-40 border-b border-[#E6E2D8] bg-[#FAFAF7]/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
                {{-- Signature Folded-Paper Emblem + Editorial Wordmark --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <span class="relative flex h-9 w-9 items-center justify-center rounded-xl bg-[#0B2B26] text-white shadow-sm transition group-hover:bg-[#0D9488]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9.5 13h5M9.5 16.5h3.5"/>
                        </svg>
                    </span>
                    <span class="flex items-baseline gap-1">
                        <span class="font-display text-xl font-bold tracking-tight text-[#0B2B26]">CV</span>
                        <span class="font-display text-xl italic font-semibold text-[#0D9488]">Kita</span>
                    </span>
                </a>

                {{-- Center Nav --}}
                <nav class="hidden items-center gap-8 text-sm font-semibold text-[#0B2B26]/70 md:flex">
                    <a href="{{ route('templates.index') }}" class="transition hover:text-[#0B2B26] {{ request()->routeIs('templates.*') ? 'text-[#0B2B26]' : '' }}">Studio Template</a>
                    <a href="{{ route('home') }}#anatomi-ats" class="transition hover:text-[#0B2B26]">Anatomi ATS</a>
                    <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="transition hover:text-[#0B2B26]">Contoh CV</a>
                    <a href="{{ route('home') }}#faq" class="transition hover:text-[#0B2B26]">FAQ</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="transition hover:text-[#0D9488] {{ request()->routeIs('dashboard') ? 'text-[#0D9488]' : '' }}">Dashboard</a>
                    @endauth
                </nav>

                {{-- Right Actions (Squircle Tactile Buttons) --}}
                <div class="hidden items-center gap-2.5 md:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl border border-[#E6E2D8] bg-white px-4 py-2 text-sm font-semibold text-[#0B2B26] transition hover:border-[#0B2B26]/30">
                            {{ auth()->user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-[#0B2B26]/60 transition hover:bg-[#F3EFE6] hover:text-[#0B2B26]">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl border border-[#E6E2D8] bg-white px-4 py-2 text-sm font-semibold text-[#0B2B26] transition hover:border-[#0B2B26]/30 hover:bg-[#F3EFE6]/50">
                            Masuk
                        </a>
                        <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#0B2B26] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#0D9488]">
                            Rakit CV Sekarang
                            <svg class="h-4 w-4 text-[#F59E0B]" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @endauth
                </div>

                {{-- Mobile --}}
                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ route('resumes.quick-start') }}" class="rounded-xl bg-[#0B2B26] px-4 py-2 text-xs font-bold text-white">Rakit CV</a>
                    <button type="button" @click="mobileMenu = !mobileMenu" class="rounded-xl border border-[#E6E2D8] bg-white p-2 text-[#0B2B26]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Dropdown --}}
            <div x-show="mobileMenu" x-cloak class="border-t border-[#E6E2D8] bg-[#FAFAF7] px-4 py-4 space-y-2 md:hidden">
                <a href="{{ route('templates.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-[#0B2B26] hover:bg-[#F3EFE6]">Studio Template</a>
                <a href="{{ route('home') }}#anatomi-ats" @click="mobileMenu = false" class="block rounded-xl px-3 py-2 text-sm font-semibold text-[#0B2B26] hover:bg-[#F3EFE6]">Anatomi ATS</a>
                <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-[#0B2B26] hover:bg-[#F3EFE6]">Contoh CV</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-[#0D9488] hover:bg-[#F3EFE6]">Dashboard Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-white px-3 py-2 text-left text-sm font-semibold text-[#0B2B26]">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-center text-sm font-semibold text-[#0B2B26]">Masuk</a>
                @endauth
            </div>
        </header>
    @endif

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-5 right-5 z-50 flex items-center gap-2.5 rounded-xl bg-[#0B2B26] px-5 py-3 text-xs font-semibold text-white shadow-2xl ring-1 ring-white/10">
            <span class="h-2 w-2 rounded-full bg-[#34D399]"></span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @hasSection('hide_footer')
    @else
        <footer class="border-t border-[#E6E2D8] bg-[#FAFAF7]">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#0B2B26] text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1z"/>
                                </svg>
                            </span>
                            <span class="font-display text-xl font-bold text-[#0B2B26]">CV <em class="text-[#0D9488]">Kita</em></span>
                        </a>
                        <p class="mt-4 text-sm leading-relaxed text-[#0B2B26]/65">
                            Studio pembuat CV editorial & ramah ATS untuk talenta Indonesia. Rapi layaknya dokumen cetak desainer, tajam saat diekspor ke PDF.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#0B2B26]/45">Studio</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-medium text-[#0B2B26]/75">
                            <li><a href="{{ route('resumes.quick-start') }}" class="hover:text-[#0D9488]">Rakit CV Baru</a></li>
                            <li><a href="{{ route('templates.index') }}" class="hover:text-[#0D9488]">Koleksi Template</a></li>
                            <li><a href="{{ route('public.resume.show', 'raka-pratama') }}" class="hover:text-[#0D9488]">Contoh CV Publik</a></li>
                            <li><a href="{{ route('dashboard') }}" class="hover:text-[#0D9488]">Dashboard CV</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#0B2B26]/45">Template</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-medium text-[#0B2B26]/75">
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'ats-classic']) }}" class="hover:text-[#0D9488]">ATS Classic</a></li>
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'modern-minimal']) }}" class="hover:text-[#0D9488]">Modern Minimal</a></li>
                            <li><a href="{{ route('resumes.quick-start', ['template' => 'two-column']) }}" class="hover:text-[#0D9488]">Two-Column Pro</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#0B2B26]/45">Akses</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-medium text-[#0B2B26]/75">
                            <li><a href="{{ route('login') }}" class="hover:text-[#0D9488]">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-[#0D9488]">Daftar Gratis</a></li>
                            <li><a href="{{ route('home') }}#faq" class="hover:text-[#0D9488]">Pertanyaan Umum</a></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-[#E6E2D8] pt-8 text-xs text-[#0B2B26]/50 sm:flex-row">
                    <p>&copy; {{ date('Y') }} CV Kita · Dibuat dengan presisi menggunakan Laravel 13 & Chromium PDF.</p>
                    <span class="rounded-lg border border-[#E6E2D8] bg-white px-3 py-1 font-semibold text-[#0B2B26]/70">Edisi Indonesia · A4 Standard</span>
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
