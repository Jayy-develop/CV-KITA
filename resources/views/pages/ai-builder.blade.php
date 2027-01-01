@extends('layouts.app')

@section('title', 'Buat CV Pakai AI Gratis Online — Otomatis Jadi PDF A4 | CV Kita')
@section('meta_description', 'Cukup ceritakan pengalaman, pendidikan, dan keahlianmu dalam 2–3 kalimat santai. Asisten AI CV Kita langsung menyusun CV profesional Bahasa Indonesia atau Inggris siap edit & unduh PDF.')
@section('meta_keywords', 'buat cv pakai ai, bikin cv otomatis dengan ai, generator cv ai bahasa indonesia, buat cv ai gratis, bikin cv otomatis pdf')

@push('schema')
@php
    $siteUrl = rtrim((string) config('app.url', 'https://cvkita.biz.id'), '/');
    $aiBreadcrumb = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => $siteUrl.'/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Buat CV pakai AI', 'item' => $siteUrl.'/buat-dengan-ai'],
        ],
    ];
    $aiAppSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebApplication',
        'name' => 'Asisten AI Pembuat CV — CV Kita',
        'url' => $siteUrl.'/buat-dengan-ai',
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Web',
        'inLanguage' => 'id-ID',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'IDR'],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($aiBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($aiAppSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $exampleStories = [
        [
            'label' => 'Lulusan Baru Akuntansi',
            'full_name' => 'Siti Rahmawati',
            'target_role' => 'Staf Admin Keuangan',
            'story' => 'Saya Siti Rahmawati, lulusan S1 Akuntansi Universitas Brawijaya tahun 2025 dengan IPK 3.76, tinggal di Surabaya. Pernah magang 5 bulan sebagai staf pajak & pembukuan di CV Maju Bersama, tugasnya merekap faktur harian, membantu laporan kas bulanan, dan merapikan arsip. Bisa Microsoft Excel, Accurate, Word, dan teliti bekerja. Ingin melamar sebagai Staf Admin Keuangan.',
        ],
        [
            'label' => 'Konten & Media Sosial',
            'full_name' => 'Dimas Aditya',
            'target_role' => 'Admin Media Sosial & Konten',
            'story' => 'Nama saya Dimas Aditya, domisili Bandung. Sudah 2 tahun membantu mengelola Instagram dan TikTok untuk 3 toko fashion lokal, membuat jadwal konten, desain poster di Canva, edit video pendek di CapCut, dan membalas pesan pelanggan. Pernah menaikkan penonton akun klien sampai 3 kali lipat saat promo Lebaran. Lulusan D3 Ilmu Komunikasi 2023.',
        ],
        [
            'label' => 'Operasional & Gudang',
            'full_name' => 'Hendra Wijaya',
            'target_role' => 'Staf Operasional & Gudang',
            'story' => 'Saya Hendra Wijaya dari Bekasi, pengalaman kerja 3 tahun di PT Logistik Nusantara sebagai staf gudang dan pengiriman. Terbiasa cek stok masuk-keluar barang, buat surat jalan, koordinasi dengan kurir, dan memastikan pesanan terkirim tepat waktu tanpa salah kirim. Lulusan SMK Teknik Komputer Jaringan 2021, bisa Excel dasar dan siap kerja shift.',
        ],
    ];
@endphp

<section class="hero-aura min-h-[calc(100vh-8rem)] py-10 sm:py-14">
    <div
        x-data="{
            examples: @js($exampleStories),
            fullName: @js(old('full_name', '')),
            targetRole: @js(old('target_role', '')),
            story: @js(old('story', '')),
            templateSlug: @js(old('template_slug', 'ats-classic')),
            language: @js(old('language', 'id')),
            provider: @js(old('provider', 'auto')),
            apiKey: '',
            submitting: false,
            applyExample(ex) {
                this.fullName = ex.full_name;
                this.targetRole = ex.target_role;
                this.story = ex.story;
            }
        }"
        class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8"
    >
        {{-- Header --}}
        <div class="mx-auto max-w-2xl text-center">
            <div class="inline-flex items-center gap-2 rounded-full border border-indigo-200/80 bg-white/90 px-4 py-1.5 text-xs font-bold text-indigo-700 shadow-xs">
                <svg class="h-3.5 w-3.5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/>
                </svg>
                <span>Asisten AI CV Kita</span>
                @if ($aiConfigured && $providerLabel)
                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-extrabold text-emerald-700">Siap Pakai</span>
                @endif
            </div>

            <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                Ceritakan dirimu, biarkan AI <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">susunkan CV-nya.</span>
            </h1>

            <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                Bingung mulai nulis dari mana? Cukup ketik 2–3 kalimat santai soal pendidikan, pengalaman, atau keahlianmu. AI langsung merapikannya jadi CV A4 yang siap kamu edit dan unduh PDF.
            </p>
        </div>

        {{-- Main Card Grid --}}
        <div class="mt-10 grid gap-7 lg:grid-cols-12">
            {{-- Left Form --}}
            <div class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xl shadow-slate-200/50 sm:p-8 lg:col-span-8">
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-xs font-semibold text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Quick Example Chips --}}
                <div>
                    <div class="text-xs font-bold text-slate-500">Coba isi cepat pakai contoh cerita:</div>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        <template x-for="(ex, idx) in examples" :key="idx">
                            <button
                                type="button"
                                @click="applyExample(ex)"
                                class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700"
                            >
                                <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                <span x-text="ex.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <form method="POST" action="{{ route('ai.generate') }}" @submit="submitting = true" class="mt-6 space-y-5">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-700">Nama Lengkap <span class="font-normal text-slate-400">(opsional)</span></label>
                            <input
                                type="text"
                                name="full_name"
                                x-model="fullName"
                                placeholder="Contoh: Siti Rahmawati"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                            >
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-700">Posisi yang Dilamar <span class="font-normal text-slate-400">(opsional)</span></label>
                            <input
                                type="text"
                                name="target_role"
                                x-model="targetRole"
                                placeholder="Contoh: Admin Keuangan, Kasir, Desainer"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                            >
                        </div>
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-700">Ceritakan Singkat Tentang Dirimu <span class="text-rose-500">*</span></label>
                            <span class="text-[11px] font-semibold text-slate-400" x-text="story.length + ' karakter'"></span>
                        </div>
                        <textarea
                            name="story"
                            x-model="story"
                            rows="6"
                            required
                            minlength="20"
                            maxlength="2500"
                            placeholder="Contoh: Saya lulusan S1 Manajemen 2025 dari Surabaya, pernah magang 4 bulan di bagian administrasi, bisa Microsoft Excel dan Canva, ramah melayani pelanggan, mau melamar posisi Staf Admin..."
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm leading-relaxed text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                        ></textarea>
                        <p class="mt-1.5 text-[11px] text-slate-500">
                            Tulis pakai bahasa sehari-hari saja. Sebutkan lulusan/sekolah, pengalaman kerja atau magang (kalau ada), dan keahlian utama.
                        </p>
                    </div>

                    {{-- Template & Language --}}
                    <div class="grid gap-4 sm:grid-cols-12">
                        <div class="sm:col-span-8">
                            <label class="mb-2 block text-xs font-bold text-slate-700">Pilih Gaya CV</label>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach ($templates as $tpl)
                                    <label
                                        class="cursor-pointer rounded-2xl border p-3 text-center transition"
                                        :class="templateSlug === '{{ $tpl->slug }}' ? 'border-blue-600 bg-blue-50/80 ring-2 ring-blue-100' : 'border-slate-200 bg-white hover:border-slate-300'"
                                    >
                                        <input type="radio" name="template_slug" value="{{ $tpl->slug }}" x-model="templateSlug" class="sr-only">
                                        <div class="text-xs font-extrabold text-slate-900">{{ $tpl->name }}</div>
                                        <div class="mt-0.5 text-[10px] font-medium text-slate-500">
                                            {{ $tpl->slug === 'ats-classic' ? 'Formal & Rapi' : ($tpl->slug === 'modern-minimal' ? 'Bersih & Modern' : '2 Kolom Elegan') }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="sm:col-span-4">
                            <label class="mb-2 block text-xs font-bold text-slate-700">Bahasa CV</label>
                            <div class="grid grid-cols-2 gap-2">
                                <label
                                    class="cursor-pointer rounded-2xl border py-3 text-center text-xs font-bold transition"
                                    :class="language === 'id' ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'"
                                >
                                    <input type="radio" name="language" value="id" x-model="language" class="sr-only">
                                    Indonesia
                                </label>
                                <label
                                    class="cursor-pointer rounded-2xl border py-3 text-center text-xs font-bold transition"
                                    :class="language === 'en' ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'"
                                >
                                    <input type="radio" name="language" value="en" x-model="language" class="sr-only">
                                    English
                                </label>
                            </div>
                        </div>
                    </div>

                    @if (! $aiConfigured)
                        <div class="rounded-2xl border border-indigo-200/80 bg-indigo-50/70 p-4">
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                </div>
                                <div class="flex-1 space-y-2.5">
                                    <div>
                                        <div class="text-xs font-extrabold text-indigo-950">Masukkan Kunci AI (OpenAI / Groq / OpenRouter)</div>
                                        <p class="mt-0.5 text-[11px] leading-relaxed text-indigo-900/75">
                                            Kunci AI bawaan server belum terpasang. Kamu bisa tempel API key milikmu di sini untuk langsung mencoba (tidak disimpan ke database).
                                        </p>
                                    </div>
                                    <div class="grid gap-2 sm:grid-cols-12">
                                        <select name="provider" x-model="provider"
                                            class="rounded-xl border border-indigo-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 outline-none focus:border-indigo-500 sm:col-span-4">
                                            <option value="auto">Deteksi Otomatis</option>
                                            <option value="openai">OpenAI</option>
                                            <option value="groq">Groq</option>
                                            <option value="openrouter">OpenRouter</option>
                                        </select>
                                        <input
                                            type="password"
                                            name="api_key"
                                            x-model="apiKey"
                                            required
                                            placeholder="Tempel API key (sk-... / gsk_... / sk-or-...)"
                                            class="rounded-xl border border-indigo-200 bg-white px-3.5 py-2 text-xs text-slate-900 outline-none focus:border-indigo-500 sm:col-span-8"
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <a href="{{ route('resumes.quick-start') }}" class="text-xs font-bold text-slate-500 transition hover:text-slate-900">
                            Atau isi manual tanpa AI →
                        </a>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-7 py-3.5 text-sm font-bold text-white shadow-xl shadow-blue-600/25 transition hover:-translate-y-0.5 hover:shadow-2xl disabled:cursor-wait disabled:opacity-70"
                        >
                            <svg x-show="!submitting" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                            </svg>
                            <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span x-text="submitting ? 'AI sedang menyusun CV-mu...' : 'Susun CV Otomatis dengan AI'"></span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Right Friendly Guide Panel --}}
            <div class="space-y-5 lg:col-span-4">
                <div class="midnight-stage rounded-3xl p-6 text-white shadow-xl">
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold text-sky-300">
                        Hasil Otomatis Lengkap
                    </div>
                    <h2 class="mt-3.5 text-lg font-extrabold leading-snug">Apa saja yang langsung dibuatkan AI?</h2>
                    <ul class="mt-4 space-y-3 text-xs text-slate-200">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-[11px] font-bold text-emerald-300">✓</span>
                            <span><strong class="text-white">Ringkasan Diri Menarik</strong> — 2–3 kalimat profesional yang langsung pas dibaca HRD.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-[11px] font-bold text-emerald-300">✓</span>
                            <span><strong class="text-white">Poin Pengalaman Rapi</strong> — Cerita santaimu diubah jadi poin pencapaian yang jelas.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-[11px] font-bold text-emerald-300">✓</span>
                            <span><strong class="text-white">Pendidikan, Keahlian & Bahasa</strong> — Langsung dikelompokkan rapi di kertas A4.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-[11px] font-bold text-emerald-300">✓</span>
                            <span><strong class="text-white">Bebas Edit Setelah Jadi</strong> — Langsung masuk editor, tinggal cek, tambah foto, dan unduh PDF.</span>
                        </li>
                    </ul>
                </div>

                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <h3 class="text-sm font-extrabold text-slate-900">Tips biar hasil AI makin akurat</h3>
                    <ul class="mt-3 space-y-2.5 text-xs leading-relaxed text-slate-600">
                        <li>• Tulis nama jurusan, kampus/sekolah, dan tahun lulus.</li>
                        <li>• Sebutkan pekerjaan atau magang terakhir plus tugas utamamu.</li>
                        <li>• Cantumkan aplikasi atau keahlian yang kamu kuasai (misal: Excel, Canva, Kasir, Bahasa Inggris).</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
