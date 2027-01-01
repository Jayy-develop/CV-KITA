@extends('layouts.app')

@section('title', 'CV Kita — Studio Pembuat CV Editorial & ATS-Friendly')

@section('content')
{{-- ================= 1. ASYMMETRIC SPLIT EDITORIAL HERO ================= --}}
<section class="relative overflow-hidden border-b border-[#E6E2D8] bg-[#FAFAF7] py-12 sm:py-16 lg:py-20">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
        {{-- Left Column (5 cols): Editorial Typography + Tactile CTAs --}}
        <div class="lg:col-span-5">
            <div class="inline-flex items-center gap-2 rounded-lg border border-[#D8E9E5] bg-[#E6F4F1] px-3 py-1.5 text-xs font-bold text-[#0F766E]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#0D9488]"></span>
                Studio CV Indonesia · Standar A4 & ATS
            </div>

            <h1 class="font-display mt-5 text-4xl font-bold tracking-tight text-[#0B2B26] sm:text-5xl lg:text-[3.5rem] lg:leading-[1.06]">
                Tulis kisah kariermu di atas <em class="font-semibold text-[#0D9488]">kertas terbaik.</em>
            </h1>

            <p class="mt-5 text-base leading-relaxed text-[#0B2B26]/70">
                Bukan sekadar form biasa — <strong class="text-[#0B2B26]">CV Kita</strong> adalah studio penyusun CV bergaya editorial dengan live preview A4, pemeriksa skor ATS otomatis, dan ekspor PDF tajam tanpa watermark.
            </p>

            {{-- Squircle Dual CTAs --}}
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#0B2B26] px-6 py-3.5 text-sm font-bold text-white shadow-md shadow-[#0B2B26]/15 transition hover:bg-[#0D9488]">
                    Mulai Rakit CV
                    <svg class="h-4 w-4 text-[#FCD34D]" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-[#D8D3C6] bg-white px-6 py-3.5 text-sm font-bold text-[#0B2B26] transition hover:border-[#0B2B26]/40 hover:bg-[#F3EFE6]/50">
                    Lihat Template
                </a>
            </div>

            {{-- Compact Editorial Spec Strip --}}
            <div class="mt-9 grid grid-cols-3 gap-4 border-t border-[#E6E2D8] pt-6">
                <div>
                    <div class="font-display text-2xl font-bold text-[#0B2B26]">100%</div>
                    <div class="mt-0.5 text-[11px] font-semibold text-[#0B2B26]/55">Teks PDF Terbaca ATS</div>
                </div>
                <div>
                    <div class="font-display text-2xl font-bold text-[#0D9488]">&lt; 5 mnt</div>
                    <div class="mt-0.5 text-[11px] font-semibold text-[#0B2B26]/55">Siap Kirim ke HRD</div>
                </div>
                <div>
                    <div class="font-display text-2xl font-bold text-[#B45309]">Gratis</div>
                    <div class="mt-0.5 text-[11px] font-semibold text-[#0B2B26]/55">Tanpa Watermark</div>
                </div>
            </div>
        </div>

        {{-- Right Column (7 cols): Interactive Stationery Studio Stage --}}
        <div
            x-data="{
                demoTpl: 'ats-classic',
                demoAccent: '#0B2B26',
                demoName: 'Raka Pratama',
                demoRole: 'Senior Full-Stack Laravel Engineer',
                swatches: ['#0B2B26', '#0D9488', '#1E3A8A', '#B45309', '#6D28D9']
            }"
            class="lg:col-span-7"
        >
            <div class="paper-grid-bg relative rounded-2xl border border-[#E6E2D8] p-4 shadow-xl shadow-[#0B2B26]/5 sm:p-6">
                {{-- Top Studio Bar: Template Tabs + Live ATS Badge --}}
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <div class="inline-flex rounded-xl border border-[#E6E2D8] bg-white p-1 text-xs font-bold">
                        <button type="button" @click="demoTpl = 'ats-classic'" :class="demoTpl === 'ats-classic' ? 'bg-[#0B2B26] text-white' : 'text-[#0B2B26]/60 hover:text-[#0B2B26]'" class="rounded-lg px-3 py-1.5 transition">ATS Classic</button>
                        <button type="button" @click="demoTpl = 'modern-minimal'" :class="demoTpl === 'modern-minimal' ? 'bg-[#0B2B26] text-white' : 'text-[#0B2B26]/60 hover:text-[#0B2B26]'" class="rounded-lg px-3 py-1.5 transition">Modern</button>
                        <button type="button" @click="demoTpl = 'two-column'" :class="demoTpl === 'two-column' ? 'bg-[#0B2B26] text-white' : 'text-[#0B2B26]/60 hover:text-[#0B2B26]'" class="rounded-lg px-3 py-1.5 transition">Two-Column</button>
                    </div>

                    <div class="flex items-center gap-2 rounded-xl border border-[#D8E9E5] bg-white px-3 py-1.5 text-xs font-extrabold text-[#0F766E] shadow-xs">
                        <span class="h-2 w-2 rounded-full bg-[#0D9488]"></span>
                        Skor ATS 96/100
                    </div>
                </div>

                {{-- Inline Quick-Edit Controls --}}
                <div class="mb-4 grid gap-2 rounded-xl border border-[#E6E2D8] bg-white p-3 sm:grid-cols-12">
                    <input type="text" x-model="demoName" placeholder="Nama lengkap..." aria-label="Nama contoh"
                        class="rounded-lg border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-1.5 text-xs font-bold text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white sm:col-span-4">
                    <input type="text" x-model="demoRole" placeholder="Posisi target..." aria-label="Posisi contoh"
                        class="rounded-lg border border-[#E6E2D8] bg-[#FAFAF7] px-3 py-1.5 text-xs font-semibold text-[#0B2B26] outline-none focus:border-[#0D9488] focus:bg-white sm:col-span-5">
                    <div class="flex items-center justify-between gap-1 px-1 sm:col-span-3 sm:justify-end">
                        <template x-for="hex in swatches" :key="hex">
                            <button type="button" @click="demoAccent = hex"
                                :style="`background-color: ${hex}`"
                                :class="demoAccent === hex ? 'ring-2 ring-offset-2 ring-[#0B2B26] scale-110' : 'opacity-75 hover:opacity-100'"
                                class="h-5 w-5 rounded-md transition"></button>
                        </template>
                    </div>
                </div>

                {{-- Live Paper Preview Sheet --}}
                <div class="overflow-hidden rounded-lg bg-white shadow-2xl shadow-[#0B2B26]/12 ring-1 ring-[#0B2B26]/10">
                    {{-- ATS Classic --}}
                    <div x-show="demoTpl === 'ats-classic'" class="p-6 text-[10.5px] leading-relaxed">
                        <div class="border-b-2 pb-3" :style="`border-color: ${demoAccent}`">
                            <div class="text-lg font-extrabold tracking-tight" :style="`color: ${demoAccent}`" x-text="demoName || 'Nama Lengkap Anda'"></div>
                            <div class="text-xs font-semibold text-slate-600" x-text="demoRole || 'Posisi Impian Anda'"></div>
                            <div class="mt-1 text-[9.5px] text-slate-400">raka.pratama@email.id | +62 812-3456-7890 | Jakarta Selatan | linkedin.com/in/rakapratama</div>
                        </div>
                        <div class="mt-3.5 space-y-3">
                            <div>
                                <div class="border-b border-slate-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-widest" :style="`color: ${demoAccent}`">Ringkasan Profil</div>
                                <p class="mt-1 text-slate-600">{{ \Illuminate\Support\Str::limit($sampleContent['summary'], 195) }}</p>
                            </div>
                            <div>
                                <div class="border-b border-slate-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-widest" :style="`color: ${demoAccent}`">Pengalaman Kerja</div>
                                <div class="mt-1.5 flex justify-between font-bold text-slate-900">
                                    <span>Senior Software Engineer · PT Nusantara FinTech</span>
                                    <span class="font-normal text-slate-400">Mar 2023 – Sekarang</span>
                                </div>
                                <ul class="mt-1 list-disc space-y-0.5 pl-4 text-slate-600">
                                    <li>Merancang layanan invoice Laravel untuk 450.000+ transaksi/bulan (uptime 99,96%).</li>
                                    <li>Mengurangi waktu muat dashboard merchant 62% lewat optimasi query & Redis.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Modern Minimal --}}
                    <div x-show="demoTpl === 'modern-minimal'" x-cloak class="text-[10.5px] leading-relaxed">
                        <div class="h-2 w-full" :style="`background-color: ${demoAccent}`"></div>
                        <div class="p-6">
                            <div class="flex items-start justify-between border-b border-slate-100 pb-3">
                                <div>
                                    <div class="text-lg font-extrabold tracking-tight text-slate-900" x-text="demoName || 'Nama Lengkap Anda'"></div>
                                    <div class="text-xs font-bold" :style="`color: ${demoAccent}`" x-text="demoRole || 'Posisi Impian Anda'"></div>
                                </div>
                                <div class="text-right text-[9px] text-slate-400">
                                    <div>raka.pratama@email.id</div>
                                    <div>Jakarta Selatan, ID</div>
                                </div>
                            </div>
                            <div class="mt-3.5 space-y-3">
                                <div class="border-l-2 border-slate-200 pl-3">
                                    <div class="font-bold text-slate-900">Senior Software Engineer</div>
                                    <div class="text-[9.5px] font-semibold" :style="`color: ${demoAccent}`">PT Nusantara FinTech · 2023 – Sekarang</div>
                                    <p class="mt-1 text-slate-600">Merancang ulang arsitektur transaksi Laravel yang memproses 450rb+ invoice bulanan secara real-time.</p>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[9.5px] font-semibold text-slate-700">Laravel</span>
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[9.5px] font-semibold text-slate-700">PostgreSQL</span>
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[9.5px] font-semibold text-slate-700">Redis</span>
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[9.5px] font-semibold text-slate-700">Docker</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Two-Column --}}
                    <div x-show="demoTpl === 'two-column'" x-cloak class="grid grid-cols-12 text-[10px] leading-relaxed">
                        <div class="col-span-4 p-4 text-white" :style="`background-color: ${demoAccent}`">
                            <div class="text-sm font-extrabold leading-tight" x-text="demoName || 'Nama Anda'"></div>
                            <div class="mt-0.5 text-[9.5px] text-white/80" x-text="demoRole || 'Posisi'"></div>
                            <div class="mt-4 border-t border-white/20 pt-2.5 text-[9px] text-white/85 space-y-1">
                                <div>raka.pratama@email.id</div>
                                <div>Jakarta, Indonesia</div>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-1">
                                <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]">PHP 8</span>
                                <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]">Laravel</span>
                                <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]">AWS</span>
                            </div>
                        </div>
                        <div class="col-span-8 p-5 space-y-3">
                            <div>
                                <div class="border-b-2 pb-0.5 text-[9.5px] font-extrabold uppercase tracking-wider" :style="`color: ${demoAccent}; border-color: ${demoAccent}`">Ringkasan</div>
                                <p class="mt-1 text-slate-600">{{ \Illuminate\Support\Str::limit($sampleContent['summary'], 140) }}</p>
                            </div>
                            <div>
                                <div class="border-b-2 pb-0.5 text-[9.5px] font-extrabold uppercase tracking-wider" :style="`color: ${demoAccent}; border-color: ${demoAccent}`">Pengalaman</div>
                                <div class="mt-1 font-bold text-slate-900">Senior Software Engineer</div>
                                <div class="text-[9.5px] font-semibold" :style="`color: ${demoAccent}`">PT Nusantara FinTech</div>
                                <p class="mt-0.5 text-slate-600">Optimasi performa query hingga 3x lebih cepat untuk sistem SaaS & pembayaran.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bottom Action Bar inside Studio Card --}}
                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="font-medium text-[#0B2B26]/60">Ketik langsung di atas untuk mencoba live preview</span>
                    <a :href="`{{ route('resumes.quick-start') }}?template=${demoTpl}&color=${encodeURIComponent(demoAccent)}`"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-[#0B2B26] px-4 py-2 font-bold text-white transition hover:bg-[#0D9488]">
                        Buka di Editor Penuh &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2. SUBTLE COMPANY TRUST MARQUEE ================= --}}
<section class="border-b border-[#E6E2D8] bg-white py-7">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center gap-5 md:flex-row">
            <span class="shrink-0 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#0B2B26]/45">
                Format sesuai standar HRD:
            </span>
            <div class="relative min-w-0 flex-1 overflow-hidden">
                <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-12 bg-gradient-to-r from-white to-transparent"></div>
                <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-12 bg-gradient-to-l from-white to-transparent"></div>
                @php
                    $brands = ['Telkom Indonesia', 'Gojek', 'Bank Mandiri', 'Tokopedia', 'Pertamina', 'Traveloka', 'BCA', 'Unilever', 'Shopee', 'Grab', 'BUMN'];
                @endphp
                <div class="animate-marquee items-center gap-10 text-sm font-extrabold tracking-tight text-[#0B2B26]/30 select-none">
                    @foreach (array_merge($brands, $brands) as $brand)
                        <span class="whitespace-nowrap">{{ $brand }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 3. SIGNATURE INTERACTIVE "ANATOMI CV LOLOS ATS" (X-RAY) ================= --}}
<section id="anatomi-ats" class="bg-[#FAFAF7] py-20 sm:py-24">
    <div x-data="{ zone: 'header' }" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0D9488]">Anatomi CV Berkualitas</span>
            <h2 class="font-display mt-2 text-3xl font-bold tracking-tight text-[#0B2B26] sm:text-4xl">
                Kenapa CV dari CV Kita <em class="text-[#0D9488]">mudah dibaca</em> HRD & ATS?
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-[#0B2B26]/65 sm:text-base">
                Klik setiap poin di sebelah kiri untuk menyorot langsung struktur yang otomatis kami terapkan di setiap dokumen CV-mu.
            </p>
        </div>

        <div class="mt-10 grid items-start gap-8 lg:grid-cols-12">
            {{-- Left Interactive Hotspots --}}
            <div class="space-y-3 lg:col-span-5">
                @php
                    $zones = [
                        ['id' => 'header', 'num' => '01', 'title' => 'Hierarki Header & Kontak Bersih', 'desc' => 'Nama, posisi target, email, telepon, dan tautan portofolio tersusun satu baris rapi tanpa ikon gambar yang membingungkan parser ATS.'],
                        ['id' => 'summary', 'num' => '02', 'title' => 'Ringkasan 3 Detik Pertama', 'desc' => 'HRD memindai CV rata-rata 6 detik. Ringkasan 2–4 kalimat padat di bagian atas langsung menunjukkan nilai utamamu.'],
                        ['id' => 'experience', 'num' => '03', 'title' => 'Pengalaman Berbasis Angka Terukur', 'desc' => 'Bullet point dinamis lengkap dengan tips penulisan kontekstual mendorongmu mencantumkan dampak konkret (%, jumlah transaksi, tim).'],
                        ['id' => 'skills', 'num' => '04', 'title' => 'Keahlian Terkategori & Kata Kunci', 'desc' => 'Pengelompokan skill per bidang memudahkan sistem pencocokan kata kunci ATS sekaligus enak dibaca oleh Hiring Manager.'],
                    ];
                @endphp

                @foreach ($zones as $z)
                    <button
                        type="button"
                        @click="zone = '{{ $z['id'] }}'"
                        :class="zone === '{{ $z['id'] }}' ? 'border-[#0B2B26] bg-[#0B2B26] text-white shadow-lg' : 'border-[#E6E2D8] bg-white text-[#0B2B26] hover:border-[#0D9488]/60'"
                        class="w-full rounded-2xl border p-5 text-left transition"
                    >
                        <div class="flex items-center gap-3">
                            <span
                                :class="zone === '{{ $z['id'] }}' ? 'bg-[#0D9488] text-white' : 'bg-[#F3EFE6] text-[#0B2B26]'"
                                class="rounded-lg px-2 py-1 font-mono text-xs font-extrabold"
                            >{{ $z['num'] }}</span>
                            <h3 class="text-sm font-extrabold sm:text-base">{{ $z['title'] }}</h3>
                        </div>
                        <p :class="zone === '{{ $z['id'] }}' ? 'text-emerald-100/80' : 'text-[#0B2B26]/65'" class="mt-2.5 text-xs leading-relaxed">
                            {{ $z['desc'] }}
                        </p>
                    </button>
                @endforeach
            </div>

            {{-- Right Annotated CV X-Ray Document --}}
            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-[#E6E2D8] bg-[#F3EFE6] p-5 sm:p-8">
                    <div class="rounded-xl bg-white p-6 shadow-xl ring-1 ring-[#0B2B26]/10 space-y-4 text-xs">
                        {{-- Zone 1: Header --}}
                        <div
                            @click="zone = 'header'"
                            :class="zone === 'header' ? 'ring-2 ring-[#0D9488] bg-[#E6F4F1]/40' : 'opacity-65 hover:opacity-100'"
                            class="cursor-pointer rounded-xl p-3 transition"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-lg font-extrabold text-[#0B2B26]">Raka Pratama</span>
                                <span x-show="zone === 'header'" class="rounded-md bg-[#0D9488] px-2 py-0.5 text-[10px] font-bold text-white">01 · Header ATS</span>
                            </div>
                            <div class="text-xs font-semibold text-[#0F766E]">Senior Full-Stack Laravel Engineer</div>
                            <div class="mt-1 text-[10.5px] text-slate-500">raka.pratama@email.id · +62 812-3456-7890 · Jakarta Selatan · github.com/rakapratama</div>
                        </div>

                        {{-- Zone 2: Summary --}}
                        <div
                            @click="zone = 'summary'"
                            :class="zone === 'summary' ? 'ring-2 ring-[#0D9488] bg-[#E6F4F1]/40' : 'opacity-65 hover:opacity-100'"
                            class="cursor-pointer rounded-xl p-3 transition"
                        >
                            <div class="flex items-center justify-between border-b border-slate-200 pb-1">
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#0B2B26]">Ringkasan Profil</span>
                                <span x-show="zone === 'summary'" class="rounded-md bg-[#0D9488] px-2 py-0.5 text-[10px] font-bold text-white">02 · 3-Second Hook</span>
                            </div>
                            <p class="mt-1.5 text-[11px] leading-relaxed text-slate-600">
                                Full-Stack Engineer berpengalaman 6+ tahun membangun aplikasi SaaS Laravel & arsitektur cloud. Terbiasa memimpin tim lintas fungsi dan mengoptimalkan performa query hingga 3x lebih cepat.
                            </p>
                        </div>

                        {{-- Zone 3: Experience --}}
                        <div
                            @click="zone = 'experience'"
                            :class="zone === 'experience' ? 'ring-2 ring-[#0D9488] bg-[#E6F4F1]/40' : 'opacity-65 hover:opacity-100'"
                            class="cursor-pointer rounded-xl p-3 transition"
                        >
                            <div class="flex items-center justify-between border-b border-slate-200 pb-1">
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#0B2B26]">Pengalaman Kerja</span>
                                <span x-show="zone === 'experience'" class="rounded-md bg-[#D97706] px-2 py-0.5 text-[10px] font-bold text-white">03 · Dampak Terukur</span>
                            </div>
                            <div class="mt-2 flex justify-between font-bold text-slate-900">
                                <span>Senior Software Engineer — PT Nusantara FinTech</span>
                                <span class="font-normal text-slate-500">2023 – Sekarang</span>
                            </div>
                            <ul class="mt-1.5 list-disc space-y-1 pl-4 text-[11px] text-slate-600">
                                <li>Merancang layanan invoice Laravel yang memproses <strong class="text-[#0B2B26]">450.000+ transaksi/bulan</strong> dengan uptime <strong class="text-[#0B2B26]">99,96%</strong>.</li>
                                <li>Memangkas waktu muat dashboard merchant sebesar <strong class="text-[#0B2B26]">62%</strong> melalui optimasi indeks & Redis.</li>
                            </ul>
                        </div>

                        {{-- Zone 4: Skills --}}
                        <div
                            @click="zone = 'skills'"
                            :class="zone === 'skills' ? 'ring-2 ring-[#0D9488] bg-[#E6F4F1]/40' : 'opacity-65 hover:opacity-100'"
                            class="cursor-pointer rounded-xl p-3 transition"
                        >
                            <div class="flex items-center justify-between border-b border-slate-200 pb-1">
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#0B2B26]">Keahlian</span>
                                <span x-show="zone === 'skills'" class="rounded-md bg-[#0D9488] px-2 py-0.5 text-[10px] font-bold text-white">04 · ATS Keywords</span>
                            </div>
                            <div class="mt-1.5 space-y-1 text-[11px] text-slate-600">
                                <div><strong class="text-slate-900">Backend & Database:</strong> PHP 8, Laravel, REST API, PostgreSQL, Redis, Queue Worker</div>
                                <div><strong class="text-slate-900">Frontend & DevOps:</strong> Tailwind CSS, Alpine.js, TypeScript, Docker, Nginx, AWS</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 4. DEEP FOREST TEMPLATE STUDIO ================= --}}
<section class="forest-grid-bg py-20 text-white sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="inline-flex items-center rounded-lg bg-white/10 px-3 py-1 text-xs font-bold text-[#FCD34D]">
                    Koleksi Terkurasi · Format A4
                </span>
                <h2 class="font-display mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Studio Template <em class="text-[#5EEAD4]">CV Kita</em>
                </h2>
                <p class="mt-2 max-w-xl text-sm text-emerald-100/70 sm:text-base">
                    Ubah warna aksen langsung pada pratinjau di bawah — pilihanmu otomatis terbawa ke dalam editor.
                </p>
            </div>
            <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#5EEAD4] hover:underline">
                Buka seluruh galeri &rarr;
            </a>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-3">
            @foreach ($templates as $tpl)
                <div
                    x-data="{
                        accent: '{{ $tpl->default_accent }}',
                        swatches: ['#0B2B26', '#0D9488', '#1E3A8A', '#B45309', '#6D28D9', '#111827']
                    }"
                    class="flex flex-col rounded-2xl border border-white/12 bg-white/[0.04] p-5 backdrop-blur-xs transition hover:border-[#5EEAD4]/40 hover:bg-white/[0.07]"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-display text-xl font-bold text-white">{{ $tpl->name }}</h3>
                                @if ($tpl->badge)
                                    <span class="rounded-md bg-[#0D9488] px-2 py-0.5 text-[10px] font-bold text-white">{{ $tpl->badge }}</span>
                                @endif
                            </div>
                            <p class="mt-0.5 text-xs text-emerald-100/60">{{ $tpl->category }} · Teks Vektor PDF</p>
                        </div>
                    </div>

                    {{-- Crisp Mini A4 Sheet --}}
                    <div class="relative flex aspect-[1/1.3] w-full items-stretch overflow-hidden rounded-lg bg-white text-slate-900 shadow-2xl">
                        @if ($tpl->slug === 'ats-classic')
                            <div class="w-full p-5 text-[9.5px] leading-relaxed">
                                <div class="border-b-2 pb-2.5" :style="`border-color: ${accent}`">
                                    <div class="text-sm font-extrabold" :style="`color: ${accent}`">Raka Pratama</div>
                                    <div class="text-[10px] font-semibold text-slate-500">Senior Full-Stack Engineer</div>
                                    <div class="mt-1 text-[8px] text-slate-400">raka@email.id | +62 812-3456-7890 | Jakarta</div>
                                </div>
                                <div class="mt-3 space-y-2.5">
                                    <div>
                                        <div class="border-b border-slate-200 pb-0.5 text-[8.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Ringkasan Profil</div>
                                        <p class="mt-1 text-slate-600">Engineer berpengalaman 6+ tahun membangun produk SaaS Laravel & cloud skala produksi.</p>
                                    </div>
                                    <div>
                                        <div class="border-b border-slate-200 pb-0.5 text-[8.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                        <div class="mt-1 font-bold">Senior Software Engineer</div>
                                        <div class="text-[8.5px] text-slate-500">PT Nusantara FinTech · 2023 – Sekarang</div>
                                        <ul class="mt-1 list-disc space-y-0.5 pl-3.5 text-slate-600">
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
                                    <div class="flex items-start justify-between border-b border-slate-100 pb-2.5">
                                        <div>
                                            <div class="text-sm font-extrabold text-slate-900">Raka Pratama</div>
                                            <div class="text-[10px] font-bold" :style="`color: ${accent}`">Senior Full-Stack Engineer</div>
                                        </div>
                                        <div class="text-right text-[8px] text-slate-400">
                                            <div>raka@email.id</div>
                                            <div>Jakarta, ID</div>
                                        </div>
                                    </div>
                                    <div class="mt-3 space-y-2.5">
                                        <div class="border-l-2 border-slate-200 pl-2.5">
                                            <div class="font-bold">Senior Software Engineer</div>
                                            <div class="text-[8.5px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                            <p class="mt-0.5 text-slate-600">Membangun layanan invoice otomatis dengan performa 3x lebih cepat.</p>
                                        </div>
                                        <div class="flex flex-wrap gap-1 pt-1">
                                            <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[8px] font-semibold">Laravel</span>
                                            <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[8px] font-semibold">Tailwind</span>
                                            <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[8px] font-semibold">PostgreSQL</span>
                                            <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[8px] font-semibold">Docker</span>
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
                                        <p class="mt-1 text-slate-600">Full-Stack Engineer berpengalaman membangun aplikasi skala produksi.</p>
                                    </div>
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                        <div class="mt-1 font-bold">Senior Software Engineer</div>
                                        <div class="text-[8px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                        <p class="mt-0.5 text-slate-600">Menangani 450rb+ transaksi bulanan dengan uptime 99,96%.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Swatches + CTA --}}
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-[#FCD34D] scale-110' : 'opacity-70 hover:opacity-100'"
                                    class="h-5 w-5 rounded-md border border-white/25 transition"
                                    title="Pilih warna aksen"></button>
                            </template>
                        </div>
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}`"
                           class="inline-flex items-center gap-1 rounded-xl bg-[#0D9488] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#14B8A6]">
                            Pakai &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 5. EDITORIAL CRAFT CAPABILITIES (4-CARD STRUCTURED GRID) ================= --}}
<section class="border-b border-[#E6E2D8] bg-[#FAFAF7] py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-end gap-4 md:grid-cols-12">
            <div class="md:col-span-7">
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0D9488]">Dirancang dengan Presisi</span>
                <h2 class="font-display mt-2 text-3xl font-bold tracking-tight text-[#0B2B26] sm:text-4xl">
                    Alat kerja lengkap untuk melamar dengan tenang.
                </h2>
            </div>
            <p class="text-sm text-[#0B2B26]/65 md:col-span-5">
                Tanpa paywall tersembunyi saat unduh PDF, tanpa layout berantakan saat halaman bertambah.
            </p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $caps = [
                    ['num' => '01', 'tag' => 'Chromium Engine', 'title' => 'PDF A4 Presisi Tinggi', 'desc' => 'Hasil cetak PDF identik 100% dengan preview browser dan seluruh teks tetap bisa diseleksi mesin ATS.'],
                    ['num' => '02', 'tag' => 'Real-Time Score', 'title' => 'Checklist Kesiapan ATS', 'desc' => 'Indikator 0–100% memandu kelengkapan identitas, ringkasan, angka pencapaian, hingga keahlian.'],
                    ['num' => '03', 'tag' => 'Fleksibel', 'title' => 'Drag-and-Drop & ID/EN', 'desc' => 'Susun ulang urutan bagian CV, sembunyikan section opsional, dan ubah bahasa label dalam 1 klik.'],
                    ['num' => '04', 'tag' => 'Portabel', 'title' => 'Link Publik & JSON', 'desc' => 'Bagikan profil via /cv/nama-kamu, duplikasi multi-versi di dashboard, atau backup data ke JSON.'],
                ];
            @endphp
            @foreach ($caps as $c)
                <div class="flex flex-col justify-between rounded-2xl border border-[#E6E2D8] bg-white p-6 transition hover:border-[#0D9488]/60 hover:shadow-lg hover:shadow-[#0B2B26]/5">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-extrabold text-[#0D9488]">{{ $c['num'] }}</span>
                            <span class="rounded-md bg-[#F3EFE6] px-2.5 py-0.5 text-[10px] font-bold text-[#0B2B26]/70">{{ $c['tag'] }}</span>
                        </div>
                        <h3 class="font-display mt-5 text-xl font-bold text-[#0B2B26]">{{ $c['title'] }}</h3>
                        <p class="mt-2.5 text-xs leading-relaxed text-[#0B2B26]/65">{{ $c['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 6. TESTIMONIALS ================= --}}
<section class="border-b border-[#E6E2D8] bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#B45309]">Ulasan Pengguna</span>
                <h2 class="font-display mt-1.5 text-3xl font-bold tracking-tight text-[#0B2B26]">Dipercaya talenta di seluruh Indonesia</h2>
            </div>
            <div class="text-xs font-bold text-[#0B2B26]/60">★★★★★ <span class="text-[#0B2B26]">4,9 / 5</span> penilaian rata-rata</div>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @php
                $testimonials = [
                    ['quote' => 'Akhirnya nemu CV builder yang estetik tapi tetap super rapi untuk ATS. Hasil PDF ATS Classic-nya tajam banget dan langsung lolos ke tahap interview user.', 'name' => 'Dimas Nugroho', 'role' => 'Backend Engineer · Jakarta', 'initials' => 'DN'],
                    ['quote' => 'Gampang banget bikin 2 versi CV dari satu akun: Bahasa Indonesia untuk lamaran BUMN dan English untuk remote startup, tinggal duplikasi lalu ganti bahasa label.', 'name' => 'Nadia Kusuma', 'role' => 'Product Designer · Bandung', 'initials' => 'NK'],
                    ['quote' => 'Anatomi & skor ATS real-time di dalam editornya beneran kepake banget buat fresh graduate. Tautan /cv/nama-saya juga langsung saya taruh di bio LinkedIn.', 'name' => 'Fajar Hidayat', 'role' => 'Data Analyst · Surabaya', 'initials' => 'FH'],
                ];
            @endphp
            @foreach ($testimonials as $t)
                <div class="flex flex-col justify-between rounded-2xl border border-[#E6E2D8] bg-[#FAFAF7] p-6">
                    <p class="text-sm leading-relaxed text-[#0B2B26]/80">“{{ $t['quote'] }}”</p>
                    <div class="mt-6 flex items-center gap-3 border-t border-[#E6E2D8] pt-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#0B2B26] font-display text-sm font-bold text-[#FCD34D]">{{ $t['initials'] }}</span>
                        <div>
                            <div class="text-sm font-bold text-[#0B2B26]">{{ $t['name'] }}</div>
                            <div class="text-xs text-[#0B2B26]/55">{{ $t['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 7. 2-COLUMN EDITORIAL FAQ ================= --}}
<section id="faq" class="bg-[#FAFAF7] py-20 sm:py-24">
    <div x-data="{ openFaq: 0 }" class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
        <div class="lg:col-span-4">
            <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#0D9488]">FAQ</span>
            <h2 class="font-display mt-2 text-3xl font-bold tracking-tight text-[#0B2B26]">Hal yang sering ditanyakan</h2>
            <p class="mt-3 text-sm leading-relaxed text-[#0B2B26]/65">
                Masih ragu mulai dari mana? Coba langsung buka editor — gratis dan tanpa wajib daftar.
            </p>
            <a href="{{ route('resumes.quick-start') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#0B2B26] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#0D9488]">
                Coba Editor Sekarang &rarr;
            </a>
        </div>

        @php
            $faqs = [
                ['q' => 'Apakah saya bisa langsung membuat CV tanpa mendaftar dulu?', 'a' => 'Bisa. Klik "Mulai Rakit CV" dan kamu langsung masuk ke editor dengan autosave aktif. Jika nanti kamu mendaftar atau masuk, seluruh CV tersebut otomatis masuk ke dashboard akunmu.'],
                ['q' => 'Apakah hasil PDF dari CV Kita benar-benar terbaca sistem ATS?', 'a' => 'Ya. Semua PDF dirender langsung menjadi teks vektor A4 menggunakan mesin Chromium headless (bukan gambar hasil screenshot), sehingga kata kunci pengalaman dan keahlianmu 100% terbaca ATS.'],
                ['q' => 'Bisakah saya mengganti template setelah selesai mengisi semua data?', 'a' => 'Tentu saja. Ketiga template memakai satu skema data seragam sehingga kamu bisa berpindah gaya kapan saja tanpa mengetik ulang satu kata pun.'],
                ['q' => 'Bisakah saya membuat versi Bahasa Inggris dan Bahasa Indonesia?', 'a' => 'Bisa. Di panel Desain maupun floating dock di bawah preview A4, kamu bisa mengubah bahasa label bagian CV antara ID dan EN secara instan.'],
            ];
        @endphp

        <div class="divide-y divide-[#E6E2D8] rounded-2xl border border-[#E6E2D8] bg-white px-6 lg:col-span-8">
            @foreach ($faqs as $idx => $faq)
                <div>
                    <button type="button" @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                        class="flex w-full items-center justify-between gap-4 py-5 text-left">
                        <span class="text-sm font-bold text-[#0B2B26] sm:text-base">{{ $faq['q'] }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#F3EFE6] text-base font-bold text-[#0B2B26]"
                              x-text="openFaq === {{ $idx }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" x-cloak class="pb-5 pr-8 text-sm leading-relaxed text-[#0B2B26]/70">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 8. DEEP FOREST CLOSING STUDIO CTA ================= --}}
<section class="bg-[#FAFAF7] px-4 pb-20 sm:px-6 lg:px-8">
    <div class="forest-grid-bg mx-auto max-w-7xl rounded-3xl px-6 py-16 text-center text-white shadow-2xl shadow-[#0B2B26]/15 sm:px-12 sm:py-20">
        <span class="inline-flex items-center rounded-lg bg-white/10 px-3 py-1 text-xs font-bold text-[#FCD34D]">Siap Melangkah Lebih Jauh</span>
        <h2 class="font-display mx-auto mt-4 max-w-2xl text-3xl font-bold tracking-tight sm:text-5xl">
            Rakit CV terbaikmu hari ini, <em class="text-[#5EEAD4]">kirim dengan percaya diri.</em>
        </h2>
        <p class="mx-auto mt-4 max-w-xl text-sm text-emerald-100/75 sm:text-base">
            Mulai dari contoh profesional siap edit atau kertas A4 kosong. Gratis ekspor PDF & tautan publik.
        </p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#0D9488] px-7 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-[#14B8A6]">
                Mulai Rakit CV Sekarang &rarr;
            </a>
            <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="rounded-xl border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/15">
                Lihat Contoh Publik
            </a>
        </div>
    </div>
</section>
@endsection
