@extends('layouts.app')

@section('title', 'CV KITA — Precision CV Workbench')

@section('content')
@php
    $presetsJson = [
        'engineer' => [
            'tag' => 'Software Engineer',
            'name' => 'Raka Pratama',
            'role' => 'Senior Full-Stack Laravel Engineer',
            'meta' => 'raka@email.id · +62 812-3456-7890 · Jakarta',
            'summary' => 'Full-Stack Engineer 6+ tahun membangun SaaS Laravel, PostgreSQL, dan sistem pembayaran skala tinggi (uptime 99,96%).',
            'company' => 'PT Nusantara FinTech',
            'position' => 'Senior Software Engineer',
            'period' => '2023 – Sekarang',
            'bullets' => [
                'Layanan invoice Laravel untuk 450.000+ transaksi/bulan.',
                'Optimasi query & Redis memangkas waktu muat 62%.',
            ],
            'skills' => ['PHP 8', 'Laravel', 'PostgreSQL', 'Redis', 'Tailwind', 'Docker'],
            'score' => 97,
            'keywords' => 16,
        ],
        'designer' => [
            'tag' => 'Product Designer',
            'name' => 'Nadia Larasati',
            'role' => 'Senior Product Designer (UI/UX)',
            'meta' => 'nadia@design.id · +62 813-9988-7766 · Bandung',
            'summary' => 'Product Designer 5+ tahun merancang design system & produk fintech lintas web/mobile berbasis riset pengguna.',
            'company' => 'SakuDigital Pay',
            'position' => 'Senior Product Designer',
            'period' => '2023 – Sekarang',
            'bullets' => [
                'Redesain alur KYC menaikkan konversi onboarding 34%.',
                'Design System 120+ komponen Figma, handoff 45% lebih cepat.',
            ],
            'skills' => ['Figma', 'Design System', 'Usability Test', 'Prototyping', 'UX Writing', 'Tailwind'],
            'score' => 95,
            'keywords' => 14,
        ],
        'freshgrad' => [
            'tag' => 'Fresh Graduate',
            'name' => 'Bagas Mahendra',
            'role' => 'Junior Data Analyst · S.Si. Statistika',
            'meta' => 'bagas@mail.id · +62 857-2233-4455 · Yogyakarta',
            'summary' => 'Lulusan Statistika UGM (IPK 3.86) dengan pengalaman BI intern. Terampil SQL, Python, dan Looker Studio.',
            'company' => 'BelanjaNusa Commerce',
            'position' => 'BI Analyst Intern',
            'period' => 'Jul – Des 2025',
            'bullets' => [
                'Dashboard otomatis Looker Studio hemat 8 jam/minggu.',
                'Analisis 120rb+ transaksi cohort naikkan repeat order 11%.',
            ],
            'skills' => ['SQL', 'Python', 'Pandas', 'Looker Studio', 'Tableau', 'A/B Testing'],
            'score' => 94,
            'keywords' => 13,
        ],
    ];
@endphp

{{-- ================= 1. COMPACT HERO + LIVE 3-COLUMN WORKBENCH ================= --}}
<section class="border-b border-[#09090B]/12 bg-[#F7F7F5]">
    <div class="mx-auto max-w-[1440px] px-4 pt-10 pb-8 sm:px-6 sm:pt-12 lg:px-8">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <h1 class="font-display text-4xl font-extrabold leading-[0.94] tracking-[-0.045em] text-[#09090B] sm:text-6xl lg:text-[4.5rem]">
                CV YANG RAPI.<br>
                <span class="text-[#0047FF]">TANPA DRAMA.</span>
            </h1>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-md bg-[#0047FF] px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#09090B]">
                    Buka Studio <span class="font-mono-tech">↗</span>
                </a>
                <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-2 rounded-md border border-[#09090B]/20 bg-white px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-[#09090B] transition hover:border-[#09090B]">
                    Templates
                </a>
            </div>
        </div>
    </div>

    {{-- Live 3-Column Workbench --}}
    <div
        x-data="{
            presets: @js($presetsJson),
            persona: 'engineer',
            tpl: 'ats-classic',
            accent: '#09090B',
            swatches: ['#09090B', '#0047FF', '#0F766E', '#6D28D9', '#B45309'],
            get active() { return this.presets[this.persona]; }
        }"
        class="mx-auto max-w-[1440px] px-4 pb-12 sm:px-6 lg:px-8"
    >
        <div class="grid overflow-hidden rounded-lg border border-[#09090B]/18 bg-white shadow-2xl shadow-black/8 lg:grid-cols-12">
            {{-- Left Controls --}}
            <div class="flex flex-col justify-between border-b border-[#09090B]/12 bg-white p-5 lg:col-span-3 lg:border-b-0 lg:border-r">
                <div class="space-y-5">
                    <div>
                        <div class="mb-2 font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">01 // PERSONA</div>
                        <div class="space-y-1.5">
                            @foreach (['engineer' => 'Software Engineer', 'designer' => 'Product Designer', 'freshgrad' => 'Fresh Graduate'] as $pKey => $pLabel)
                                <button type="button" @click="persona = '{{ $pKey }}'"
                                    :class="persona === '{{ $pKey }}' ? 'bg-[#09090B] text-white border-[#09090B]' : 'bg-[#F7F7F5] text-zinc-700 border-transparent hover:border-[#09090B]/20'"
                                    class="flex w-full items-center justify-between rounded-md border px-3 py-2 text-left text-xs font-bold transition">
                                    <span>{{ $pLabel }}</span>
                                    <span x-show="persona === '{{ $pKey }}'" class="h-1.5 w-1.5 rounded-full bg-[#C8FF00]"></span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">02 // LAYOUT</div>
                        <div class="grid gap-1.5">
                            @foreach (['ats-classic' => ['01', 'ATS Classic'], 'modern-minimal' => ['02', 'Modern Minimal'], 'two-column' => ['03', 'Two-Column Pro']] as $tKey => $tInfo)
                                <button type="button" @click="tpl = '{{ $tKey }}'"
                                    :class="tpl === '{{ $tKey }}' ? 'border-[#0047FF] bg-[#0047FF]/5 text-[#0047FF]' : 'border-[#09090B]/12 bg-white text-zinc-700 hover:border-[#09090B]/35'"
                                    class="flex items-center justify-between rounded-md border px-3 py-2 text-xs font-bold transition">
                                    <span>{{ $tInfo[1] }}</span>
                                    <span class="font-mono-tech text-[10px] opacity-60">{{ $tInfo[0] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">
                            <span>03 // INK</span>
                            <span x-text="accent" class="text-[#09090B]"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : 'opacity-80 hover:opacity-100'"
                                    class="h-6 w-6 rounded-xs transition"></button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Center Drafting Mat + A4 Sheet --}}
            <div class="swiss-drafting-bg flex flex-col justify-center p-5 sm:p-7 lg:col-span-6">
                <div class="mx-auto mb-2 w-full max-w-[490px]">
                    <div class="flex items-center justify-between font-mono-tech text-[9px] font-bold text-zinc-500">
                        <span>0MM</span>
                        <span>A4 · 210 × 297MM</span>
                        <span>210MM</span>
                    </div>
                    <div class="ruler-ticks mt-1 h-1.5 w-full border-t border-[#09090B]/20"></div>
                </div>

                <div class="mx-auto w-full max-w-[490px] overflow-hidden rounded-[2px] bg-white shadow-2xl shadow-black/15 ring-1 ring-[#09090B]/15">
                    {{-- ATS Classic --}}
                    <div x-show="tpl === 'ats-classic'" class="p-6 text-[10.5px] leading-relaxed">
                        <div class="border-b-2 pb-2.5" :style="`border-color: ${accent}`">
                            <div class="text-lg font-extrabold tracking-tight" :style="`color: ${accent}`" x-text="active.name"></div>
                            <div class="text-xs font-semibold text-zinc-600" x-text="active.role"></div>
                            <div class="mt-1 font-mono-tech text-[9px] text-zinc-400" x-text="active.meta"></div>
                        </div>
                        <div class="mt-3 space-y-2.5">
                            <p class="text-zinc-600" x-text="active.summary"></p>
                            <div>
                                <div class="border-b border-zinc-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                <div class="mt-1 flex justify-between font-bold text-[#09090B]">
                                    <span x-text="active.position + ' · ' + active.company"></span>
                                    <span class="font-normal text-zinc-400" x-text="active.period"></span>
                                </div>
                                <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                                    <template x-for="(b, i) in active.bullets" :key="i"><li x-text="b"></li></template>
                                </ul>
                            </div>
                            <div class="border-t border-zinc-100 pt-2 text-zinc-700" x-text="active.skills.join(' · ')"></div>
                        </div>
                    </div>

                    {{-- Modern Minimal --}}
                    <div x-show="tpl === 'modern-minimal'" x-cloak class="text-[10.5px] leading-relaxed">
                        <div class="h-2 w-full" :style="`background-color: ${accent}`"></div>
                        <div class="p-6">
                            <div class="flex items-start justify-between border-b border-zinc-100 pb-2.5">
                                <div>
                                    <div class="text-lg font-extrabold tracking-tight text-[#09090B]" x-text="active.name"></div>
                                    <div class="text-xs font-bold" :style="`color: ${accent}`" x-text="active.role"></div>
                                </div>
                                <div class="max-w-[145px] text-right text-[8.5px] text-zinc-400" x-text="active.meta"></div>
                            </div>
                            <div class="mt-3 space-y-2.5">
                                <p class="text-zinc-600" x-text="active.summary"></p>
                                <div class="border-l-2 border-zinc-200 pl-3">
                                    <div class="flex justify-between font-bold text-[#09090B]">
                                        <span x-text="active.position"></span>
                                        <span class="text-[9px] font-normal text-zinc-400" x-text="active.period"></span>
                                    </div>
                                    <div class="text-[9.5px] font-semibold" :style="`color: ${accent}`" x-text="active.company"></div>
                                    <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                                        <template x-for="(b, i) in active.bullets" :key="i"><li x-text="b"></li></template>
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

                    {{-- Two-Column --}}
                    <div x-show="tpl === 'two-column'" x-cloak class="grid min-h-[290px] grid-cols-12 text-[10px] leading-relaxed">
                        <div class="col-span-4 p-4 text-white" :style="`background-color: ${accent}`">
                            <div class="text-sm font-extrabold leading-tight" x-text="active.name"></div>
                            <div class="mt-0.5 text-[9.5px] text-white/80" x-text="active.role"></div>
                            <div class="mt-3 border-t border-white/20 pt-2 text-[8.5px] text-white/85 break-words" x-text="active.meta"></div>
                            <div class="mt-3 flex flex-wrap gap-1">
                                <template x-for="(sk, i) in active.skills" :key="i">
                                    <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]" x-text="sk"></span>
                                </template>
                            </div>
                        </div>
                        <div class="col-span-8 p-5 space-y-2.5">
                            <p class="text-zinc-600" x-text="active.summary"></p>
                            <div>
                                <div class="border-b-2 pb-0.5 text-[9.5px] font-extrabold uppercase tracking-wider" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                <div class="mt-1 font-bold text-[#09090B]" x-text="active.position"></div>
                                <div class="text-[9.5px] font-semibold" :style="`color: ${accent}`" x-text="active.company + ' · ' + active.period"></div>
                                <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                                    <template x-for="(b, i) in active.bullets" :key="i"><li x-text="b"></li></template>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right ATS Telemetry Rail --}}
            <div class="flex flex-col justify-between border-t border-[#09090B]/12 bg-[#09090B] p-5 text-white lg:col-span-3 lg:border-l lg:border-t-0">
                <div>
                    <div class="flex items-center justify-between font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">
                        <span>ATS SCORE</span>
                        <span class="rounded-xs bg-[#C8FF00] px-1.5 py-0.5 text-[#09090B]">PASS</span>
                    </div>

                    <div class="mt-3 flex items-baseline gap-2">
                        <span class="font-display text-5xl font-extrabold tracking-tight text-white" x-text="active.score"></span>
                        <span class="font-mono-tech text-xs text-zinc-500">/100</span>
                    </div>

                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-white/10">
                        <div class="h-full bg-[#C8FF00] transition-all duration-300" :style="`width: ${active.score}%`"></div>
                    </div>

                    <div class="mt-5 space-y-2 border-t border-white/10 pt-4 font-mono-tech text-[11px]">
                        <div class="flex justify-between"><span class="text-zinc-500">KEYWORDS</span><span class="font-bold text-[#C8FF00]" x-text="active.keywords + ' OK'"></span></div>
                        <div class="flex justify-between"><span class="text-zinc-500">PDF ENGINE</span><span class="font-bold text-white">CHROMIUM A4</span></div>
                        <div class="flex justify-between"><span class="text-zinc-500">WATERMARK</span><span class="font-bold text-white">NONE</span></div>
                    </div>
                </div>

                <div class="mt-6 space-y-2 border-t border-white/10 pt-4">
                    <a :href="`{{ route('resumes.quick-start') }}?template=${tpl}&color=${encodeURIComponent(accent)}&preset=${persona}`"
                       class="flex w-full items-center justify-center gap-2 rounded-md bg-[#0047FF] px-4 py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#1d5eff]">
                        Edit Preset Ini ↗
                    </a>
                    <a href="{{ route('public.resume.pdf', 'raka-pratama') }}"
                       class="flex w-full items-center justify-center rounded-md border border-white/15 px-4 py-2 font-mono-tech text-[11px] font-semibold uppercase text-zinc-300 transition hover:bg-white/10 hover:text-white">
                        Sampel PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2. CARBON VISUAL TEMPLATE SHOWCASE (MINIMAL TEXT) ================= --}}
<section class="carbon-grid-bg border-b border-white/10 py-16 text-white">
    <div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <h2 class="font-display text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">Template A4</h2>
            <a href="{{ route('templates.index') }}" class="font-mono-tech text-xs font-bold uppercase tracking-wider text-[#C8FF00] hover:underline">Semua ↗</a>
        </div>

        <div class="mt-8 grid border-l border-t border-white/12 md:grid-cols-3">
            @foreach ($templates as $idx => $tpl)
                <div
                    x-data="{ accent: '{{ $tpl->default_accent }}', swatches: ['#09090B', '#0047FF', '#0F766E', '#6D28D9', '#B45309'] }"
                    class="flex flex-col justify-between border-b border-r border-white/12 bg-white/[0.02] p-5 transition hover:bg-white/[0.05]"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <span class="font-mono-tech text-[10px] text-zinc-500">0{{ $idx + 1 }} // {{ strtoupper($tpl->category) }}</span>
                            <h3 class="font-display text-xl font-extrabold text-white">{{ $tpl->name }}</h3>
                        </div>
                        @if ($tpl->badge)
                            <span class="rounded-xs bg-[#C8FF00] px-2 py-0.5 font-mono-tech text-[10px] font-bold uppercase text-[#09090B]">{{ $tpl->badge }}</span>
                        @endif
                    </div>

                    <div class="flex aspect-[1/1.25] w-full overflow-hidden rounded-[2px] bg-white text-[#09090B] shadow-2xl">
                        @if ($tpl->slug === 'ats-classic')
                            <div class="w-full p-5 text-[9.5px] leading-relaxed">
                                <div class="border-b-2 pb-2" :style="`border-color: ${accent}`">
                                    <div class="text-sm font-extrabold" :style="`color: ${accent}`">Raka Pratama</div>
                                    <div class="text-[10px] font-semibold text-zinc-500">Senior Full-Stack Engineer</div>
                                </div>
                                <div class="mt-3 space-y-2.5">
                                    <div>
                                        <div class="border-b border-zinc-200 pb-0.5 text-[8.5px] font-bold uppercase" :style="`color: ${accent}`">Pengalaman</div>
                                        <div class="mt-1 font-bold">Senior Software Engineer</div>
                                        <ul class="mt-1 list-disc space-y-0.5 pl-3.5 text-zinc-600">
                                            <li>450rb+ transaksi/bulan (uptime 99,96%).</li>
                                            <li>Optimasi query & Redis pangkas load 62%.</li>
                                        </ul>
                                    </div>
                                    <div>
                                        <div class="border-b border-zinc-200 pb-0.5 text-[8.5px] font-bold uppercase" :style="`color: ${accent}`">Keahlian</div>
                                        <div class="mt-1 text-zinc-600">PHP 8 · Laravel · PostgreSQL · Redis · Docker</div>
                                    </div>
                                </div>
                            </div>
                        @elseif ($tpl->slug === 'modern-minimal')
                            <div class="w-full text-[9.5px] leading-relaxed">
                                <div class="h-2 w-full" :style="`background-color: ${accent}`"></div>
                                <div class="p-5 space-y-3">
                                    <div class="border-b border-zinc-100 pb-2">
                                        <div class="text-sm font-extrabold">Raka Pratama</div>
                                        <div class="text-[10px] font-bold" :style="`color: ${accent}`">Senior Full-Stack Engineer</div>
                                    </div>
                                    <div class="border-l-2 border-zinc-200 pl-2.5">
                                        <div class="font-bold">Senior Software Engineer</div>
                                        <div class="text-[8.5px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                        <p class="mt-0.5 text-zinc-600">Layanan invoice otomatis 3x lebih cepat.</p>
                                    </div>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">Laravel</span>
                                        <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">PostgreSQL</span>
                                        <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">Docker</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="grid w-full grid-cols-12 text-[9px] leading-relaxed">
                                <div class="col-span-4 p-3.5 text-white" :style="`background-color: ${accent}`">
                                    <div class="mb-2 h-9 w-9 rounded-full bg-white/25"></div>
                                    <div class="text-xs font-extrabold leading-tight">Raka Pratama</div>
                                    <div class="mt-3 flex flex-wrap gap-1">
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7.5px]">Laravel</span>
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7.5px]">Redis</span>
                                    </div>
                                </div>
                                <div class="col-span-8 p-4 space-y-2.5">
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                        <div class="mt-1 font-bold">Senior Software Engineer</div>
                                        <p class="mt-0.5 text-zinc-600">450rb+ transaksi/bulan · uptime 99,96%.</p>
                                    </div>
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pendidikan</div>
                                        <div class="mt-1 font-bold">ITB — Informatika</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-[#C8FF00] scale-110' : 'opacity-70 hover:opacity-100'"
                                    class="h-5 w-5 rounded-xs border border-white/25 transition"></button>
                            </template>
                        </div>
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}`"
                           class="rounded-md bg-white px-3.5 py-2 font-mono-tech text-[11px] font-bold uppercase text-[#09090B] transition hover:bg-[#C8FF00]">
                            Pakai ↗
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 3. COMPACT ATS PARSER X-RAY ================= --}}
<section id="ats-diff" class="border-b border-[#09090B]/12 bg-white py-14">
    <div x-data="{ mode: 'cvkita' }" class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <h2 class="font-display text-2xl font-extrabold tracking-[-0.03em] text-[#09090B] sm:text-3xl">
                ATS Parser X-Ray
            </h2>
            <div class="inline-flex rounded-md border border-[#09090B]/15 bg-[#F7F7F5] p-1 font-mono-tech text-[11px] font-bold">
                <button type="button" @click="mode = 'broken'"
                    :class="mode === 'broken' ? 'bg-rose-600 text-white' : 'text-zinc-600'"
                    class="rounded-sm px-3.5 py-1.5 transition">✕ CV BIASA</button>
                <button type="button" @click="mode = 'cvkita'"
                    :class="mode === 'cvkita' ? 'bg-[#09090B] text-[#C8FF00]' : 'text-zinc-600'"
                    class="rounded-sm px-3.5 py-1.5 transition">✓ CV—KITA</button>
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-lg border border-[#09090B]/15 bg-[#09090B] p-6 font-mono-tech text-xs text-zinc-200">
            <div class="mb-3 flex items-center justify-between border-b border-white/10 pb-2.5 text-[10px] uppercase tracking-widest text-zinc-500">
                <span>PARSER_OUTPUT.JSON</span>
                <span x-text="mode === 'cvkita' ? '97/100 PASS' : '38/100 FAIL'"
                      :class="mode === 'cvkita' ? 'text-[#C8FF00]' : 'text-rose-400'"></span>
            </div>

            <pre x-show="mode === 'broken'" x-cloak class="overflow-x-auto whitespace-pre-wrap text-[11.5px] text-rose-300"><code>{ "text_layer": "IMAGE_DETECTED", "email": null, "columns": "MERGED_BROKEN", "skills": ["★★★★☆"], "verdict": "FILTERED_OUT" }</code></pre>

            <pre x-show="mode === 'cvkita'" class="overflow-x-auto whitespace-pre-wrap text-[11.5px] text-zinc-200"><code>{ "text_layer": "<span class="text-[#C8FF00]">VECTOR_OK</span>", "name": "Raka Pratama", "metrics": ["450rb+ tx/bln", "62% faster"], "skills": ["PHP 8", "Laravel", "PostgreSQL", "Docker"], "verdict": "<span class="text-[#C8FF00]">SHORTLIST_READY</span>" }</code></pre>
        </div>
    </div>
</section>

{{-- ================= 4. COMPACT ELECTRIC KLEIN-BLUE CTA ================= --}}
<section class="bg-[#0047FF] text-white">
    <div class="mx-auto flex max-w-[1440px] flex-col items-start justify-between gap-6 px-4 py-14 sm:px-6 md:flex-row md:items-center lg:px-8">
        <h2 class="font-display text-3xl font-extrabold tracking-[-0.04em] sm:text-5xl">
            SIAP KIRIM CV HARI INI?
        </h2>
        <div class="flex items-center gap-3">
            <a href="{{ route('resumes.quick-start') }}" class="rounded-md bg-[#09090B] px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#C8FF00] hover:text-[#09090B]">
                Mulai Sekarang ↗
            </a>
            <a href="{{ route('login') }}" class="rounded-md border border-white/30 px-5 py-3.5 font-mono-tech text-xs font-bold uppercase text-white transition hover:bg-white/10">
                Masuk
            </a>
        </div>
    </div>
</section>
@endsection
