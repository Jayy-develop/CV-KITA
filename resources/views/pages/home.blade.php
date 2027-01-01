@extends('layouts.app')

@section('title', 'CV Kita — Buat CV Online Gratis, Rapi & ATS Friendly (Manual & AI)')
@section('meta_description', 'Buat CV online gratis di CV Kita dalam 5 menit. Pilih template CV ATS-friendly & modern, susun CV otomatis pakai AI dari cerita singkat, lalu unduh PDF ukuran A4 tanpa watermark.')
@section('meta_keywords', 'buat cv online gratis, bikin cv gratis pdf, template cv ats friendly indonesia, buat cv pakai ai, cv maker gratis tanpa watermark, contoh cv fresh graduate, cv lamaran kerja')

@push('schema')
@php
    $siteUrl = rtrim((string) config('app.url', 'https://cvkita.biz.id'), '/');
    $homeSchemas = [
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'CV Kita',
            'alternateName' => 'CV Kita Indonesia',
            'url' => $siteUrl.'/',
            'inLanguage' => 'id-ID',
            'description' => 'Pembuat CV online gratis di Indonesia dengan template ATS-friendly, modern minimalis, asisten AI otomatis, dan ekspor PDF A4 tanpa watermark.',
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'CV Kita',
            'url' => $siteUrl.'/',
            'logo' => $siteUrl.'/images/logo-cv-kita.svg',
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => 'CV Kita — Pembuat CV Online Gratis & AI',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'inLanguage' => 'id-ID',
            'url' => $siteUrl.'/',
            'image' => $siteUrl.'/images/og-cv-kita.png',
            'description' => 'Aplikasi web gratis untuk membuat CV lamaran kerja rapi ukuran A4 secara manual maupun otomatis menggunakan AI, lengkap dengan unduhan PDF tanpa watermark.',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'IDR',
            ],
            'featureList' => [
                'Buat CV otomatis pakai AI dari cerita singkat',
                'Template CV ATS-Friendly, Modern Minimalis, dan Elegan 2 Kolom',
                'Unduh PDF ukuran A4 gratis tanpa watermark',
                'Skor kelengkapan CV real-time',
                'Bagikan tautan CV online ke HRD atau LinkedIn',
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            'name' => 'Cara Membuat CV Online Gratis di CV Kita',
            'description' => 'Langkah mudah membuat CV lamaran kerja rapi ukuran A4 dalam 5 menit secara gratis.',
            'totalTime' => 'PT5M',
            'step' => [
                [
                    '@type' => 'HowToStep',
                    'position' => 1,
                    'name' => 'Pilih Template atau Mulai dengan AI',
                    'text' => 'Pilih contoh CV siap edit, pilih gaya template favorit, atau ceritakan singkat profilmu ke Asisten AI CV Kita.',
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 2,
                    'name' => 'Isi dan Rapikan Data Diri',
                    'text' => 'Lengkapi data diri, ringkasan profil, pengalaman kerja atau magang, pendidikan, dan keahlian sambil melihat hasil langsung di kertas A4.',
                ],
                [
                    '@type' => 'HowToStep',
                    'position' => 3,
                    'name' => 'Unduh PDF A4 atau Bagikan Tautan',
                    'text' => 'Unduh file PDF ukuran A4 yang tajam tanpa watermark atau aktifkan tautan CV online untuk dikirim ke HRD.',
                ],
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Apakah CV Kita benar-benar gratis?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Ya, gratis! Kamu bisa membuat CV, mengganti template dan warna, memakai asisten AI, sampai mengunduh file PDF ukuran A4 tanpa watermark.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Bagaimana cara membuat CV otomatis pakai AI di CV Kita?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Buka halaman Buat pakai AI, tuliskan 2–3 kalimat santai mengenai pendidikan, pengalaman kerja atau magang, dan keahlianmu, lalu klik Susun CV Otomatis. AI langsung merapikannya jadi CV siap edit dan unduh PDF.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Apakah harus daftar akun dulu sebelum mencoba?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Tidak harus. Kamu bisa langsung klik Buat CV Gratis Sekarang dan mulai mengetik. Jika ingin menyimpan banyak versi CV agar tidak hilang, kamu bisa daftar akun gratis kapan saja.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Apakah CV Kita aman untuk melamar ke BUMN, bank, dan perusahaan swasta?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Sangat aman. Format CV kami dibuat rapi mengikuti standar seleksi HRD (ATS-friendly) sehingga tulisan di dalam PDF mudah dibaca oleh rekruter maupun sistem seleksi otomatis.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Bisakah membuat CV dari HP?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Bisa. Tampilan editor otomatis menyesuaikan layar HP dengan tombol pindah cepat antara kolom isian dan tampilan kertas A4.',
                    ],
                ],
            ],
        ],
    ];
@endphp
@foreach ($homeSchemas as $schemaItem)
<script type="application/ld+json">{!! json_encode($schemaItem, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
@endpush

@section('content')
@php
    $presetsJson = [
        'freshgrad' => [
            'tag' => 'Baru Lulus',
            'name' => 'Bagas Mahendra',
            'role' => 'Lulusan Manajemen Bisnis · Universitas Gadjah Mada',
            'meta' => 'bagas@email.id · 0857-2233-4455 · Yogyakarta',
            'summary' => 'Lulusan Manajemen Bisnis (IPK 3.86) dengan pengalaman magang operasional & pemasaran. Terampil mengolah laporan penjualan, mengatur jadwal tim, dan melayani pelanggan.',
            'company' => 'PT Belanja Nusantara',
            'position' => 'Staf Magang Operasional & Pemasaran',
            'period' => 'Jul – Des 2025',
            'bullets' => [
                'Merapikan laporan stok & penjualan harian yang menghemat 8 jam kerja tiap minggu.',
                'Membantu tim promosi menyusun promo bulanan hingga penjualan naik 15%.',
            ],
            'skills' => ['Microsoft Excel', 'Microsoft Word', 'Presentasi', 'Komunikasi', 'Kerja Tim'],
            'score' => 94,
        ],
        'engineer' => [
            'tag' => 'Karyawan',
            'name' => 'Raka Pratama',
            'role' => 'Manajer Operasional & Pengembangan Bisnis',
            'meta' => 'raka@email.id · 0812-3456-7890 · Jakarta Selatan',
            'summary' => 'Profesional berpengalaman 6+ tahun memimpin tim operasional, melayani mitra perusahaan, dan meningkatkan efisiensi kerja harian hingga 40% lebih cepat.',
            'company' => 'PT Nusantara Niaga Mandiri',
            'position' => 'Manajer Operasional',
            'period' => '2023 – Sekarang',
            'bullets' => [
                'Mengelola layanan untuk 450+ mitra aktif setiap bulan dengan kepuasan 98%.',
                'Memimpin tim beranggotakan 8 orang dan menyusun laporan kinerja bulanan.',
            ],
            'skills' => ['Manajemen Tim', 'Laporan Keuangan', 'Microsoft Excel', 'Negosiasi', 'Pelayanan Klien'],
            'score' => 97,
        ],
        'designer' => [
            'tag' => 'Kreatif',
            'name' => 'Nadia Larasati',
            'role' => 'Desainer Grafis & Konten Media Sosial',
            'meta' => 'nadia@email.id · 0813-9988-7766 · Bandung',
            'summary' => 'Desainer kreatif berpengalaman 5+ tahun membuat materi promosi, poster, katalog produk, serta konten media sosial yang menarik dan mudah diingat.',
            'company' => 'Ruang Karya Kreatif',
            'position' => 'Desainer Grafis Senior',
            'period' => '2023 – Sekarang',
            'bullets' => [
                'Merancang materi promosi kampanye produk yang menaikkan interaksi audiens 34%.',
                'Menyusun panduan warna & tampilan merek agar semua konten tampil seragam.',
            ],
            'skills' => ['Canva', 'Adobe Photoshop', 'Desain Poster', 'Konten Sosial Media', 'Fotografi'],
            'score' => 95,
        ],
    ];
@endphp

{{-- ================= 1. LUMINOUS AIRY HERO + LIVE PLAYGROUND ================= --}}
<section class="hero-aura relative overflow-hidden border-b border-slate-200/70 pt-12 pb-20 sm:pt-16 sm:pb-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <div class="inline-flex items-center gap-2 rounded-full border border-blue-200/80 bg-white/90 px-4 py-1.5 text-xs font-bold text-blue-700 shadow-xs backdrop-blur-xs">
                <span class="flex h-2 w-2 rounded-full bg-emerald-500"></span>
                Gratis · Tanpa Watermark · Langsung Jadi PDF A4
            </div>

            <h1 class="mt-6 text-4xl font-extrabold leading-[1.08] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                Buat CV rapi yang bikin HRD <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">langsung tertarik.</span>
            </h1>

            <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                Ramah untuk lulusan baru, pelajar, hingga karyawan berpengalaman. Tinggal ketik data diri, pilih warna favorit, lalu unduh PDF tajam dalam 5 menit.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
                <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-4 text-sm font-bold text-white shadow-xl shadow-blue-600/25 transition hover:-translate-y-0.5 hover:shadow-2xl hover:shadow-blue-600/30">
                    Buat CV Gratis Sekarang
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('ai.builder') }}" class="inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-white px-7 py-4 text-sm font-bold text-indigo-700 shadow-xs transition hover:-translate-y-0.5 hover:border-indigo-300 hover:bg-indigo-50/70">
                    <svg class="h-4 w-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                    Buat CV pakai AI
                </a>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs font-semibold text-slate-500">
                <span class="inline-flex items-center gap-1.5"><span class="text-emerald-500">✓</span> Langsung coba tanpa daftar</span>
                <span class="inline-flex items-center gap-1.5"><span class="text-emerald-500">✓</span> Nyaman di laptop & HP</span>
                <span class="inline-flex items-center gap-1.5"><span class="text-emerald-500">✓</span> Standar BUMN, bank & swasta</span>
            </div>
        </div>

        {{-- Interactive Friendly Live Playground --}}
        <div
            x-data="{
                presets: @js($presetsJson),
                persona: 'freshgrad',
                tpl: 'ats-classic',
                accent: '#2563EB',
                customName: '',
                swatches: ['#0F172A', '#2563EB', '#059669', '#7C3AED', '#D97706'],
                get active() { return this.presets[this.persona]; },
                get displayName() { return this.customName.trim() || this.active.name; }
            }"
            class="mt-14"
        >
            <div class="grid overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-[0_24px_70px_-15px_rgba(15,23,42,0.12)] lg:grid-cols-12">
                {{-- Left Friendly Controls --}}
                <div class="flex flex-col justify-between border-b border-slate-100 bg-white p-6 lg:col-span-3 lg:border-b-0 lg:border-r">
                    <div class="space-y-5">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-slate-500">Coba Ketik Namamu</label>
                            <input type="text" x-model="customName" placeholder="Tulis namamu di sini..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-semibold text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                        </div>

                        <div>
                            <div class="mb-2 text-xs font-bold text-slate-500">Contoh Profil</div>
                            <div class="space-y-1.5">
                                @foreach (['freshgrad' => 'Baru Lulus / Mahasiswa', 'engineer' => 'Karyawan / Profesional', 'designer' => 'Kreatif / Desain'] as $pKey => $pLabel)
                                    <button type="button" @click="persona = '{{ $pKey }}'"
                                        :class="persona === '{{ $pKey }}' ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25' : 'bg-slate-100/80 text-slate-700 hover:bg-slate-200/70'"
                                        class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-xs font-bold transition">
                                        <span>{{ $pLabel }}</span>
                                        <span x-show="persona === '{{ $pKey }}'" class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 text-xs font-bold text-slate-500">Gaya Template</div>
                            <div class="grid gap-1.5">
                                @foreach (['ats-classic' => 'Klasik Rapi (Standar HRD)', 'modern-minimal' => 'Modern Minimalis', 'two-column' => 'Elegan 2 Kolom'] as $tKey => $tLabel)
                                    <button type="button" @click="tpl = '{{ $tKey }}'"
                                        :class="tpl === '{{ $tKey }}' ? 'border-blue-500 bg-blue-50/80 text-blue-700' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'"
                                        class="rounded-xl border px-3.5 py-2 text-left text-xs font-bold transition">
                                        {{ $tLabel }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 text-xs font-bold text-slate-500">Warna Aksen</div>
                            <div class="flex items-center gap-2.5">
                                <template x-for="hex in swatches" :key="hex">
                                    <button type="button" @click="accent = hex"
                                        :style="`background-color: ${hex}`"
                                        :class="accent === hex ? 'ring-2 ring-offset-2 ring-blue-600 scale-110' : 'opacity-80 hover:opacity-100'"
                                        class="h-7 w-7 rounded-full transition"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Center Soft Velvety Paper Preview --}}
                <div class="soft-stage-bg flex flex-col justify-center p-6 sm:p-8 lg:col-span-6">
                    <div class="mx-auto w-full max-w-[490px] overflow-hidden rounded-xl bg-white shadow-[0_20px_50px_-15px_rgba(15,23,42,0.18)] ring-1 ring-slate-900/5 transition-all">
                        {{-- Klasik Rapi --}}
                        <div x-show="tpl === 'ats-classic'" class="p-6 text-[10.5px] leading-relaxed">
                            <div class="border-b-2 pb-3" :style="`border-color: ${accent}`">
                                <div class="text-lg font-extrabold tracking-tight" :style="`color: ${accent}`" x-text="displayName"></div>
                                <div class="text-xs font-semibold text-slate-600" x-text="active.role"></div>
                                <div class="mt-1 text-[9.5px] text-slate-400" x-text="active.meta"></div>
                            </div>
                            <div class="mt-3.5 space-y-3">
                                <p class="text-slate-600" x-text="active.summary"></p>
                                <div>
                                    <div class="border-b border-slate-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-wider" :style="`color: ${accent}`">Pengalaman</div>
                                    <div class="mt-1.5 flex justify-between font-bold text-slate-900">
                                        <span x-text="active.position + ' · ' + active.company"></span>
                                        <span class="font-normal text-slate-400" x-text="active.period"></span>
                                    </div>
                                    <ul class="mt-1 list-disc space-y-0.5 pl-4 text-slate-600">
                                        <template x-for="(b, i) in active.bullets" :key="i"><li x-text="b"></li></template>
                                    </ul>
                                </div>
                                <div class="border-t border-slate-100 pt-2 text-slate-700" x-text="active.skills.join(' · ')"></div>
                            </div>
                        </div>

                        {{-- Modern Minimalis --}}
                        <div x-show="tpl === 'modern-minimal'" x-cloak class="text-[10.5px] leading-relaxed">
                            <div class="h-2 w-full" :style="`background-color: ${accent}`"></div>
                            <div class="p-6">
                                <div class="flex items-start justify-between border-b border-slate-100 pb-3">
                                    <div>
                                        <div class="text-lg font-extrabold text-slate-900" x-text="displayName"></div>
                                        <div class="text-xs font-bold" :style="`color: ${accent}`" x-text="active.role"></div>
                                    </div>
                                    <div class="max-w-[140px] text-right text-[8.5px] text-slate-400" x-text="active.meta"></div>
                                </div>
                                <div class="mt-3.5 space-y-3">
                                    <p class="text-slate-600" x-text="active.summary"></p>
                                    <div class="border-l-2 border-slate-200 pl-3">
                                        <div class="flex justify-between font-bold text-slate-900">
                                            <span x-text="active.position"></span>
                                            <span class="text-[9px] font-normal text-slate-400" x-text="active.period"></span>
                                        </div>
                                        <div class="text-[9.5px] font-semibold" :style="`color: ${accent}`" x-text="active.company"></div>
                                        <ul class="mt-1 list-disc space-y-0.5 pl-4 text-slate-600">
                                            <template x-for="(b, i) in active.bullets" :key="i"><li x-text="b"></li></template>
                                        </ul>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        <template x-for="(sk, i) in active.skills" :key="i">
                                            <span class="rounded-lg bg-slate-100 px-2 py-0.5 text-[9.5px] font-semibold text-slate-700" x-text="sk"></span>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Elegan 2 Kolom --}}
                        <div x-show="tpl === 'two-column'" x-cloak class="grid min-h-[300px] grid-cols-12 text-[10px] leading-relaxed">
                            <div class="col-span-4 p-4 text-white" :style="`background-color: ${accent}`">
                                <div class="text-sm font-extrabold leading-tight" x-text="displayName"></div>
                                <div class="mt-0.5 text-[9.5px] text-white/80" x-text="active.role"></div>
                                <div class="mt-3 border-t border-white/20 pt-2 text-[8.5px] text-white/85 break-words" x-text="active.meta"></div>
                                <div class="mt-3 flex flex-wrap gap-1">
                                    <template x-for="(sk, i) in active.skills" :key="i">
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]" x-text="sk"></span>
                                    </template>
                                </div>
                            </div>
                            <div class="col-span-8 p-5 space-y-3">
                                <p class="text-slate-600" x-text="active.summary"></p>
                                <div>
                                    <div class="border-b-2 pb-0.5 text-[9.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                    <div class="mt-1 font-bold text-slate-900" x-text="active.position"></div>
                                    <div class="text-[9.5px] font-semibold" :style="`color: ${accent}`" x-text="active.company + ' · ' + active.period"></div>
                                    <ul class="mt-1 list-disc space-y-0.5 pl-4 text-slate-600">
                                        <template x-for="(b, i) in active.bullets" :key="i"><li x-text="b"></li></template>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Friendly Score & Launch Card --}}
                <div class="flex flex-col justify-between border-t border-slate-100 bg-slate-50/70 p-6 lg:col-span-3 lg:border-l lg:border-t-0">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-500">Kesiapan CV</span>
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Siap Kirim</span>
                        </div>

                        {{-- Circular SVG Score Ring --}}
                        <div class="my-5 flex items-center gap-4">
                            <div class="relative flex h-20 w-20 shrink-0 items-center justify-center">
                                <svg class="h-20 w-20 -rotate-90" viewBox="0 0 80 80">
                                    <circle cx="40" cy="40" r="33" stroke="#E2E8F0" stroke-width="7" fill="none"/>
                                    <circle cx="40" cy="40" r="33" stroke="#10B981" stroke-width="7" stroke-linecap="round" fill="none"
                                        stroke-dasharray="207.3"
                                        :stroke-dashoffset="207.3 - (207.3 * active.score / 100)"
                                        class="transition-all duration-500"/>
                                </svg>
                                <span class="absolute text-xl font-extrabold text-slate-900" x-text="active.score"></span>
                            </div>
                            <div>
                                <div class="text-sm font-extrabold text-slate-900">Sangat Baik</div>
                                <div class="mt-0.5 text-xs text-slate-500">Format rapi & mudah dibaca HRD</div>
                            </div>
                        </div>

                        <ul class="space-y-2.5 border-t border-slate-200/70 pt-4 text-xs font-medium text-slate-600">
                            <li class="flex items-center gap-2"><span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700">✓</span> Kertas rapi ukuran A4</li>
                            <li class="flex items-center gap-2"><span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700">✓</span> Teks PDF tajam & jernih</li>
                            <li class="flex items-center gap-2"><span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700">✓</span> Gratis tanpa watermark</li>
                            <li class="flex items-center gap-2"><span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700">✓</span> Tersimpan otomatis</li>
                        </ul>
                    </div>

                    <div class="mt-6 space-y-2.5 border-t border-slate-200/70 pt-5">
                        <a :href="`{{ route('resumes.quick-start') }}?template=${tpl}&color=${encodeURIComponent(accent)}&preset=${persona}`"
                           class="flex w-full items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3 text-xs font-bold text-white shadow-md shadow-blue-600/20 transition hover:shadow-lg">
                            Edit Contoh Ini →
                        </a>
                        <a href="{{ route('public.resume.pdf', 'raka-pratama') }}"
                           class="flex w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                            Lihat Contoh PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2. RAMAH UNTUK SEMUA KALANGAN (CRISP SVG ICONS) ================= --}}
<section class="bg-[#F8FAFC] py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-block rounded-full bg-blue-50 px-3.5 py-1 text-xs font-bold text-blue-700">Untuk Semua Kalangan</span>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Siapa saja bisa bikin CV rapi dengan mudah
            </h2>
            <p class="mt-2.5 text-sm text-slate-500 sm:text-base">
                Pilih kategori yang paling pas denganmu untuk langsung mulai dengan contoh siap edit.
            </p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Card 1 --}}
            <a href="{{ route('resumes.quick-start', ['preset' => 'freshgrad']) }}" class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-900/5">
                <div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    </div>
                    <h3 class="mt-5 text-base font-extrabold text-slate-900 group-hover:text-blue-600">Lulusan Baru & Mahasiswa</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-500">Sudah ada contoh CV magang, beasiswa, dan kerja pertama yang tinggal diganti isinya.</p>
                </div>
                <span class="mt-5 inline-flex items-center gap-1 text-xs font-bold text-blue-600">Mulai sekarang →</span>
            </a>

            {{-- Card 2 --}}
            <a href="{{ route('resumes.quick-start', ['preset' => 'engineer']) }}" class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-900/5">
                <div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="mt-5 text-base font-extrabold text-slate-900 group-hover:text-emerald-600">Karyawan & Profesional</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-500">Susun riwayat kerja, tanggung jawab, dan pencapaian dengan tampilan rapi & meyakinkan.</p>
                </div>
                <span class="mt-5 inline-flex items-center gap-1 text-xs font-bold text-emerald-600">Mulai sekarang →</span>
            </a>

            {{-- Card 3 --}}
            <a href="{{ route('resumes.quick-start', ['preset' => 'designer']) }}" class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-violet-200 hover:shadow-xl hover:shadow-violet-900/5">
                <div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-50 text-violet-600 transition group-hover:bg-violet-600 group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                    </div>
                    <h3 class="mt-5 text-base font-extrabold text-slate-900 group-hover:text-violet-600">Kreatif & Freelancer</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-500">Pilih warna aksen favorit, pasang foto profil, dan tambahkan tautan hasil karyamu.</p>
                </div>
                <span class="mt-5 inline-flex items-center gap-1 text-xs font-bold text-violet-600">Mulai sekarang →</span>
            </a>

            {{-- Card 4 --}}
            <a href="{{ route('resumes.quick-start', ['preset' => 'freshgrad']) }}" class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs transition duration-200 hover:-translate-y-1 hover:border-amber-200 hover:shadow-xl hover:shadow-amber-900/5">
                <div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 transition group-hover:bg-amber-500 group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="mt-5 text-base font-extrabold text-slate-900 group-hover:text-amber-600">Pemula & Bantu Keluarga</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-500">Tanpa perlu jago Word atau desain — cukup ketik di kolom sederhana, hasil langsung rapi.</p>
                </div>
                <span class="mt-5 inline-flex items-center gap-1 text-xs font-bold text-amber-600">Mulai sekarang →</span>
            </a>
        </div>
    </div>
</section>

{{-- ================= 3. 3 LANGKAH SUPER MUDAH ================= --}}
<section id="cara-pakai" class="border-y border-slate-200/70 bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-block rounded-full bg-slate-100 px-3.5 py-1 text-xs font-bold text-slate-600">Cara Pakai</span>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Cuma 3 langkah, langsung siap melamar
            </h2>
        </div>

        <div class="relative mt-14 grid gap-8 md:grid-cols-3">
            <div class="relative rounded-3xl border border-slate-200/80 bg-[#F8FAFC] p-7">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 text-base font-extrabold text-white shadow-md shadow-blue-600/20">1</span>
                <h3 class="mt-5 text-lg font-extrabold text-slate-900">Pilih Template Favorit</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Pilih desain yang sesuai dengan gaya kamu. Kapan pun ingin ganti desain, tinggal klik tanpa ketik ulang.
                </p>
            </div>

            <div class="relative rounded-3xl border border-slate-200/80 bg-[#F8FAFC] p-7">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 text-base font-extrabold text-white shadow-md shadow-blue-600/20">2</span>
                <h3 class="mt-5 text-lg font-extrabold text-slate-900">Isi Data Diri & Pengalaman</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Ketik nama, pendidikan, dan pengalaman di sisi kiri. Perubahan langsung terlihat rapi di kertas A4 sebelah kanan.
                </p>
            </div>

            <div class="relative rounded-3xl border border-slate-200/80 bg-[#F8FAFC] p-7">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-base font-extrabold text-white shadow-md shadow-emerald-600/20">3</span>
                <h3 class="mt-5 text-lg font-extrabold text-slate-900">Unduh PDF atau Bagikan Link</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Unduh file PDF ukuran A4 yang jernih tanpa watermark, atau aktifkan link CV online untuk dibagikan langsung.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ================= 4. MIDNIGHT INDIGO TEMPLATE SHOWCASE ================= --}}
<section class="midnight-stage py-20 text-white sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3.5 py-1 text-xs font-bold text-sky-300 ring-1 ring-white/15">
                    Pilihan Desain A4
                </span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Template modern yang disukai HRD
                </h2>
                <p class="mt-2 text-sm text-slate-300">Klik warna di bawah kartu untuk melihat tampilannya sebelum kamu mulai.</p>
            </div>
            <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-5 py-2.5 text-xs font-bold text-white ring-1 ring-white/15 transition hover:bg-white/20">
                Lihat semua template →
            </a>
        </div>

        <div class="mt-12 grid gap-7 md:grid-cols-3">
            @foreach ($templates as $tpl)
                <div
                    x-data="{ accent: '{{ $tpl->default_accent }}', swatches: ['#0F172A', '#2563EB', '#059669', '#7C3AED', '#D97706'] }"
                    class="group flex flex-col justify-between rounded-3xl border border-white/10 bg-white/[0.06] p-5 backdrop-blur-md transition duration-200 hover:-translate-y-1 hover:border-white/25 hover:bg-white/[0.09]"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-extrabold text-white">{{ $tpl->name }}</h3>
                            <p class="text-xs text-slate-400">{{ $tpl->category }}</p>
                        </div>
                        @if ($tpl->badge)
                            <span class="rounded-full bg-emerald-400/20 px-3 py-0.5 text-[11px] font-bold text-emerald-300 ring-1 ring-emerald-400/30">{{ $tpl->badge }}</span>
                        @endif
                    </div>

                    <div class="flex aspect-[1/1.25] w-full overflow-hidden rounded-xl bg-white text-slate-900 shadow-2xl shadow-black/40">
                        @if ($tpl->slug === 'ats-classic')
                            <div class="w-full p-5 text-[9.5px] leading-relaxed">
                                <div class="border-b-2 pb-2" :style="`border-color: ${accent}`">
                                    <div class="text-sm font-extrabold" :style="`color: ${accent}`">Raka Pratama</div>
                                    <div class="text-[10px] font-semibold text-slate-500">Manajer Operasional</div>
                                </div>
                                <div class="mt-3 space-y-2.5">
                                    <div>
                                        <div class="border-b border-slate-200 pb-0.5 text-[8.5px] font-bold uppercase" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                        <div class="mt-1 font-bold">Manajer Operasional</div>
                                        <ul class="mt-1 list-disc space-y-0.5 pl-3.5 text-slate-600">
                                            <li>Mengelola 450+ mitra aktif setiap bulan.</li>
                                            <li>Memimpin tim beranggotakan 8 orang.</li>
                                        </ul>
                                    </div>
                                    <div>
                                        <div class="border-b border-slate-200 pb-0.5 text-[8.5px] font-bold uppercase" :style="`color: ${accent}`">Keahlian</div>
                                        <div class="mt-1 text-slate-600">Manajemen Tim · Microsoft Excel · Negosiasi</div>
                                    </div>
                                </div>
                            </div>
                        @elseif ($tpl->slug === 'modern-minimal')
                            <div class="w-full text-[9.5px] leading-relaxed">
                                <div class="h-2 w-full" :style="`background-color: ${accent}`"></div>
                                <div class="p-5 space-y-3">
                                    <div class="border-b border-slate-100 pb-2">
                                        <div class="text-sm font-extrabold">Nadia Larasati</div>
                                        <div class="text-[10px] font-bold" :style="`color: ${accent}`">Desainer Grafis & Konten</div>
                                    </div>
                                    <div class="border-l-2 border-slate-200 pl-2.5">
                                        <div class="font-bold">Desainer Grafis Senior</div>
                                        <div class="text-[8.5px] font-semibold" :style="`color: ${accent}`">Ruang Karya Kreatif</div>
                                        <p class="mt-0.5 text-slate-600">Materi promosi produk menaikkan interaksi 34%.</p>
                                    </div>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[8px] font-semibold">Canva</span>
                                        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[8px] font-semibold">Photoshop</span>
                                        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[8px] font-semibold">Konten</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="grid w-full grid-cols-12 text-[9px] leading-relaxed">
                                <div class="col-span-4 p-3.5 text-white" :style="`background-color: ${accent}`">
                                    <div class="mb-2 h-9 w-9 rounded-full bg-white/25"></div>
                                    <div class="text-xs font-extrabold leading-tight">Bagas Mahendra</div>
                                    <div class="mt-0.5 text-[8px] text-white/80">Lulusan Baru</div>
                                    <div class="mt-3 flex flex-wrap gap-1">
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7.5px]">Excel</span>
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7.5px]">Presentasi</span>
                                    </div>
                                </div>
                                <div class="col-span-8 p-4 space-y-2.5">
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                        <div class="mt-1 font-bold">Staf Magang Operasional</div>
                                        <p class="mt-0.5 text-slate-600">Laporan stok harian hemat 8 jam/minggu.</p>
                                    </div>
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pendidikan</div>
                                        <div class="mt-1 font-bold">UGM — Manajemen (3.86)</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-white scale-110' : 'opacity-70 hover:opacity-100'"
                                    class="h-5 w-5 rounded-full border border-white/30 transition"></button>
                            </template>
                        </div>
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}`"
                           class="rounded-full bg-white px-4 py-2 text-xs font-bold text-slate-900 shadow-sm transition hover:bg-blue-500 hover:text-white">
                            Pakai Template
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 5. PERBANDINGAN SEDERHANA ================= --}}
<section class="border-b border-slate-200/70 bg-white py-20">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Lebih praktis dari bikin manual di Word
            </h2>
            <p class="mt-2.5 text-sm text-slate-500 sm:text-base">Fokus saja ke isi pengalamanmu, urusan kerapian biar CV Kita yang atur.</p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl border border-slate-200 bg-[#F8FAFC] p-7">
                <div class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-3.5 py-1 text-xs font-bold text-rose-600 ring-1 ring-rose-200/70">
                    ✕ Cara Lama (Manual)
                </div>
                <ul class="mt-5 space-y-3.5 text-sm text-slate-600">
                    <li class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-100 text-[10px] font-bold text-rose-600">✕</span> Tambah 1 baris, letak teks & garis langsung berantakan</li>
                    <li class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-100 text-[10px] font-bold text-rose-600">✕</span> Desain terlalu ramai kadang susah dibaca sistem HRD</li>
                    <li class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-100 text-[10px] font-bold text-rose-600">✕</span> Harus bikin ulang dari nol kalau mau ganti tampilan</li>
                    <li class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-100 text-[10px] font-bold text-rose-600">✕</span> File sering hilang atau lupa mana versi terbaru</li>
                </ul>
            </div>

            <div class="rounded-3xl border-2 border-blue-500/80 bg-white p-7 shadow-xl shadow-blue-600/10">
                <div class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-3.5 py-1 text-xs font-bold text-white">
                    ✓ Pakai CV Kita
                </div>
                <ul class="mt-5 space-y-3.5 text-sm font-medium text-slate-800">
                    <li class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700">✓</span> Otomatis rapi ukuran kertas A4 setiap kali mengetik</li>
                    <li class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700">✓</span> Tulisan di PDF tajam & mudah dibaca oleh HRD</li>
                    <li class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700">✓</span> Ganti desain, warna, atau bahasa Indonesia/Inggris 1 klik</li>
                    <li class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700">✓</span> Semua versi CV tersimpan rapi di 1 akun + link online</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ================= 6. CERITA PENGGUNA ================= --}}
<section class="border-b border-slate-200/70 bg-[#F8FAFC] py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="inline-block rounded-full bg-emerald-50 px-3.5 py-1 text-xs font-bold text-emerald-700">Ulasan Hangat</span>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Disukai pencari kerja & keluarga
            </h2>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @php
                $stories = [
                    ['quote' => 'Gampang banget dipakainya! Saya bantu adik saya yang baru lulus kuliah bikin CV pertamanya, 10 menit langsung jadi PDF rapi.', 'name' => 'Rina Wulandari', 'role' => 'Kakak & Staf HR · Bekasi', 'init' => 'RW', 'color' => 'bg-blue-100 text-blue-700'],
                    ['quote' => 'Suka banget sama skor kelengkapan CV-nya. Jadi tahu bagian mana yang masih kurang sebelum kirim lamaran ke BUMN.', 'name' => 'Bagas Mahendra', 'role' => 'Lulusan Baru · Yogyakarta', 'init' => 'BM', 'color' => 'bg-emerald-100 text-emerald-700'],
                    ['quote' => 'Bisa simpan 2 versi CV sekaligus (Bahasa Indonesia & Inggris) dan link CV-nya tinggal ditaruh di profil LinkedIn. Gratis pula!', 'name' => 'Dimas Nugroho', 'role' => 'Karyawan Swasta · Jakarta', 'init' => 'DN', 'color' => 'bg-amber-100 text-amber-800'],
                ];
            @endphp
            @foreach ($stories as $st)
                <div class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <div>
                        <div class="flex gap-0.5 text-sm text-amber-400">★★★★★</div>
                        <p class="mt-3.5 text-sm leading-relaxed text-slate-600">“{{ $st['quote'] }}”</p>
                    </div>
                    <div class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full text-xs font-extrabold {{ $st['color'] }}">{{ $st['init'] }}</span>
                        <div>
                            <div class="text-sm font-bold text-slate-900">{{ $st['name'] }}</div>
                            <div class="text-xs text-slate-500">{{ $st['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 7. FAQ RAMAH PEMULA ================= --}}
<section id="faq" class="bg-white py-20">
    <div x-data="{ openFaq: 0 }" class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">Pertanyaan Umum</h2>
            <p class="mt-2 text-sm text-slate-500">Jawaban cepat buat kamu yang baru pertama kali mencoba CV Kita.</p>
        </div>

        @php
            $faqs = [
                ['q' => 'Apakah CV Kita benar-benar gratis?', 'a' => 'Ya, gratis! Kamu bisa membuat CV, mengganti template & warna, memakai asisten AI, sampai mengunduh file PDF ukuran A4 tanpa watermark.'],
                ['q' => 'Bagaimana cara membuat CV otomatis pakai AI di CV Kita?', 'a' => 'Buka halaman Buat pakai AI, tuliskan 2–3 kalimat santai mengenai pendidikan, pengalaman kerja atau magang, dan keahlianmu, lalu klik Susun CV Otomatis. AI langsung merapikannya jadi CV siap edit dan unduh PDF.'],
                ['q' => 'Apakah harus daftar akun dulu sebelum mencoba?', 'a' => 'Tidak harus. Kamu bisa langsung klik "Buat CV Gratis Sekarang" dan mulai mengetik. Kalau nanti ingin menyimpan banyak CV agar tidak hilang, baru daftar akun secara gratis.'],
                ['q' => 'Apakah aman digunakan untuk melamar ke BUMN, bank, dan perusahaan swasta?', 'a' => 'Sangat aman. Format CV kami dibuat rapi mengikuti standar seleksi HRD sehingga tulisan di dalam PDF mudah dibaca oleh rekruter maupun sistem seleksi otomatis.'],
                ['q' => 'Bisakah dipakai dari HP?', 'a' => 'Bisa. Tampilan editor otomatis menyesuaikan layar HP dengan tombol pindah cepat antara kolom isian dan tampilan kertas A4.'],
            ];
        @endphp

        <div class="mt-8 space-y-3">
            @foreach ($faqs as $idx => $faq)
                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-[#F8FAFC] transition" :class="openFaq === {{ $idx }} ? 'bg-white shadow-md shadow-slate-200/60 border-blue-200' : ''">
                    <button type="button" @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                        class="flex w-full items-center justify-between gap-4 px-6 py-4 text-left">
                        <span class="text-sm font-bold text-slate-900 sm:text-base">{{ $faq['q'] }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-base font-bold text-blue-600 shadow-xs ring-1 ring-slate-200"
                              x-text="openFaq === {{ $idx }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" x-cloak class="px-6 pb-5 pr-10 text-sm leading-relaxed text-slate-600">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 8. CTA PENUTUP MODERN ================= --}}
<section class="bg-white px-4 pb-20 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-600 via-indigo-600 to-blue-700 px-6 py-16 text-center text-white shadow-2xl shadow-blue-600/25 sm:px-12 sm:py-20">
        <h2 class="text-3xl font-extrabold tracking-tight sm:text-5xl">
            Yuk, buat CV pertamamu sekarang!
        </h2>
        <p class="mx-auto mt-3.5 max-w-xl text-sm text-blue-100 sm:text-base">
            Tidak perlu ribet atur kertas. Mulai dari contoh siap edit dan unduh PDF rapi dalam hitungan menit.
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
            <a href="{{ route('resumes.quick-start') }}" class="rounded-full bg-white px-8 py-4 text-sm font-extrabold text-blue-700 shadow-xl transition hover:-translate-y-0.5 hover:bg-blue-50">
                Buat CV Gratis Sekarang →
            </a>
            <a href="{{ route('login') }}" class="rounded-full border border-white/30 bg-white/10 px-7 py-4 text-sm font-bold text-white backdrop-blur-xs transition hover:bg-white/20">
                Masuk Akun
            </a>
        </div>
    </div>
</section>
@endsection
