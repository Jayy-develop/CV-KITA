@extends('layouts.app')

@section('title', 'CV KITA — Precision CV Workbench & ATS PDF Engine')

@section('content')
@php
    $presetsJson = [
        'engineer' => [
            'tag' => 'Software Engineer',
            'name' => 'Raka Pratama',
            'role' => 'Senior Full-Stack Laravel Engineer',
            'meta' => 'raka@email.id · +62 812-3456-7890 · Jakarta Selatan',
            'summary' => 'Full-Stack Engineer berpengalaman 6+ tahun membangun sistem SaaS & pembayaran berbasis Laravel, PostgreSQL, dan arsitektur cloud dengan uptime 99,96%.',
            'company' => 'PT Nusantara FinTech Digital',
            'position' => 'Senior Software Engineer',
            'period' => '2023 – Sekarang',
            'bullets' => [
                'Merancang ulang layanan invoice Laravel untuk 450.000+ transaksi/bulan.',
                'Memangkas waktu muat dashboard merchant 62% lewat optimasi query & Redis.',
            ],
            'skills' => ['PHP 8', 'Laravel', 'PostgreSQL', 'Redis', 'Tailwind', 'Docker'],
            'score' => 97,
            'keywords' => 16,
            'words' => 248,
        ],
        'designer' => [
            'tag' => 'Product Designer',
            'name' => 'Nadia Larasati',
            'role' => 'Senior Product Designer (UI/UX)',
            'meta' => 'nadia@design.id · +62 813-9988-7766 · Bandung',
            'summary' => 'Product Designer 5+ tahun merancang design system & alur produk fintech lintas web dan mobile berbasis riset pengguna kuantitatif.',
            'company' => 'SakuDigital Pay',
            'position' => 'Senior Product Designer',
            'period' => '2023 – Sekarang',
            'bullets' => [
                'Mendesain ulang alur KYC yang menaikkan penyelesaian onboarding sebesar 34%.',
                'Membangun Design System 120+ komponen Figma, mempercepat handoff 45%.',
            ],
            'skills' => ['Figma', 'Design System', 'Usability Test', 'Prototyping', 'UX Writing', 'Tailwind'],
            'score' => 95,
            'keywords' => 14,
            'words' => 216,
        ],
        'freshgrad' => [
            'tag' => 'Fresh Graduate',
            'name' => 'Bagas Mahendra',
            'role' => 'Junior Data Analyst · S.Si. Statistika',
            'meta' => 'bagas@mail.id · +62 857-2233-4455 · Yogyakarta',
            'summary' => 'Lulusan Statistika UGM (IPK 3.86) dengan pengalaman magang Business Intelligence. Terampil mengolah data besar menggunakan SQL, Python, dan Looker Studio.',
            'company' => 'BelanjaNusa Commerce',
            'position' => 'Business Intelligence Intern',
            'period' => 'Jul – Des 2025',
            'bullets' => [
                'Membangun dashboard otomatis Looker Studio yang menghemat 8 jam kerja/minggu.',
                'Menganalisis 120.000+ transaksi cohort yang menaikkan repeat order 11%.',
            ],
            'skills' => ['SQL', 'Python', 'Pandas', 'Looker Studio', 'Tableau', 'A/B Testing'],
            'score' => 94,
            'keywords' => 13,
            'words' => 198,
        ],
    ];
@endphp

{{-- ================= 1. SWISS-MODERN HERO + LIVE 3-COLUMN WORKBENCH ================= --}}
<section class="border-b border-[#09090B]/12 bg-[#F7F7F5]">
    {{-- Technical Spec Micro-Bar --}}
    <div class="border-b border-[#09090B]/10 bg-white">
        <div class="mx-auto flex max-w-[1440px] flex-wrap items-center justify-between gap-2 px-4 py-2 font-mono-tech text-[10px] font-semibold uppercase tracking-[0.14em] text-zinc-500 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <span>SPEC // A4 210×297MM</span>
                <span class="hidden sm:inline text-zinc-300">|</span>
                <span class="hidden sm:inline">RENDER // CHROMIUM VECTOR PDF</span>
            </div>
            <div class="flex items-center gap-2 text-[#09090B]">
                <span class="inline-flex h-2 w-2 rounded-full bg-[#C8FF00] ring-1 ring-[#09090B]/30"></span>
                <span>100% GRATIS · TANPA WATERMARK</span>
            </div>
        </div>
    </div>

    {{-- Display Headline Band --}}
    <div class="mx-auto max-w-[1440px] px-4 pt-10 pb-8 sm:px-6 sm:pt-14 sm:pb-10 lg:px-8">
        <div class="grid items-end gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <h1 class="font-display text-[2.6rem] font-extrabold leading-[0.95] tracking-[-0.045em] text-[#09090B] sm:text-6xl lg:text-[4.75rem]">
                    CV YANG RAPI.<br>
                    <span class="text-[#0047FF]">TANPA DRAMA.</span>
                </h1>
            </div>
            <div class="lg:col-span-4">
                <p class="text-sm leading-relaxed text-zinc-600 sm:text-[15px]">
                    Workbench pembuat CV presisi untuk talenta Indonesia. Isi sekali, uji skor ATS real-time, ganti template instan, lalu unduh PDF vektor A4 yang tajam.
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-md bg-[#0047FF] px-5 py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#09090B]">
                        Buka Studio Penuh
                        <span class="font-mono-tech">↗</span>
                    </a>
                    <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-2 rounded-md border border-[#09090B]/20 bg-white px-5 py-3 text-xs font-bold uppercase tracking-wider text-[#09090B] transition hover:border-[#09090B]">
                        Galeri Template
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= LIVE 3-COLUMN INTERACTIVE WORKBENCH ================= --}}
    <div
        x-data="{
            presets: @js($presetsJson),
            persona: 'engineer',
            tpl: 'ats-classic',
            accent: '#09090B',
            swatches: ['#09090B', '#0047FF', '#0F766E', '#6D28D9', '#B45309'],
            get active() { return this.presets[this.persona]; }
        }"
        class="mx-auto max-w-[1440px] px-4 pb-14 sm:px-6 lg:px-8"
    >
        <div class="grid overflow-hidden rounded-lg border border-[#09090B]/18 bg-white shadow-2xl shadow-black/8 lg:grid-cols-12">
            {{-- LEFT RAIL (3 cols): Interactive Instrument Controls --}}
            <div class="flex flex-col justify-between border-b border-[#09090B]/12 bg-white p-5 lg:col-span-3 lg:border-b-0 lg:border-r">
                <div class="space-y-6">
                    {{-- Persona Selector --}}
                    <div>
                        <div class="mb-2.5 flex items-center justify-between font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">
                            <span>01 // PERSONA PRESET</span>
                            <span class="text-[#0047FF]">LIVE</span>
                        </div>
                        <div class="space-y-1.5">
                            @foreach (['engineer' => 'Software Engineer', 'designer' => 'Product Designer', 'freshgrad' => 'Fresh Graduate'] as $pKey => $pLabel)
                                <button type="button" @click="persona = '{{ $pKey }}'"
                                    :class="persona === '{{ $pKey }}' ? 'bg-[#09090B] text-white border-[#09090B]' : 'bg-[#F7F7F5] text-zinc-700 border-transparent hover:border-[#09090B]/20'"
                                    class="flex w-full items-center justify-between rounded-md border px-3 py-2.5 text-left text-xs font-bold transition">
                                    <span>{{ $pLabel }}</span>
                                    <span x-show="persona === '{{ $pKey }}'" class="h-1.5 w-1.5 rounded-full bg-[#C8FF00]"></span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Template Selector --}}
                    <div>
                        <div class="mb-2.5 font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">
                            02 // LAYOUT SYSTEM
                        </div>
                        <div class="grid grid-cols-1 gap-1.5">
                            @foreach (['ats-classic' => ['TPL-01', 'ATS Classic'], 'modern-minimal' => ['TPL-02', 'Modern Minimal'], 'two-column' => ['TPL-03', 'Two-Column Pro']] as $tKey => $tInfo)
                                <button type="button" @click="tpl = '{{ $tKey }}'"
                                    :class="tpl === '{{ $tKey }}' ? 'border-[#0047FF] bg-[#0047FF]/5 text-[#0047FF]' : 'border-[#09090B]/12 bg-white text-zinc-700 hover:border-[#09090B]/35'"
                                    class="flex items-center justify-between rounded-md border px-3 py-2 text-xs font-bold transition">
                                    <span>{{ $tInfo[1] }}</span>
                                    <span class="font-mono-tech text-[10px] opacity-65">{{ $tInfo[0] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Ink Color Selector --}}
                    <div>
                        <div class="mb-2.5 flex items-center justify-between font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">
                            <span>03 // INK ACCENT</span>
                            <span x-text="accent" class="text-[#09090B]"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : 'opacity-80 hover:opacity-100'"
                                    class="h-6 w-6 rounded-sm transition"></button>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="mt-6 border-t border-[#09090B]/10 pt-4 font-mono-tech text-[10px] text-zinc-400">
                    KLIK PERSONA / TEMPLATE UNTUK UJI LIVE
                </div>
            </div>

            {{-- CENTER STAGE (6 cols): Drafting Mat + Millimeter Ruler + Live A4 Sheet --}}
            <div class="swiss-drafting-bg flex flex-col justify-between p-5 sm:p-7 lg:col-span-6">
                {{-- Millimeter A4 Ruler Header --}}
                <div class="mx-auto mb-2.5 w-full max-w-[490px]">
                    <div class="flex items-center justify-between font-mono-tech text-[9px] font-bold text-zinc-500">
                        <span>0MM</span>
                        <span>A4 PORTRAIT · 210 × 297MM</span>
                        <span>210MM</span>
                    </div>
                    <div class="ruler-ticks mt-1 h-2 w-full border-t border-[#09090B]/20"></div>
                </div>

                {{-- Live Elevated A4 Paper --}}
                <div class="mx-auto w-full max-w-[490px] overflow-hidden rounded-[2px] bg-white shadow-2xl shadow-black/15 ring-1 ring-[#09090B]/15 transition-all duration-200">
                    {{-- ATS Classic --}}
                    <div x-show="tpl === 'ats-classic'" class="p-6 text-[10.5px] leading-relaxed">
                        <div class="border-b-2 pb-3" :style="`border-color: ${accent}`">
                            <div class="text-lg font-extrabold tracking-tight" :style="`color: ${accent}`" x-text="active.name"></div>
                            <div class="text-xs font-semibold text-zinc-600" x-text="active.role"></div>
                            <div class="mt-1 font-mono-tech text-[9px] text-zinc-400" x-text="active.meta"></div>
                        </div>
                        <div class="mt-3.5 space-y-3">
                            <div>
                                <div class="border-b border-zinc-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Ringkasan Profil</div>
                                <p class="mt-1 text-zinc-600" x-text="active.summary"></p>
                            </div>
                            <div>
                                <div class="border-b border-zinc-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                <div class="mt-1.5 flex justify-between font-bold text-[#09090B]">
                                    <span x-text="active.position + ' · ' + active.company"></span>
                                    <span class="font-normal text-zinc-400" x-text="active.period"></span>
                                </div>
                                <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                                    <template x-for="(b, i) in active.bullets" :key="i">
                                        <li x-text="b"></li>
                                    </template>
                                </ul>
                            </div>
                            <div>
                                <div class="border-b border-zinc-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Keahlian</div>
                                <div class="mt-1 text-zinc-700" x-text="active.skills.join(' · ')"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Modern Minimal --}}
                    <div x-show="tpl === 'modern-minimal'" x-cloak class="text-[10.5px] leading-relaxed">
                        <div class="h-2 w-full" :style="`background-color: ${accent}`"></div>
                        <div class="p-6">
                            <div class="flex items-start justify-between border-b border-zinc-100 pb-3">
                                <div>
                                    <div class="text-lg font-extrabold tracking-tight text-[#09090B]" x-text="active.name"></div>
                                    <div class="text-xs font-bold" :style="`color: ${accent}`" x-text="active.role"></div>
                                </div>
                                <div class="max-w-[155px] text-right text-[8.5px] text-zinc-400" x-text="active.meta"></div>
                            </div>
                            <div class="mt-3.5 space-y-3">
                                <p class="text-zinc-600" x-text="active.summary"></p>
                                <div class="border-l-2 border-zinc-200 pl-3">
                                    <div class="flex justify-between font-bold text-[#09090B]">
                                        <span x-text="active.position"></span>
                                        <span class="text-[9px] font-normal text-zinc-400" x-text="active.period"></span>
                                    </div>
                                    <div class="text-[9.5px] font-semibold" :style="`color: ${accent}`" x-text="active.company"></div>
                                    <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                                        <template x-for="(b, i) in active.bullets" :key="i">
                                            <li x-text="b"></li>
                                        </template>
                                    </ul>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="(sk, i) in active.skills" :key="i">
                                        <span class="rounded bg-zinc-100 px-2 py-0.5 text-[9.5px] font-semibold text-zinc-700" x-text="sk"></span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Two-Column Pro --}}
                    <div x-show="tpl === 'two-column'" x-cloak class="grid min-h-[305px] grid-cols-12 text-[10px] leading-relaxed">
                        <div class="col-span-4 p-4 text-white" :style="`background-color: ${accent}`">
                            <div class="text-sm font-extrabold leading-tight" x-text="active.name"></div>
                            <div class="mt-0.5 text-[9.5px] text-white/80" x-text="active.role"></div>
                            <div class="mt-4 border-t border-white/20 pt-2.5 text-[8.5px] text-white/85 break-words" x-text="active.meta"></div>
                            <div class="mt-4 flex flex-wrap gap-1">
                                <template x-for="(sk, i) in active.skills" :key="i">
                                    <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]" x-text="sk"></span>
                                </template>
                            </div>
                        </div>
                        <div class="col-span-8 p-5 space-y-3">
                            <div>
                                <div class="border-b-2 pb-0.5 text-[9.5px] font-extrabold uppercase tracking-wider" :style="`color: ${accent}; border-color: ${accent}`">Ringkasan</div>
                                <p class="mt-1 text-zinc-600" x-text="active.summary"></p>
                            </div>
                            <div>
                                <div class="border-b-2 pb-0.5 text-[9.5px] font-extrabold uppercase tracking-wider" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                <div class="mt-1 font-bold text-[#09090B]" x-text="active.position"></div>
                                <div class="text-[9.5px] font-semibold" :style="`color: ${accent}`" x-text="active.company + ' · ' + active.period"></div>
                                <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                                    <template x-for="(b, i) in active.bullets" :key="i">
                                        <li x-text="b"></li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT RAIL (3 cols): Live ATS Telemetry & Launch Action --}}
            <div class="flex flex-col justify-between border-t border-[#09090B]/12 bg-[#09090B] p-5 text-white lg:col-span-3 lg:border-l lg:border-t-0">
                <div>
                    <div class="flex items-center justify-between font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">
                        <span>ATS TELEMETRY</span>
                        <span class="rounded-xs bg-[#C8FF00] px-1.5 py-0.5 text-[#09090B]">PASS</span>
                    </div>

                    <div class="mt-4 flex items-baseline gap-2">
                        <span class="font-display text-5xl font-extrabold tracking-tight text-white" x-text="active.score"></span>
                        <span class="font-mono-tech text-xs text-zinc-500">/ 100</span>
                    </div>

                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-white/10">
                        <div class="h-full bg-[#C8FF00] transition-all duration-300" :style="`width: ${active.score}%`"></div>
                    </div>

                    {{-- Monospace Readout Table --}}
                    <div class="mt-6 space-y-2.5 border-t border-white/10 pt-4 font-mono-tech text-[11px]">
                        <div class="flex justify-between">
                            <span class="text-zinc-500">PERSONA</span>
                            <span class="font-bold text-white" x-text="active.tag"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">KEYWORDS</span>
                            <span class="font-bold text-[#C8FF00]" x-text="active.keywords + ' DETECTED'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">TEXT LAYER</span>
                            <span class="font-bold text-white">VECTOR OK</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-500">WORD COUNT</span>
                            <span class="font-bold text-white" x-text="active.words + ' WDS'"></span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 space-y-2.5 border-t border-white/10 pt-5">
                    <a :href="`{{ route('resumes.quick-start') }}?template=${tpl}&color=${encodeURIComponent(accent)}&preset=${persona}`"
                       class="flex w-full items-center justify-center gap-2 rounded-md bg-[#0047FF] px-4 py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#1d5eff]">
                        Edit Preset Ini ↗
                    </a>
                    <a href="{{ route('public.resume.pdf', 'raka-pratama') }}"
                       class="flex w-full items-center justify-center gap-2 rounded-md border border-white/15 px-4 py-2.5 font-mono-tech text-[11px] font-semibold uppercase text-zinc-300 transition hover:bg-white/10 hover:text-white">
                        Unduh Sampel PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2. INTERACTIVE ATS PARSER X-RAY (CV BIASA VS CV KITA) ================= --}}
<section id="ats-diff" class="border-b border-[#09090B]/12 bg-white py-20">
    <div x-data="{ mode: 'cvkita' }" class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <div class="font-mono-tech text-[11px] font-bold uppercase tracking-widest text-[#0047FF]">ATS PARSER X-RAY // REALITY CHECK</div>
                <h2 class="font-display mt-2 text-3xl font-extrabold tracking-[-0.03em] text-[#09090B] sm:text-5xl">
                    Lihat apa yang sebenarnya dibaca mesin ATS.
                </h2>
            </div>

            {{-- Mode Switcher --}}
            <div class="inline-flex rounded-md border border-[#09090B]/15 bg-[#F7F7F5] p-1 font-mono-tech text-xs font-bold">
                <button type="button" @click="mode = 'broken'"
                    :class="mode === 'broken' ? 'bg-rose-600 text-white' : 'text-zinc-600 hover:text-[#09090B]'"
                    class="rounded-sm px-4 py-2 transition">
                    ✕ CV DESAIN ASAL
                </button>
                <button type="button" @click="mode = 'cvkita'"
                    :class="mode === 'cvkita' ? 'bg-[#09090B] text-[#C8FF00]' : 'text-zinc-600 hover:text-[#09090B]'"
                    class="rounded-sm px-4 py-2 transition">
                    ✓ CV—KITA PDF
                </button>
            </div>
        </div>

        <div class="mt-10 grid overflow-hidden rounded-lg border border-[#09090B]/15 lg:grid-cols-12">
            {{-- Left: Human Explanation --}}
            <div class="flex flex-col justify-between border-b border-[#09090B]/12 bg-[#F7F7F5] p-7 lg:col-span-5 lg:border-b-0 lg:border-r">
                <div x-show="mode === 'broken'" x-cloak>
                    <span class="inline-block rounded-sm bg-rose-100 px-2.5 py-1 font-mono-tech text-[10px] font-bold uppercase text-rose-700">STATUS // REJECTED BY PARSER</span>
                    <h3 class="font-display mt-4 text-2xl font-extrabold text-[#09090B]">Terlihat ramai, tapi teksnya hancur saat diekstrak.</h3>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-600">
                        CV yang dibuat dari kanvas grafis sembarangan, tabel berlapis, atau diekspor sebagai gambar sering membuat sistem ATS gagal membaca email, urutan tahun kerja, hingga kata kunci keahlianmu.
                    </p>
                    <ul class="mt-5 space-y-2.5 text-xs font-semibold text-rose-700">
                        <li>✕ Kolom tak terurut membuat teks pengalaman tercampur acak</li>
                        <li>✕ Ikon gambar & progress bar skill tidak terbaca mesin</li>
                        <li>✕ Nama file & metadata tidak terstruktur</li>
                    </ul>
                </div>

                <div x-show="mode === 'cvkita'">
                    <span class="inline-block rounded-sm bg-[#C8FF00] px-2.5 py-1 font-mono-tech text-[10px] font-bold uppercase text-[#09090B]">STATUS // 100% PARSER CLEAN</span>
                    <h3 class="font-display mt-4 text-2xl font-extrabold text-[#09090B]">Hierarki semantik + PDF vektor Chromium.</h3>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-600">
                        Setiap template di CV Kita dibangun dengan urutan DOM yang bersih, teks vektor yang bisa diseleksi, serta skor ATS real-time di dalam editor sebelum kamu menekan tombol unduh.
                    </p>
                    <ul class="mt-5 space-y-2.5 text-xs font-semibold text-[#09090B]">
                        <li class="flex items-center gap-2"><span class="text-[#0047FF]">✓</span> Urutan baca logis dari identitas → ringkasan → pengalaman → skill</li>
                        <li class="flex items-center gap-2"><span class="text-[#0047FF]">✓</span> Poin pencapaian berbasis angka terdeteksi otomatis</li>
                        <li class="flex items-center gap-2"><span class="text-[#0047FF]">✓</span> Margin & ukuran A4 presisi tanpa terpotong aneh</li>
                    </ul>
                </div>

                <div class="mt-8 border-t border-[#09090B]/10 pt-5">
                    <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 font-mono-tech text-xs font-bold uppercase tracking-wider text-[#0047FF] hover:underline">
                        Uji CV-mu di Editor Sekarang ↗
                    </a>
                </div>
            </div>

            {{-- Right: Simulated ATS Parser Terminal Output --}}
            <div class="bg-[#09090B] p-7 font-mono-tech text-xs leading-relaxed text-zinc-300 lg:col-span-7">
                <div class="mb-4 flex items-center justify-between border-b border-white/10 pb-3 text-[10px] uppercase tracking-widest text-zinc-500">
                    <span>ATS_PARSER_STREAM // OUTPUT</span>
                    <span x-text="mode === 'cvkita' ? 'SCORE: 97/100 [PASS]' : 'SCORE: 38/100 [FAIL]'"
                          :class="mode === 'cvkita' ? 'text-[#C8FF00]' : 'text-rose-400'"></span>
                </div>

                <pre x-show="mode === 'broken'" x-cloak class="overflow-x-auto whitespace-pre-wrap text-[11.5px] text-rose-300/90"><code>{
  "file": "CV_Final_Revisi_3_FIX.pdf",
  "text_layer": "PARTIAL_IMAGE_DETECTED [WARN]",
  "candidate_name": "RAKA 2023 Senior",
  "email": null,
  "experience_order": "CORRUPTED (2 columns merged mid-sentence)",
  "skills_extracted": ["★★★★☆", "80%"],
  "ats_match_score": 38,
  "verdict": "AUTO_FILTERED_OUT"
}</code></pre>

                <pre x-show="mode === 'cvkita'" class="overflow-x-auto whitespace-pre-wrap text-[11.5px] text-zinc-200"><code>{
  "file": "cv-raka-pratama.pdf",
  "text_layer": "<span class="text-[#C8FF00]">VECTOR_SELECTABLE_OK</span>",
  "candidate": {
    "name": "Raka Pratama",
    "headline": "Senior Full-Stack Laravel Engineer",
    "contact": ["raka.pratama@email.id", "+62 812-3456-7890", "Jakarta Selatan"]
  },
  "experience_entries": 2,
  "quantified_metrics": ["450.000+ transaksi/bulan", "uptime 99,96%", "62% faster load"],
  "skills_indexed": ["PHP 8", "Laravel", "PostgreSQL", "Redis", "Tailwind CSS", "Docker"],
  "ats_match_score": <span class="text-[#C8FF00]">97</span>,
  "verdict": "<span class="text-[#C8FF00]">SHORTLIST_READY</span>"
}</code></pre>
            </div>
        </div>
    </div>
</section>

{{-- ================= 3. CARBON BLACK ARCHITECTURAL TEMPLATE INDEX ================= --}}
<section class="carbon-grid-bg border-b border-white/10 py-20 text-white">
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <div class="font-mono-tech text-[11px] font-bold uppercase tracking-widest text-[#C8FF00]">TEMPLATE INDEX // 01—03</div>
                <h2 class="font-display mt-2 text-3xl font-extrabold tracking-[-0.03em] sm:text-5xl">
                    Tiga arsitektur kertas. Satu skema data.
                </h2>
            </div>
            <a href="{{ route('templates.index') }}" class="font-mono-tech text-xs font-bold uppercase tracking-wider text-zinc-300 hover:text-[#C8FF00]">
                Lihat Katalog Lengkap ↗
            </a>
        </div>

        <div class="mt-12 grid border-l border-t border-white/12 md:grid-cols-3">
            @foreach ($templates as $idx => $tpl)
                <div
                    x-data="{
                        accent: '{{ $tpl->default_accent }}',
                        swatches: ['#09090B', '#0047FF', '#0F766E', '#6D28D9', '#B45309']
                    }"
                    class="flex flex-col justify-between border-b border-r border-white/12 bg-white/[0.02] p-6 transition hover:bg-white/[0.05]"
                >
                    <div>
                        <div class="mb-4 flex items-center justify-between">
                            <span class="font-mono-tech text-[11px] font-bold text-zinc-400">TPL—0{{ $idx + 1 }}</span>
                            @if ($tpl->badge)
                                <span class="rounded-xs bg-[#C8FF00] px-2 py-0.5 font-mono-tech text-[10px] font-bold uppercase text-[#09090B]">{{ $tpl->badge }}</span>
                            @endif
                        </div>
                        <h3 class="font-display text-2xl font-extrabold text-white">{{ $tpl->name }}</h3>
                        <p class="mt-1 text-xs text-zinc-400">{{ $tpl->description }}</p>

                        {{-- Crisp Mini A4 Sheet --}}
                        <div class="mt-5 flex aspect-[1/1.28] w-full overflow-hidden rounded-[2px] bg-white text-[#09090B] shadow-2xl">
                            @if ($tpl->slug === 'ats-classic')
                                <div class="w-full p-5 text-[9.5px] leading-relaxed">
                                    <div class="border-b-2 pb-2.5" :style="`border-color: ${accent}`">
                                        <div class="text-sm font-extrabold" :style="`color: ${accent}`">Raka Pratama</div>
                                        <div class="text-[10px] font-semibold text-zinc-500">Senior Full-Stack Engineer</div>
                                        <div class="mt-1 text-[8px] text-zinc-400">raka@email.id | +62 812-3456-7890 | Jakarta</div>
                                    </div>
                                    <div class="mt-3 space-y-2.5">
                                        <div>
                                            <div class="border-b border-zinc-200 pb-0.5 text-[8.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Ringkasan Profil</div>
                                            <p class="mt-1 text-zinc-600">Engineer berpengalaman 6+ tahun membangun produk SaaS Laravel & cloud skala produksi.</p>
                                        </div>
                                        <div>
                                            <div class="border-b border-zinc-200 pb-0.5 text-[8.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                            <div class="mt-1 font-bold">Senior Software Engineer</div>
                                            <div class="text-[8.5px] text-zinc-500">PT Nusantara FinTech · 2023 – Sekarang</div>
                                            <ul class="mt-1 list-disc space-y-0.5 pl-3.5 text-zinc-600">
                                                <li>Memproses 450rb+ transaksi/bulan (uptime 99,96%).</li>
                                                <li>Optimasi query & Redis memangkas load time 62%.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($tpl->slug === 'modern-minimal')
                                <div class="w-full text-[9.5px] leading-relaxed">
                                    <div class="h-2 w-full" :style="`background-color: ${accent}`"></div>
                                    <div class="p-5">
                                        <div class="flex items-start justify-between border-b border-zinc-100 pb-2.5">
                                            <div>
                                                <div class="text-sm font-extrabold text-[#09090B]">Raka Pratama</div>
                                                <div class="text-[10px] font-bold" :style="`color: ${accent}`">Senior Full-Stack Engineer</div>
                                            </div>
                                            <div class="text-right text-[8px] text-zinc-400">
                                                <div>raka@email.id</div>
                                                <div>Jakarta, ID</div>
                                            </div>
                                        </div>
                                        <div class="mt-3 space-y-2.5">
                                            <div class="border-l-2 border-zinc-200 pl-2.5">
                                                <div class="font-bold">Senior Software Engineer</div>
                                                <div class="text-[8.5px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                                <p class="mt-0.5 text-zinc-600">Membangun layanan invoice otomatis dengan performa 3x lebih cepat.</p>
                                            </div>
                                            <div class="flex flex-wrap gap-1 pt-1">
                                                <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">Laravel</span>
                                                <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">Tailwind</span>
                                                <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">PostgreSQL</span>
                                                <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">Docker</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="grid w-full grid-cols-12 text-[9px] leading-relaxed">
                                    <div class="col-span-4 p-3.5 text-white" :style="`background-color: ${accent}`">
                                        <div class="mx-auto mb-2.5 h-10 w-10 rounded-full bg-white/25"></div>
                                        <div class="text-xs font-extrabold leading-tight">Raka Pratama</div>
                                        <div class="mt-0.5 text-[8px] text-white/80">Full-Stack Dev</div>
                                        <div class="mt-3 border-t border-white/20 pt-2 text-[7.5px] text-white/85 space-y-1">
                                            <div>raka@email.id</div>
                                            <div>Jakarta, ID</div>
                                        </div>
                                        <div class="mt-3 flex flex-wrap gap-1">
                                            <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7.5px]">Laravel</span>
                                            <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7.5px]">Redis</span>
                                            <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7.5px]">AWS</span>
                                        </div>
                                    </div>
                                    <div class="col-span-8 p-4 space-y-2.5">
                                        <div>
                                            <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Ringkasan</div>
                                            <p class="mt-1 text-zinc-600">Full-Stack Engineer berpengalaman membangun aplikasi skala produksi.</p>
                                        </div>
                                        <div>
                                            <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                            <div class="mt-1 font-bold">Senior Software Engineer</div>
                                            <div class="text-[8px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                            <p class="mt-0.5 text-zinc-600">Menangani 450rb+ transaksi bulanan dengan uptime 99,96%.</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-[#C8FF00] scale-110' : 'opacity-70 hover:opacity-100'"
                                    class="h-5 w-5 rounded-xs border border-white/25 transition"></button>
                            </template>
                        </div>
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}`"
                           class="inline-flex items-center gap-1.5 rounded-md bg-white px-3.5 py-2 font-mono-tech text-[11px] font-bold uppercase text-[#09090B] transition hover:bg-[#C8FF00]">
                            Gunakan ↗
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 4. SWISS HAIRLINE SPEC MATRIX (6 CAPABILITIES) ================= --}}
<section class="border-b border-[#09090B]/12 bg-[#F7F7F5]">
    <div class="mx-auto max-w-[1440px] px-4 py-20 sm:px-6 lg:px-8">
        <div class="font-mono-tech text-[11px] font-bold uppercase tracking-widest text-[#0047FF]">SYSTEM CAPABILITIES // 01—06</div>
        <h2 class="font-display mt-2 max-w-2xl text-3xl font-extrabold tracking-[-0.03em] text-[#09090B] sm:text-4xl">
            Dibangun seperti alat kerja, bukan form biasa.
        </h2>

        <div class="mt-10 grid border-l border-t border-[#09090B]/15 bg-white sm:grid-cols-2 lg:grid-cols-3">
            @php
                $specs = [
                    ['code' => '[01]', 'title' => 'Chromium Vector PDF', 'desc' => 'Render server-side A4 presisi tinggi dengan teks vektor 100% bisa diseleksi & bebas watermark.'],
                    ['code' => '[02]', 'title' => 'Live ATS Telemetry', 'desc' => 'Skor kesiapan ATS 0–100% yang langsung mengevaluasi kontak, panjang ringkasan, angka pencapaian, dan skill.'],
                    ['code' => '[03]', 'title' => 'Zero-Latency Live Preview', 'desc' => 'Perubahan teks, font, margin, dan warna aksen langsung tergambar di kertas A4 tanpa reload.'],
                    ['code' => '[04]', 'title' => 'Drag-and-Drop & ID/EN', 'desc' => 'Ubah urutan bagian CV, tampil/sembunyikan section, dan ganti bahasa label Indonesia / Inggris 1 klik.'],
                    ['code' => '[05]', 'title' => 'Public Link /cv/slug', 'desc' => 'Bagikan profil CV interaktif langsung lewat tautan pendek lengkap dengan tombol unduh PDF.'],
                    ['code' => '[06]', 'title' => 'Portable JSON & Multi-CV', 'desc' => 'Simpan banyak versi CV di dashboard, duplikasi 1 klik, atau export/import backup JSON kapan saja.'],
                ];
            @endphp
            @foreach ($specs as $sp)
                <div class="border-b border-r border-[#09090B]/15 p-7 transition hover:bg-[#F7F7F5]">
                    <div class="font-mono-tech text-xs font-bold text-[#0047FF]">{{ $sp['code'] }}</div>
                    <h3 class="font-display mt-3 text-xl font-extrabold tracking-tight text-[#09090B]">{{ $sp['title'] }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-600">{{ $sp['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 5. ELECTRIC KLEIN-BLUE FINAL CTA ================= --}}
<section class="bg-[#0047FF] text-white">
    <div class="mx-auto flex max-w-[1440px] flex-col items-start justify-between gap-8 px-4 py-16 sm:px-6 lg:flex-row lg:items-center lg:px-8 lg:py-20">
        <div>
            <div class="font-mono-tech text-[11px] font-bold uppercase tracking-widest text-[#C8FF00]">READY TO SHIP // YOUR NEXT ROLE</div>
            <h2 class="font-display mt-2 text-4xl font-extrabold leading-[0.98] tracking-[-0.04em] sm:text-5xl lg:text-6xl">
                SIAP KIRIM LAMARAN HARI INI?
            </h2>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-md bg-[#09090B] px-7 py-4 text-xs font-bold uppercase tracking-wider text-white shadow-xl transition hover:bg-[#C8FF00] hover:text-[#09090B]">
                Buka CV Studio Sekarang ↗
            </a>
            <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="rounded-md border border-white/30 px-6 py-4 font-mono-tech text-xs font-bold uppercase tracking-wider text-white transition hover:bg-white/10">
                Lihat Contoh CV
            </a>
        </div>
    </div>
</section>
@endsection
