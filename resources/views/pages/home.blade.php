@extends('layouts.app')

@section('title', 'CV Kita — Buat CV Profesional & ATS-Friendly Seperti Pro')

@section('content')
{{-- ================= 1. HERO + INTERACTIVE LIVE PRODUCT SHOWCASE ================= --}}
<section class="relative overflow-hidden bg-white pt-10 pb-16 sm:pt-14 sm:pb-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Left-aligned editorial hero copy --}}
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 rounded-full bg-[#DCE3FF]/70 px-3.5 py-1.5 text-xs font-bold text-[#3B5BFF]">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                Disesuaikan untuk standar rekrutmen & ATS Indonesia
            </div>

            <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-[#141414] sm:text-5xl lg:text-[3.75rem] lg:leading-[1.06]">
                Buat CV Anda seperti pro — rapi, modern, dan siap lolos ATS.
            </h1>

            <p class="mt-5 max-w-2xl text-base leading-relaxed text-neutral-600 sm:text-lg">
                Rancang CV berkelas tanpa ribet mengatur margin Word. Dengan live preview A4, skor ATS real-time, dan export PDF tajam — <span class="font-bold text-[#EA4C2A]">peluang dipanggil wawancara meningkat jauh lebih cepat.</span>
            </p>

            {{-- Dual Pill CTAs + Rating --}}
            <div class="mt-8 flex flex-wrap items-center gap-3.5">
                <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-full bg-[#EA4C2A] px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#EA4C2A]/25 transition hover:bg-[#D63E1E]">
                    Buat CV saya
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-2 rounded-full bg-neutral-100 px-7 py-3.5 text-sm font-bold text-[#141414] transition hover:bg-neutral-200">
                    Lihat semua template
                </a>
                <div class="flex items-center gap-2 pl-1 text-xs font-semibold text-neutral-500">
                    <span class="flex text-emerald-500" aria-label="5 bintang">★★★★★</span>
                    <span><strong class="text-[#141414]">4,9/5</strong> · Gratis PDF tanpa watermark</span>
                </div>
            </div>
        </div>

        {{-- Interactive Elevated Editor Showcase Card (inspired by CVMaker hero stage) --}}
        <div
            x-data="{
                demoTpl: 'ats-classic',
                demoAccent: '#1E293B',
                demoName: 'Raka Pratama',
                demoRole: 'Senior Full-Stack Laravel Engineer',
                swatches: ['#1E293B', '#EA4C2A', '#3B5BFF', '#0F766E', '#7C3AED']
            }"
            class="relative mt-12 sm:mt-16"
        >
            {{-- Subtle solid pastel decorative shapes (no heavy gradients) --}}
            <div class="pointer-events-none absolute -left-8 -top-8 hidden h-36 w-36 rounded-full bg-[#FFE875] lg:block"></div>
            <div class="pointer-events-none absolute -bottom-8 -right-6 hidden h-44 w-44 rounded-full bg-[#DCE3FF] lg:block"></div>
            <div class="pointer-events-none absolute right-1/4 -top-6 hidden h-20 w-20 rounded-full bg-[#FCE9E4] lg:block"></div>

            {{-- Product UI Frame --}}
            <div class="relative overflow-hidden rounded-3xl border border-neutral-200/90 bg-white shadow-2xl shadow-black/10">
                {{-- Mock Window Top Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-neutral-100 bg-white px-5 py-3.5">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-neutral-200"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-neutral-200"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-neutral-200"></span>
                        <span class="ml-2 text-xs font-bold text-neutral-400">CV Kita Studio · Live Preview</span>
                    </div>

                    {{-- Segmented Template Switcher --}}
                    <div class="inline-flex rounded-full bg-neutral-100 p-1 text-xs font-bold">
                        <button type="button" @click="demoTpl = 'ats-classic'" :class="demoTpl === 'ats-classic' ? 'bg-white text-[#141414] shadow-xs' : 'text-neutral-500 hover:text-[#141414]'" class="rounded-full px-3.5 py-1 transition">ATS Classic</button>
                        <button type="button" @click="demoTpl = 'modern-minimal'" :class="demoTpl === 'modern-minimal' ? 'bg-white text-[#141414] shadow-xs' : 'text-neutral-500 hover:text-[#141414]'" class="rounded-full px-3.5 py-1 transition">Modern Minimal</button>
                        <button type="button" @click="demoTpl = 'two-column'" :class="demoTpl === 'two-column' ? 'bg-white text-[#141414] shadow-xs' : 'text-neutral-500 hover:text-[#141414]'" class="rounded-full px-3.5 py-1 transition">Two-Column</button>
                    </div>

                    <div class="hidden items-center gap-1.5 sm:flex">
                        <span class="rounded-full bg-[#DDF4E4] px-2.5 py-1 text-[11px] font-bold text-emerald-800">Skor ATS 96%</span>
                    </div>
                </div>

                {{-- Split-Screen Demo Body --}}
                <div class="grid lg:grid-cols-12">
                    {{-- Left Mini Interactive Form --}}
                    <div class="border-b border-neutral-100 bg-white p-6 lg:col-span-5 lg:border-b-0 lg:border-r">
                        <div class="rounded-2xl bg-[#FFF2EB] p-3.5 text-xs text-neutral-700">
                            <span class="font-bold text-[#EA4C2A]">Coba langsung di sini!</span> Ketik nama atau ganti warna aksen untuk melihat live preview bekerja secara instan.
                        </div>

                        <div class="mt-5 space-y-4">
                            <div>
                                <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-neutral-400">Nama Lengkap</label>
                                <input type="text" x-model="demoName" class="w-full rounded-2xl border border-neutral-200 bg-neutral-50 px-3.5 py-2.5 text-sm font-semibold text-[#141414] outline-none transition focus:border-[#EA4C2A] focus:bg-white">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-neutral-400">Posisi / Headline</label>
                                <input type="text" x-model="demoRole" class="w-full rounded-2xl border border-neutral-200 bg-neutral-50 px-3.5 py-2.5 text-sm font-semibold text-[#141414] outline-none transition focus:border-[#EA4C2A] focus:bg-white">
                            </div>
                            <div>
                                <label class="mb-2 block text-[11px] font-bold uppercase tracking-wider text-neutral-400">Warna Aksen</label>
                                <div class="flex items-center gap-2.5">
                                    <template x-for="hex in swatches" :key="hex">
                                        <button type="button" @click="demoAccent = hex"
                                            :style="`background-color: ${hex}`"
                                            :class="demoAccent === hex ? 'ring-2 ring-offset-2 ring-[#141414] scale-110' : 'opacity-80 hover:opacity-100'"
                                            class="h-7 w-7 rounded-full transition"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-neutral-100 pt-5">
                            <span class="text-xs font-medium text-neutral-400">Autosave aktif · A4</span>
                            <a :href="`{{ route('resumes.quick-start') }}?template=${demoTpl}&color=${encodeURIComponent(demoAccent)}`"
                               class="inline-flex items-center gap-1.5 rounded-full bg-[#141414] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#EA4C2A]">
                                Lanjut Edit Penuh &rarr;
                            </a>
                        </div>
                    </div>

                    {{-- Right Live Mini CV Canvas --}}
                    <div class="relative flex flex-col items-center justify-center bg-[#F5F6F8] p-6 pb-16 lg:col-span-7 sm:p-8 sm:pb-16">
                        <div class="w-full max-w-[490px] overflow-hidden rounded-lg bg-white shadow-xl ring-1 ring-black/5 transition-all">
                            {{-- ATS Classic Live Mini --}}
                            <div x-show="demoTpl === 'ats-classic'" class="p-6 text-[10.5px] leading-relaxed">
                                <div class="border-b-2 pb-3" :style="`border-color: ${demoAccent}`">
                                    <div class="text-lg font-extrabold tracking-tight" :style="`color: ${demoAccent}`" x-text="demoName || 'Nama Anda'"></div>
                                    <div class="text-xs font-semibold text-neutral-600" x-text="demoRole || 'Posisi Impian Anda'"></div>
                                    <div class="mt-1 text-[9.5px] text-neutral-400">raka.pratama@email.id · +62 812-3456-7890 · Jakarta Selatan</div>
                                </div>
                                <div class="mt-3.5 space-y-3">
                                    <div>
                                        <div class="border-b border-neutral-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-widest" :style="`color: ${demoAccent}`">Ringkasan Profil</div>
                                        <p class="mt-1 text-neutral-600">{{ \Illuminate\Support\Str::limit($sampleContent['summary'], 185) }}</p>
                                    </div>
                                    <div>
                                        <div class="border-b border-neutral-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-widest" :style="`color: ${demoAccent}`">Pengalaman Kerja</div>
                                        <div class="mt-1.5 flex justify-between font-bold text-[#141414]">
                                            <span>Senior Software Engineer · PT Nusantara FinTech</span>
                                            <span class="font-normal text-neutral-400">2023 – Sekarang</span>
                                        </div>
                                        <ul class="mt-1 list-disc space-y-0.5 pl-4 text-neutral-600">
                                            <li>Memproses 450.000+ transaksi/bulan dengan uptime 99,96%.</li>
                                            <li>Mempercepat dashboard merchant 62% lewat optimasi query & Redis.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            {{-- Modern Minimal Live Mini --}}
                            <div x-show="demoTpl === 'modern-minimal'" x-cloak class="text-[10.5px] leading-relaxed">
                                <div class="h-2 w-full" :style="`background-color: ${demoAccent}`"></div>
                                <div class="p-6">
                                    <div class="flex items-start justify-between border-b border-neutral-100 pb-3">
                                        <div>
                                            <div class="text-lg font-extrabold tracking-tight text-[#141414]" x-text="demoName || 'Nama Anda'"></div>
                                            <div class="text-xs font-bold" :style="`color: ${demoAccent}`" x-text="demoRole || 'Posisi Impian Anda'"></div>
                                        </div>
                                        <div class="text-right text-[9px] text-neutral-400">
                                            <div>raka.pratama@email.id</div>
                                            <div>Jakarta Selatan, ID</div>
                                        </div>
                                    </div>
                                    <div class="mt-3.5 space-y-3">
                                        <div>
                                            <div class="flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-widest" :style="`color: ${demoAccent}`">
                                                <span class="h-1.5 w-1.5 rounded-full" :style="`background-color: ${demoAccent}`"></span>
                                                Pengalaman Kerja
                                            </div>
                                            <div class="mt-1.5 border-l-2 border-neutral-200 pl-3">
                                                <div class="font-bold text-[#141414]">Senior Software Engineer</div>
                                                <div class="text-[9.5px] font-semibold" :style="`color: ${demoAccent}`">PT Nusantara FinTech · 2023 – Sekarang</div>
                                                <p class="mt-1 text-neutral-600">Merancang ulang layanan invoice Laravel yang menangani 450rb+ transaksi bulanan.</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap gap-1.5 pt-1">
                                            <span class="rounded-md bg-neutral-100 px-2 py-0.5 text-[9.5px] font-semibold text-neutral-700">Laravel</span>
                                            <span class="rounded-md bg-neutral-100 px-2 py-0.5 text-[9.5px] font-semibold text-neutral-700">PostgreSQL</span>
                                            <span class="rounded-md bg-neutral-100 px-2 py-0.5 text-[9.5px] font-semibold text-neutral-700">Tailwind CSS</span>
                                            <span class="rounded-md bg-neutral-100 px-2 py-0.5 text-[9.5px] font-semibold text-neutral-700">Docker</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Two-Column Live Mini --}}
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
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]">Redis</span>
                                    </div>
                                </div>
                                <div class="col-span-8 p-5 space-y-3">
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[9.5px] font-extrabold uppercase tracking-wider" :style="`color: ${demoAccent}; border-color: ${demoAccent}`">Ringkasan</div>
                                        <p class="mt-1 text-neutral-600">{{ \Illuminate\Support\Str::limit($sampleContent['summary'], 140) }}</p>
                                    </div>
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[9.5px] font-extrabold uppercase tracking-wider" :style="`color: ${demoAccent}; border-color: ${demoAccent}`">Pengalaman</div>
                                        <div class="mt-1 font-bold text-[#141414]">Senior Software Engineer</div>
                                        <div class="text-[9.5px] font-semibold" :style="`color: ${demoAccent}`">PT Nusantara FinTech</div>
                                        <p class="mt-0.5 text-neutral-600">Optimasi performa query hingga 3x lebih cepat untuk sistem SaaS & pembayaran.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Floating Obsidian Preview Pill --}}
                        <div class="absolute bottom-4 left-1/2 flex -translate-x-1/2 items-center gap-3 rounded-full bg-[#141414] px-4 py-2 text-[11px] font-semibold text-white shadow-xl">
                            <span class="text-neutral-400">Halaman 1 dari 1</span>
                            <span class="h-3.5 w-px bg-white/15"></span>
                            <a :href="`{{ route('resumes.quick-start') }}?template=${demoTpl}&color=${encodeURIComponent(demoAccent)}`" class="font-bold text-[#EA4C2A] hover:underline">
                                Unduh PDF &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2. ROYAL BLUE KPI STATS BAR ================= --}}
<section class="border-y border-neutral-100 bg-white py-12">
    <div class="mx-auto grid max-w-6xl grid-cols-2 gap-8 px-4 text-center sm:px-6 lg:grid-cols-4 lg:px-8">
        <div>
            <div class="text-3xl font-extrabold tracking-tight text-[#3B5BFF] sm:text-4xl">100%</div>
            <div class="mt-1 text-xs font-medium text-neutral-500 sm:text-sm">Teks PDF ramah mesin ATS</div>
        </div>
        <div>
            <div class="text-3xl font-extrabold tracking-tight text-[#3B5BFF] sm:text-4xl">&lt; 5 mnt</div>
            <div class="mt-1 text-xs font-medium text-neutral-500 sm:text-sm">Rata-rata waktu membuat CV</div>
        </div>
        <div>
            <div class="text-3xl font-extrabold tracking-tight text-[#3B5BFF] sm:text-4xl">3 Gaya</div>
            <div class="mt-1 text-xs font-medium text-neutral-500 sm:text-sm">Template pro siap kustom warna</div>
        </div>
        <div>
            <div class="text-3xl font-extrabold tracking-tight text-[#3B5BFF] sm:text-4xl">Gratis</div>
            <div class="mt-1 text-xs font-medium text-neutral-500 sm:text-sm">Export PDF A4 tanpa watermark</div>
        </div>
    </div>
</section>

{{-- ================= 3. LOCALIZED INDONESIAN COMPANY TRUST MARQUEE ================= --}}
<section class="bg-white py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-center text-xs font-bold uppercase tracking-[0.16em] text-neutral-400">
            Format CV yang disukai rekruter di perusahaan terkemuka
        </p>
        <div class="relative mt-6 overflow-hidden">
            <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-20 bg-gradient-to-r from-white to-transparent"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-20 bg-gradient-to-l from-white to-transparent"></div>

            @php
                $brands = ['Telkom Indonesia', 'Gojek', 'Bank Mandiri', 'Tokopedia', 'Pertamina', 'Traveloka', 'Indofood', 'Unilever', 'Shopee', 'BCA', 'Grab', 'Bukalapak'];
            @endphp
            <div class="animate-marquee items-center gap-12 text-lg font-extrabold tracking-tight text-neutral-300 select-none">
                @foreach (array_merge($brands, $brands) as $brand)
                    <span class="whitespace-nowrap transition hover:text-neutral-500">{{ $brand }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ================= 4. 4-STEP INTERACTIVE SHOWCASE ================= --}}
<section id="cara-kerja" class="bg-white py-20 sm:py-24">
    <div x-data="{ step: 1 }" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-[#141414] sm:text-4xl">
                4 langkah mudah untuk CV yang menonjol
            </h2>
            <p class="mt-3 text-sm text-neutral-500 sm:text-base">
                Klik setiap langkah untuk melihat bagaimana CV Kita membantu dari nol sampai siap kirim ke HRD.
            </p>
        </div>

        <div class="mt-12 grid items-center gap-8 lg:grid-cols-12">
            {{-- Left 4 Clickable Step Cards --}}
            <div class="space-y-3 lg:col-span-5">
                @php
                    $steps = [
                        ['num' => 1, 'title' => 'Pilih template & warna aksen', 'desc' => 'Mulai dari ATS Classic, Modern Minimal, atau Two-Column Pro. Ganti kapan saja tanpa mengetik ulang.'],
                        ['num' => 2, 'title' => 'Isi pengalaman dengan live preview', 'desc' => 'Form terstruktur dengan tips penulisan kontekstual — setiap ketikan langsung muncul di kertas A4.'],
                        ['num' => 3, 'title' => 'Pantau skor kesiapan ATS otomatis', 'desc' => 'Cek kelengkapan ringkasan, poin pencapaian terukur, keahlian, dan kontak secara real-time.'],
                        ['num' => 4, 'title' => 'Unduh PDF tajam atau bagikan link', 'desc' => 'Export A4 pixel-perfect via Chromium atau aktifkan tautan publik /cv/nama-kamu dalam 1 klik.'],
                    ];
                @endphp

                @foreach ($steps as $s)
                    <button
                        type="button"
                        @click="step = {{ $s['num'] }}"
                        :class="step === {{ $s['num'] }} ? 'bg-[#141414] text-white shadow-xl' : 'bg-[#F5F6F8] text-[#141414] hover:bg-neutral-200/70'"
                        class="w-full rounded-2xl p-5 text-left transition"
                    >
                        <div class="flex items-center gap-3">
                            <span
                                :class="step === {{ $s['num'] }} ? 'bg-[#EA4C2A] text-white' : 'bg-white text-[#141414]'"
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-extrabold"
                            >{{ $s['num'] }}</span>
                            <h3 class="text-sm font-extrabold sm:text-base">{{ $s['title'] }}</h3>
                        </div>
                        <p :class="step === {{ $s['num'] }} ? 'text-neutral-300' : 'text-neutral-500'" class="mt-2 pl-10 text-xs leading-relaxed sm:text-sm">
                            {{ $s['desc'] }}
                        </p>
                    </button>
                @endforeach
            </div>

            {{-- Right Blush-Peach Interactive Stage --}}
            <div class="lg:col-span-7">
                <div class="flex min-h-[380px] flex-col justify-center rounded-3xl bg-[#FCE9E4] p-6 sm:p-10">
                    {{-- Step 1 Preview --}}
                    <div x-show="step === 1" x-transition.opacity class="rounded-2xl bg-white p-6 shadow-xl">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Langkah 1 · Pilih Gaya</span>
                            <span class="rounded-full bg-[#FCE9E4] px-2.5 py-1 text-[11px] font-bold text-[#EA4C2A]">1 Klik Ganti</span>
                        </div>
                        <div class="mt-4 grid grid-cols-3 gap-3">
                            <div class="rounded-xl border-2 border-[#EA4C2A] bg-[#FFF2EB]/50 p-3 text-center">
                                <div class="mx-auto mb-2 h-16 w-12 rounded bg-white p-1.5 shadow-xs ring-1 ring-neutral-200 space-y-1">
                                    <div class="h-1.5 w-8 rounded bg-neutral-800"></div>
                                    <div class="h-1 w-full rounded bg-neutral-200"></div>
                                    <div class="h-1 w-5/6 rounded bg-neutral-200"></div>
                                </div>
                                <div class="text-xs font-extrabold text-[#141414]">ATS Classic</div>
                            </div>
                            <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-3 text-center">
                                <div class="mx-auto mb-2 h-16 w-12 overflow-hidden rounded bg-white shadow-xs ring-1 ring-neutral-200">
                                    <div class="h-1.5 w-full bg-[#3B5BFF]"></div>
                                    <div class="p-1.5 space-y-1">
                                        <div class="h-1.5 w-7 rounded bg-neutral-800"></div>
                                        <div class="h-1 w-full rounded bg-neutral-200"></div>
                                    </div>
                                </div>
                                <div class="text-xs font-bold text-neutral-600">Modern</div>
                            </div>
                            <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-3 text-center">
                                <div class="mx-auto mb-2 grid h-16 w-12 grid-cols-12 overflow-hidden rounded bg-white shadow-xs ring-1 ring-neutral-200">
                                    <div class="col-span-4 bg-[#0F766E]"></div>
                                    <div class="col-span-8 p-1 space-y-1">
                                        <div class="h-1 w-full rounded bg-neutral-200"></div>
                                        <div class="h-1 w-4/5 rounded bg-neutral-200"></div>
                                    </div>
                                </div>
                                <div class="text-xs font-bold text-neutral-600">Two-Column</div>
                            </div>
                        </div>
                    </div>

                    {{-- Step 2 Preview --}}
                    <div x-show="step === 2" x-cloak x-transition.opacity class="rounded-2xl bg-white p-6 shadow-xl space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Langkah 2 · Tips Kontekstual</span>
                            <span class="rounded-full bg-[#DCE3FF] px-2.5 py-1 text-[11px] font-bold text-[#3B5BFF]">Contoh Poin Kuat</span>
                        </div>
                        <div class="rounded-xl bg-neutral-50 p-3.5 text-xs text-neutral-400 line-through">
                            Membuat API dan merawat database perusahaan setiap hari.
                        </div>
                        <div class="rounded-xl border border-[#EA4C2A]/30 bg-[#FFF2EB] p-4 text-xs leading-relaxed text-[#141414]">
                            <span class="font-extrabold text-[#EA4C2A]">Lebih berdampak:</span> Merancang layanan API Laravel & optimasi indeks PostgreSQL untuk 450.000+ transaksi/bulan dengan penurunan waktu muat <strong>62%</strong>.
                        </div>
                    </div>

                    {{-- Step 3 Preview --}}
                    <div x-show="step === 3" x-cloak x-transition.opacity class="rounded-2xl bg-white p-6 shadow-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Langkah 3 · Skor Kesiapan ATS</div>
                                <div class="mt-1 text-2xl font-extrabold text-[#3B5BFF]">96 / 100 · Sangat Siap</div>
                            </div>
                            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#DDF4E4] text-base font-extrabold text-emerald-800">96%</span>
                        </div>
                        <div class="mt-4 space-y-2 text-xs font-semibold text-neutral-700">
                            <div class="flex items-center gap-2"><span class="text-emerald-600">✓</span> Kontak lengkap (Email, Telepon, LinkedIn)</div>
                            <div class="flex items-center gap-2"><span class="text-emerald-600">✓</span> Ringkasan profil padat & relevan (280 karakter)</div>
                            <div class="flex items-center gap-2"><span class="text-emerald-600">✓</span> Poin pengalaman mengandung angka terukur</div>
                            <div class="flex items-center gap-2"><span class="text-emerald-600">✓</span> Keahlian terstruktur per kategori</div>
                        </div>
                    </div>

                    {{-- Step 4 Preview --}}
                    <div x-show="step === 4" x-cloak x-transition.opacity class="rounded-2xl bg-white p-6 shadow-xl space-y-4">
                        <div class="text-xs font-extrabold uppercase tracking-wider text-neutral-400">Langkah 4 · Export & Bagikan</div>
                        <div class="flex items-center justify-between rounded-2xl bg-[#141414] p-4 text-white">
                            <div>
                                <div class="text-sm font-extrabold">CV-Raka-Pratama.pdf</div>
                                <div class="text-[11px] text-neutral-400">A4 Portrait · 66 KB · Teks ATS Terbaca</div>
                            </div>
                            <span class="rounded-full bg-[#EA4C2A] px-4 py-1.5 text-xs font-bold">Siap Unduh</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-neutral-200 bg-neutral-50 px-4 py-3 text-xs">
                            <span class="font-mono font-semibold text-neutral-700">/cv/raka-pratama</span>
                            <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="font-bold text-[#EA4C2A] hover:underline">Lihat Live &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 5. DEEP OBSIDIAN DARK TEMPLATE SHOWCASE ================= --}}
<section class="bg-[#141414] py-20 text-white sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-[#FFE875]">
                    Desain Terkurasi
                </span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    Pilih dari template terbaik kami
                </h2>
                <p class="mt-2 max-w-xl text-sm text-neutral-400 sm:text-base">
                    Coba klik titik warna di bawah setiap template untuk melihat pratinjau aksen langsung sebelum masuk ke editor.
                </p>
            </div>
            <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#EA4C2A] hover:underline">
                Lihat semua template &rarr;
            </a>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-3">
            @foreach ($templates as $tpl)
                <div
                    x-data="{
                        accent: '{{ $tpl->default_accent }}',
                        swatches: ['{{ $tpl->default_accent }}', '#EA4C2A', '#3B5BFF', '#0F766E', '#7C3AED', '#111827']
                    }"
                    class="flex flex-col rounded-3xl bg-white/[0.04] p-5 ring-1 ring-white/10 transition hover:bg-white/[0.07]"
                >
                    {{-- Metadata Header above Sheet --}}
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-extrabold text-white">{{ $tpl->name }}</h3>
                                @if ($tpl->badge)
                                    <span class="rounded-full bg-[#EA4C2A] px-2.5 py-0.5 text-[10px] font-bold text-white">{{ $tpl->badge }}</span>
                                @endif
                            </div>
                            <p class="mt-0.5 text-xs text-neutral-400">{{ $tpl->category }} · Format A4 · Gratis</p>
                        </div>
                    </div>

                    {{-- Crisp White Mini A4 Sheet --}}
                    <div class="relative flex aspect-[1/1.32] w-full items-stretch overflow-hidden rounded-xl bg-white text-[#141414] shadow-2xl">
                        @if ($tpl->slug === 'ats-classic')
                            <div class="w-full p-5 text-[9.5px] leading-relaxed">
                                <div class="border-b-2 pb-2.5" :style="`border-color: ${accent}`">
                                    <div class="text-sm font-extrabold" :style="`color: ${accent}`">Raka Pratama</div>
                                    <div class="text-[10px] font-semibold text-neutral-500">Senior Full-Stack Engineer</div>
                                    <div class="mt-1 text-[8px] text-neutral-400">raka@email.id | +62 812-3456-7890 | Jakarta</div>
                                </div>
                                <div class="mt-3 space-y-2.5">
                                    <div>
                                        <div class="border-b border-neutral-200 pb-0.5 text-[8.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Ringkasan Profil</div>
                                        <p class="mt-1 text-neutral-600">Engineer berpengalaman 6+ tahun membangun aplikasi SaaS Laravel & sistem pembayaran berskala tinggi.</p>
                                    </div>
                                    <div>
                                        <div class="border-b border-neutral-200 pb-0.5 text-[8.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                        <div class="mt-1 font-bold">Senior Software Engineer</div>
                                        <div class="text-[8.5px] text-neutral-500">PT Nusantara FinTech · 2023 – Sekarang</div>
                                        <ul class="mt-1 list-disc space-y-0.5 pl-3.5 text-neutral-600">
                                            <li>Memproses 450rb+ transaksi/bulan (uptime 99,96%).</li>
                                            <li>Optimasi query & Redis memangkas load time 62%.</li>
                                        </ul>
                                    </div>
                                    <div>
                                        <div class="border-b border-neutral-200 pb-0.5 text-[8.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Keahlian</div>
                                        <p class="mt-1 text-neutral-600"><strong>Backend:</strong> PHP 8, Laravel, PostgreSQL, Redis, Docker</p>
                                    </div>
                                </div>
                            </div>
                        @elseif ($tpl->slug === 'modern-minimal')
                            <div class="w-full text-[9.5px] leading-relaxed">
                                <div class="h-2 w-full" :style="`background-color: ${accent}`"></div>
                                <div class="p-5">
                                    <div class="flex items-start justify-between border-b border-neutral-100 pb-2.5">
                                        <div>
                                            <div class="text-sm font-extrabold text-[#141414]">Raka Pratama</div>
                                            <div class="text-[10px] font-bold" :style="`color: ${accent}`">Senior Full-Stack Engineer</div>
                                        </div>
                                        <div class="text-right text-[8px] text-neutral-400">
                                            <div>raka@email.id</div>
                                            <div>Jakarta, ID</div>
                                        </div>
                                    </div>
                                    <div class="mt-3 space-y-2.5">
                                        <div>
                                            <div class="flex items-center gap-1 text-[8.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">
                                                <span class="h-1.5 w-1.5 rounded-full" :style="`background-color: ${accent}`"></span> Pengalaman
                                            </div>
                                            <div class="mt-1 border-l-2 border-neutral-200 pl-2.5">
                                                <div class="font-bold">Senior Software Engineer</div>
                                                <div class="text-[8.5px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                                <p class="mt-0.5 text-neutral-600">Membangun layanan invoice otomatis dengan performa 3x lebih cepat.</p>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-1 text-[8.5px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">
                                                <span class="h-1.5 w-1.5 rounded-full" :style="`background-color: ${accent}`"></span> Keahlian
                                            </div>
                                            <div class="mt-1.5 flex flex-wrap gap-1">
                                                <span class="rounded bg-neutral-100 px-1.5 py-0.5 text-[8px] font-semibold">Laravel</span>
                                                <span class="rounded bg-neutral-100 px-1.5 py-0.5 text-[8px] font-semibold">Tailwind</span>
                                                <span class="rounded bg-neutral-100 px-1.5 py-0.5 text-[8px] font-semibold">PostgreSQL</span>
                                                <span class="rounded bg-neutral-100 px-1.5 py-0.5 text-[8px] font-semibold">Docker</span>
                                            </div>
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
                                        <p class="mt-1 text-neutral-600">Full-Stack Engineer berpengalaman membangun aplikasi skala produksi.</p>
                                    </div>
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                        <div class="mt-1 font-bold">Senior Software Engineer</div>
                                        <div class="text-[8px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                        <p class="mt-0.5 text-neutral-600">Menangani 450rb+ transaksi bulanan dengan uptime 99,96%.</p>
                                    </div>
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pendidikan</div>
                                        <div class="mt-1 font-bold">ITB — Teknik Informatika</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Interactive Color Swatches + Use Button --}}
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-white scale-110' : 'opacity-70 hover:opacity-100'"
                                    class="h-5 w-5 rounded-md border border-white/20 transition"
                                    title="Ubah warna aksen"></button>
                            </template>
                        </div>
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}`"
                           class="inline-flex items-center gap-1 rounded-full bg-[#EA4C2A] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#D63E1E]">
                            Pakai &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 6. ASYMMETRIC 2+3 BENTO FEATURES GRID ================= --}}
<section class="bg-[#F5F6F8] py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-[#141414] sm:text-4xl">
                Semua yang Anda butuhkan untuk melamar dengan percaya diri
            </h2>
            <p class="mt-3 text-sm text-neutral-500 sm:text-base">
                Dirancang dengan fitur praktis yang langsung terasa manfaatnya saat membuat CV.
            </p>
        </div>

        {{-- Top Asymmetric Row (7 + 5) --}}
        <div class="mt-12 grid gap-6 lg:grid-cols-12">
            <div class="flex flex-col justify-between rounded-3xl bg-white p-8 shadow-xs ring-1 ring-black/5 lg:col-span-7">
                <div>
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FCE9E4] text-[#EA4C2A]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="mt-5 text-xl font-extrabold text-[#141414]">Render PDF A4 Identik via Chromium</h3>
                    <p class="mt-2 max-w-lg text-sm leading-relaxed text-neutral-500">
                        Bukan screenshot buram — setiap PDF dirender langsung menggunakan mesin Chromium headless sehingga tipografi tajam, warna aksen presisi, dan seluruh teks 100% terbaca oleh sistem ATS perusahaan.
                    </p>
                </div>
                <div class="mt-6">
                    <a href="{{ route('public.resume.pdf', 'raka-pratama') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#EA4C2A] hover:underline">
                        Unduh contoh hasil PDF &rarr;
                    </a>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-3xl bg-white p-8 shadow-xs ring-1 ring-black/5 lg:col-span-5">
                <div>
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#DCE3FF] text-[#3B5BFF]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="mt-5 text-xl font-extrabold text-[#141414]">Live ATS Readiness Checker</h3>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                        Skor real-time 0–100% di dalam editor yang langsung memberi tahu bagian mana yang masih perlu dilengkapi agar CV-mu maksimal.
                    </p>
                </div>
                <div class="mt-6 flex items-center gap-2">
                    <span class="rounded-full bg-[#DDF4E4] px-3 py-1 text-xs font-bold text-emerald-800">Checklist Otomatis</span>
                    <span class="rounded-full bg-neutral-100 px-3 py-1 text-xs font-semibold text-neutral-600">Real-Time</span>
                </div>
            </div>
        </div>

        {{-- Bottom 3-Column Row --}}
        <div class="mt-6 grid gap-6 md:grid-cols-3">
            <div class="rounded-3xl bg-white p-7 shadow-xs ring-1 ring-black/5">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-[#FFE875] text-[#141414]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </div>
                <h3 class="mt-5 text-lg font-extrabold text-[#141414]">Drag & Drop Urutan Bagian</h3>
                <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                    Geser posisi Pengalaman, Pendidikan, Proyek, atau Keahlian sesuai prioritas lamaran, plus ganti label ID / EN instan.
                </p>
            </div>

            <div class="rounded-3xl bg-white p-7 shadow-xs ring-1 ring-black/5">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-[#DDF4E4] text-emerald-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                </div>
                <h3 class="mt-5 text-lg font-extrabold text-[#141414]">Link Publik & Backup JSON</h3>
                <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                    Bagikan profil CV langsung lewat tautan /cv/nama-kamu atau simpan file cadangan JSON di komputermu.
                </p>
            </div>

            <div class="rounded-3xl bg-white p-7 shadow-xs ring-1 ring-black/5">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-[#FCE9E4] text-[#EA4C2A]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
                </div>
                <h3 class="mt-5 text-lg font-extrabold text-[#141414]">Banyak Versi untuk Tiap Posisi</h3>
                <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                    Duplikasi CV dalam 1 klik dari dashboard untuk menyesuaikan kata kunci tiap lowongan tanpa merusak versi asli.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ================= 7. TESTIMONIALS ================= --}}
<section class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-emerald-600">
                    <span>★★★★★</span>
                    <span class="text-neutral-500">4,9 dari 5 oleh para pencari kerja</span>
                </div>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-[#141414]">Cerita pengguna CV Kita</h2>
            </div>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @php
                $testimonials = [
                    ['quote' => 'Akhirnya nemu pembuat CV yang rapi banget tanpa ribet geser-geser margin di Word. Hasil PDF ATS Classic-nya langsung dipakai melamar dan tembus interview user!', 'name' => 'Dimas Nugroho', 'role' => 'Backend Engineer · Jakarta', 'initials' => 'DN', 'bg' => '#FCE9E4', 'fg' => '#EA4C2A'],
                    ['quote' => 'Fitur ganti template dan warna aksennya mulus banget. Saya bikin 2 versi: Bahasa Indonesia buat BUMN dan Bahasa Inggris buat startup remote.', 'name' => 'Nadia Kusuma', 'role' => 'Product Designer · Bandung', 'initials' => 'NK', 'bg' => '#DCE3FF', 'fg' => '#3B5BFF'],
                    ['quote' => 'Skor ATS dan tips poin pencapaiannya membantu banget buat fresh graduate. Tautan publik /cv/nama-saya juga langsung saya taruh di bio LinkedIn.', 'name' => 'Fajar Hidayat', 'role' => 'Data Analyst · Surabaya', 'initials' => 'FH', 'bg' => '#DDF4E4', 'fg' => '#047857'],
                ];
            @endphp

            @foreach ($testimonials as $t)
                <div class="flex flex-col justify-between rounded-3xl bg-[#F5F6F8] p-7">
                    <div>
                        <div class="text-sm text-emerald-500">★★★★★</div>
                        <p class="mt-4 text-sm leading-relaxed text-neutral-700">"{{ $t['quote'] }}"</p>
                    </div>
                    <div class="mt-6 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full text-xs font-extrabold" style="background-color: {{ $t['bg'] }}; color: {{ $t['fg'] }}">{{ $t['initials'] }}</span>
                        <div>
                            <div class="text-sm font-bold text-[#141414]">{{ $t['name'] }}</div>
                            <div class="text-xs text-neutral-500">{{ $t['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 8. MINIMALIST HAIRLINE FAQ ACCORDION ================= --}}
<section id="faq" class="bg-white py-16 sm:py-24">
    <div x-data="{ openFaq: 0 }" class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-[#141414] sm:text-4xl">Pertanyaan yang sering diajukan</h2>
        </div>

        @php
            $faqs = [
                ['q' => 'Apakah saya bisa langsung membuat CV tanpa daftar akun dulu?', 'a' => 'Bisa! Klik tombol "Buat CV saya" dan kamu langsung masuk ke live editor. Jika nanti kamu mendaftar atau masuk, seluruh CV yang baru kamu buat otomatis tersimpan ke akunmu.'],
                ['q' => 'Apakah hasil PDF dari CV Kita ramah sistem ATS?', 'a' => 'Ya. Semua PDF dirender langsung menjadi dokumen teks vektor A4 menggunakan Chromium (bukan gambar hasil screenshot), sehingga sistem ATS dapat membaca nama, pengalaman, pendidikan, dan kata kunci keahlian dengan akurat.'],
                ['q' => 'Bisakah saya mengganti template setelah selesai mengisi data?', 'a' => 'Tentu saja. Semua template memakai satu struktur data yang sama, jadi kamu bisa berpindah dari ATS Classic ke Modern Minimal atau Two-Column Pro hanya dalam 1 klik tanpa kehilangan teks apa pun.'],
                ['q' => 'Apakah saya bisa membuat CV dalam Bahasa Inggris dan Bahasa Indonesia?', 'a' => 'Ya. Di tab Desain pada editor, kamu dapat mengganti bahasa label bagian CV antara Bahasa Indonesia dan English secara instan.'],
            ];
        @endphp

        <div class="mt-10 divide-y divide-neutral-200 border-y border-neutral-200">
            @foreach ($faqs as $idx => $faq)
                <div>
                    <button type="button" @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                        class="flex w-full items-center justify-between gap-4 py-5 text-left">
                        <span class="text-base font-bold text-[#141414]">{{ $faq['q'] }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-neutral-100 text-lg font-bold text-[#141414] transition"
                              x-text="openFaq === {{ $idx }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" x-cloak class="pb-5 pr-8 text-sm leading-relaxed text-neutral-600">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 9. DARK OBSIDIAN PRE-FOOTER CTA BAND ================= --}}
<section class="bg-white px-4 pb-16 sm:px-6 lg:px-8">
    <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-[#141414] px-6 py-16 text-center text-white sm:px-12 sm:py-20">
        {{-- Floating Pastel Geometric Accents --}}
        <div class="pointer-events-none absolute -left-10 -top-10 h-36 w-36 rounded-full bg-[#FFE875]"></div>
        <div class="pointer-events-none absolute -bottom-12 -right-8 h-44 w-44 rounded-full bg-[#DCE3FF]"></div>
        <div class="pointer-events-none absolute right-16 top-8 hidden h-10 w-24 rounded-full bg-[#FCE9E4] sm:block"></div>

        <div class="relative mx-auto max-w-2xl">
            <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                Siap melamar pekerjaan impian Anda hari ini?
            </h2>
            <p class="mt-4 text-sm text-neutral-300 sm:text-base">
                Buat CV profesional yang rapi, modern, dan lolos ATS dalam kurang dari 5 menit — langsung dari browser.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-full bg-[#EA4C2A] px-8 py-4 text-sm font-bold text-white shadow-xl shadow-[#EA4C2A]/30 transition hover:bg-[#D63E1E]">
                    Buat CV saya sekarang &rarr;
                </a>
                <a href="{{ route('templates.index') }}" class="rounded-full bg-white/10 px-7 py-4 text-sm font-bold text-white transition hover:bg-white/20">
                    Lihat Template
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
