@extends('layouts.app')

@section('title', 'Masuk — CV Kita')
@section('meta_description', 'Masuk ke akun CV Kita untuk mengelola, mengedit, dan mengunduh koleksi CV lamaran kerja milikmu.')
@section('robots', 'noindex, nofollow')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
@php
    $showcaseProfiles = [
        [
            'id' => 'karyawan',
            'label' => 'Karyawan',
            'name' => 'Raka Pratama',
            'role' => 'Manajer Operasional & Bisnis',
            'meta' => 'raka@email.id · Jakarta Selatan',
            'accent' => '#2563EB',
            'score' => 97,
            'summary' => 'Berpengalaman 6+ tahun memimpin tim operasional, melayani mitra perusahaan, dan meningkatkan efisiensi kerja harian.',
            'expTitle' => 'Manajer Operasional',
            'expCompany' => 'PT Nusantara Niaga Mandiri',
            'expPeriod' => '2023 – Sekarang',
            'bullets' => [
                'Mengelola 450+ mitra aktif setiap bulan dengan kepuasan 98%.',
                'Memimpin tim 8 orang dan menyusun laporan kinerja bulanan.',
            ],
            'skills' => ['Manajemen Tim', 'Microsoft Excel', 'Laporan Keuangan', 'Negosiasi'],
        ],
        [
            'id' => 'freshgrad',
            'label' => 'Baru Lulus',
            'name' => 'Bagas Mahendra',
            'role' => 'Lulusan Manajemen Bisnis',
            'meta' => 'bagas@email.id · Yogyakarta',
            'accent' => '#059669',
            'score' => 94,
            'summary' => 'Lulusan Universitas Gadjah Mada (IPK 3.86) dengan pengalaman magang operasional & pemasaran serta teliti mengolah laporan.',
            'expTitle' => 'Staf Magang Operasional',
            'expCompany' => 'PT Belanja Nusantara',
            'expPeriod' => 'Jul – Des 2025',
            'bullets' => [
                'Merapikan laporan stok & penjualan yang hemat 8 jam/minggu.',
                'Membantu promo bulanan hingga penjualan meningkat 15%.',
            ],
            'skills' => ['Microsoft Excel', 'Word', 'Presentasi', 'Komunikasi'],
        ],
        [
            'id' => 'kreatif',
            'label' => 'Kreatif',
            'name' => 'Nadia Larasati',
            'role' => 'Desainer Grafis & Konten',
            'meta' => 'nadia@email.id · Bandung',
            'accent' => '#7C3AED',
            'score' => 95,
            'summary' => 'Desainer kreatif 5+ tahun membuat materi promosi, poster, katalog produk, dan konten media sosial yang menarik perhatian.',
            'expTitle' => 'Desainer Grafis Senior',
            'expCompany' => 'Ruang Karya Kreatif',
            'expPeriod' => '2023 – Sekarang',
            'bullets' => [
                'Merancang kampanye produk yang naikkan interaksi audiens 34%.',
                'Menyusun panduan warna dan identitas visual merek.',
            ],
            'skills' => ['Canva', 'Photoshop', 'Konten Sosmed', 'Fotografi'],
        ],
    ];
@endphp

<div
    x-data="{
        email: @js(old('email', '')),
        password: '',
        showPass: false,
        submitting: false,
        demoFilled: false,
        showcase: @js($showcaseProfiles),
        activeIdx: 0,
        get current() { return this.showcase[this.activeIdx]; },
        fillDemo() {
            this.email = 'demo@cvkita.id';
            this.password = 'password123';
            this.demoFilled = true;
            setTimeout(() => this.demoFilled = false, 2000);
        }
    }"
    class="grid min-h-screen bg-[#F8FAFC] lg:grid-cols-12"
>
    {{-- ================= LEFT: CLEAN LUMINOUS FORM ================= --}}
    <div class="relative flex flex-col justify-between bg-white px-6 py-7 sm:px-10 lg:col-span-5 lg:px-14 xl:px-16">
        {{-- Top Nav --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="group inline-flex items-center transition hover:opacity-90">
                <x-brand-logo size="md" />
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Beranda
            </a>
        </div>

        {{-- Form Center --}}
        <div class="mx-auto w-full max-w-[390px] py-8">
            <div class="inline-flex items-center gap-2 rounded-full border border-blue-200/70 bg-blue-50/80 px-3.5 py-1 text-xs font-bold text-blue-700">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-blue-600"></span>
                </span>
                Selamat datang kembali
            </div>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-[34px] sm:leading-[1.15]">
                Masuk ke <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">CV Kita</span>
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Lanjutkan menyusun CV lamaran kerjamu dan unduh PDF rapi kapan saja.
            </p>

            @if ($errors->any())
                <div class="mt-5 flex items-start gap-2.5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" @submit="submitting = true" class="mt-6 space-y-4">
                @csrf

                {{-- Email Field --}}
                <div>
                    <label for="email" class="mb-1.5 block text-xs font-bold text-slate-700">Alamat Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            x-model="email"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3.5 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                        >
                    </div>
                </div>

                {{-- Password Field --}}
                <div>
                    <label for="password" class="mb-1.5 block text-xs font-bold text-slate-700">Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input
                            id="password"
                            :type="showPass ? 'text' : 'password'"
                            name="password"
                            x-model="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3.5 pl-11 pr-12 text-sm font-medium text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                        >
                        <button
                            type="button"
                            @click="showPass = !showPass"
                            :aria-label="showPass ? 'Sembunyikan sandi' : 'Lihat sandi'"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-700"
                        >
                            <svg x-show="!showPass" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="showPass" x-cloak class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Remember --}}
                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600 select-none">
                        <input type="checkbox" name="remember" checked class="h-4 w-4 rounded-md border-slate-300 text-blue-600 focus:ring-blue-500">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                {{-- Primary Submit --}}
                <button
                    type="submit"
                    :disabled="submitting"
                    class="group flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-600/30 disabled:cursor-wait disabled:opacity-75"
                >
                    <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span x-text="submitting ? 'Memasuki akun...' : 'Masuk ke Dashboard'"></span>
                    <svg x-show="!submitting" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
            </form>

            {{-- Divider --}}
            <div class="my-6 flex items-center gap-3">
                <div class="h-px flex-1 bg-slate-200/80"></div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">atau coba cepat</span>
                <div class="h-px flex-1 bg-slate-200/80"></div>
            </div>

            {{-- Friendly 1-Click Demo Card --}}
            <div class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-200/80 bg-gradient-to-r from-emerald-50/90 to-teal-50/60 p-3.5">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-xs font-extrabold text-white shadow-sm">
                        D
                    </span>
                    <div class="min-w-0">
                        <div class="text-xs font-extrabold text-emerald-950">Akun Demo Siap Pakai</div>
                        <div class="truncate text-[11px] font-medium text-emerald-800/80">demo@cvkita.id · password123</div>
                    </div>
                </div>
                <button
                    type="button"
                    @click="fillDemo()"
                    class="shrink-0 rounded-xl bg-white px-3.5 py-2 text-xs font-bold text-emerald-700 shadow-xs ring-1 ring-emerald-200 transition hover:bg-emerald-600 hover:text-white hover:ring-emerald-600"
                    x-text="demoFilled ? 'Terisi ✓' : 'Isi Otomatis'"
                ></button>
            </div>

            {{-- Register Switch --}}
            <p class="mt-6 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-blue-600 transition hover:text-indigo-600 hover:underline">Daftar gratis sekarang</a>
            </p>
        </div>

        {{-- Subtle Bottom Note --}}
        <div class="flex items-center justify-between border-t border-slate-100 pt-4 text-[11px] font-medium text-slate-400">
            <span>Aman & gratis tanpa watermark</span>
            <a href="{{ route('resumes.quick-start') }}" class="font-semibold text-slate-500 transition hover:text-blue-600">Coba tanpa akun →</a>
        </div>
    </div>

    {{-- ================= RIGHT: INTERACTIVE MIDNIGHT SHOWCASE ================= --}}
    <div class="midnight-stage relative hidden flex-col items-center justify-center overflow-hidden p-10 text-white lg:col-span-7 lg:flex xl:p-14">
        <div class="auth-grid-overlay pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-blue-500/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-emerald-400/20 blur-3xl"></div>

        <div class="relative z-10 flex w-full max-w-lg flex-col items-center">
            {{-- Showcase Profile Switcher --}}
            <div class="mb-10 inline-flex items-center gap-1 rounded-full bg-white/10 p-1 ring-1 ring-white/15 backdrop-blur-md">
                <template x-for="(item, idx) in showcase" :key="item.id">
                    <button
                        type="button"
                        @click="activeIdx = idx"
                        :class="activeIdx === idx ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-200 hover:text-white'"
                        class="rounded-full px-4 py-1.5 text-xs font-bold transition"
                        x-text="item.label"
                    ></button>
                </template>
            </div>

            {{-- Card Container with Floating Badges --}}
            <div class="relative w-full">
                {{-- Floating Score Badge --}}
                <div class="float-slow absolute -left-6 -top-7 z-20 flex items-center gap-2.5 rounded-2xl bg-white/95 px-3.5 py-2.5 text-slate-900 shadow-2xl ring-1 ring-white">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-xs font-extrabold text-emerald-700 ring-1 ring-emerald-200" x-text="current.score"></div>
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Skor CV</div>
                        <div class="text-xs font-extrabold text-slate-900">Sangat Siap Kirim</div>
                    </div>
                </div>

                {{-- Live CV Preview Sheet --}}
                <div class="overflow-hidden rounded-3xl bg-white text-slate-900 shadow-[0_32px_90px_-20px_rgba(0,0,0,0.55)] ring-1 ring-white/25 transition-all duration-300">
                    <div class="h-2.5 w-full transition-colors duration-300" :style="`background: linear-gradient(90deg, ${current.accent}, #4F46E5)`"></div>
                    <div class="p-7 sm:p-8 text-[11.5px] leading-relaxed">
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                            <div>
                                <div class="text-2xl font-extrabold tracking-tight text-slate-900" x-text="current.name"></div>
                                <div class="mt-0.5 text-xs font-bold transition-colors duration-300" :style="`color: ${current.accent}`" x-text="current.role"></div>
                            </div>
                            <div class="shrink-0 rounded-xl bg-slate-50 px-3 py-1.5 text-right text-[10px] font-medium text-slate-500 ring-1 ring-slate-100" x-text="current.meta"></div>
                        </div>

                        <div class="mt-4 space-y-4">
                            <p class="text-slate-600" x-text="current.summary"></p>

                            <div class="border-l-2 pl-3.5 transition-colors duration-300" :style="`border-color: ${current.accent}`">
                                <div class="flex items-center justify-between gap-2 font-bold text-slate-900">
                                    <span x-text="current.expTitle"></span>
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-500" x-text="current.expPeriod"></span>
                                </div>
                                <div class="mt-0.5 text-[10.5px] font-bold transition-colors duration-300" :style="`color: ${current.accent}`" x-text="current.expCompany"></div>
                                <ul class="mt-2 list-disc space-y-1 pl-4 text-slate-600">
                                    <template x-for="(b, bi) in current.bullets" :key="bi">
                                        <li x-text="b"></li>
                                    </template>
                                </ul>
                            </div>

                            <div class="flex flex-wrap gap-1.5 pt-1">
                                <template x-for="(sk, si) in current.skills" :key="si">
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-700" x-text="sk"></span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Floating AI / PDF Badge --}}
                <div class="float-slow-delayed absolute -bottom-8 -right-5 z-20 flex items-center gap-2 rounded-2xl bg-slate-900/95 px-4 py-2.5 text-white shadow-2xl ring-1 ring-white/20 backdrop-blur-md">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-500/25 text-indigo-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                    </span>
                    <div>
                        <div class="text-[11px] font-extrabold leading-tight">Asisten AI Siap Pakai</div>
                        <div class="text-[10px] text-slate-300">Cerita singkat → CV rapi A4</div>
                    </div>
                </div>
            </div>

            {{-- Bottom Copy & Benefits --}}
            <div class="mt-14 text-center">
                <h2 class="text-xl font-extrabold tracking-tight text-white">
                    Semua versi CV tersimpan rapi di satu tempat.
                </h2>
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2.5 text-xs font-semibold text-slate-200">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3.5 py-1.5 ring-1 ring-white/10">
                        <span class="text-emerald-400">✓</span> Simpan banyak CV
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3.5 py-1.5 ring-1 ring-white/10">
                        <span class="text-emerald-400">✓</span> Unduh PDF gratis
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3.5 py-1.5 ring-1 ring-white/10">
                        <span class="text-emerald-400">✓</span> Link CV online
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
