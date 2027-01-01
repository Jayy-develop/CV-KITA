@extends('layouts.app')

@section('title', 'Galeri Template CV — CV Kita')

@section('content')
<div x-data="{ query: '' }" class="bg-[#F5F6F8] pb-20">
    {{-- Header Band --}}
    <div class="bg-white pb-16 pt-12 border-b border-neutral-100">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <span class="inline-flex items-center rounded-full bg-[#FCE9E4] px-3.5 py-1 text-xs font-bold text-[#EA4C2A]">
                Koleksi Template Terkurasi
            </span>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-[#141414] sm:text-5xl">
                Temukan template CV terbaik untuk karier Anda
            </h1>
            <p class="mx-auto mt-3 max-w-2xl text-sm text-neutral-500 sm:text-base">
                Pilih desain yang cocok dengan industri Anda, coba variasi warna aksen langsung di kartu, lalu mulai edit tanpa harus daftar terlebih dahulu.
            </p>
        </div>
    </div>

    {{-- Elevated Floating Filter & Search Pill Card (CVMaker style) --}}
    <div class="mx-auto -mt-8 max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-stretch justify-between gap-3 rounded-3xl bg-white p-3.5 shadow-xl shadow-black/5 ring-1 ring-black/5 md:flex-row md:items-center">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($categories as $cat)
                    <a href="{{ route('templates.index', $cat === 'Semua' ? [] : ['category' => $cat]) }}"
                        class="rounded-full px-4 py-2 text-xs font-bold transition {{ $activeCategory === $cat ? 'bg-[#141414] text-white' : 'bg-neutral-100 text-neutral-600 hover:bg-neutral-200' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <div class="relative md:w-64">
                <input type="text" x-model="query" placeholder="Cari template..."
                    class="w-full rounded-full border border-neutral-200 bg-neutral-50 py-2 pl-9 pr-4 text-xs font-medium text-[#141414] outline-none focus:border-[#EA4C2A] focus:bg-white">
                <svg class="pointer-events-none absolute left-3 top-2.5 h-3.5 w-3.5 text-neutral-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Template Cards --}}
    <div class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 md:grid-cols-3">
            @foreach ($templates as $tpl)
                <div
                    x-data="{
                        accent: '{{ $tpl->default_accent }}',
                        nameLower: '{{ strtolower($tpl->name.' '.$tpl->category.' '.$tpl->description) }}',
                        swatches: ['{{ $tpl->default_accent }}', '#EA4C2A', '#3B5BFF', '#0F766E', '#7C3AED', '#111827']
                    }"
                    x-show="!query.trim() || nameLower.includes(query.toLowerCase())"
                    class="flex flex-col overflow-hidden rounded-3xl bg-white p-5 shadow-xs ring-1 ring-black/5 transition hover:-translate-y-1 hover:shadow-2xl"
                >
                    {{-- Header Meta --}}
                    <div class="mb-3.5 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-lg font-extrabold text-[#141414]">{{ $tpl->name }}</h2>
                                @if ($tpl->badge)
                                    <span class="rounded-full bg-[#EA4C2A] px-2.5 py-0.5 text-[10px] font-bold text-white">{{ $tpl->badge }}</span>
                                @endif
                            </div>
                            <p class="text-xs font-medium text-neutral-400">{{ $tpl->category }} · Ramah ATS · A4</p>
                        </div>
                    </div>

                    {{-- Preview Stage --}}
                    <div class="relative flex aspect-[1/1.28] items-stretch overflow-hidden rounded-2xl bg-[#F5F6F8] p-4">
                        <div class="flex w-full overflow-hidden rounded-lg bg-white shadow-lg ring-1 ring-black/5">
                            @if ($tpl->slug === 'ats-classic')
                                <div class="w-full p-4 text-[9px] leading-relaxed">
                                    <div class="border-b-2 pb-2" :style="`border-color: ${accent}`">
                                        <div class="text-xs font-extrabold" :style="`color: ${accent}`">Raka Pratama</div>
                                        <div class="text-[9px] font-semibold text-neutral-500">Senior Full-Stack Engineer</div>
                                        <div class="mt-0.5 text-[7.5px] text-neutral-400">raka@email.id | +62 812-3456-7890</div>
                                    </div>
                                    <div class="mt-2.5 space-y-2">
                                        <div>
                                            <div class="border-b border-neutral-200 pb-0.5 text-[8px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Ringkasan</div>
                                            <p class="mt-1 text-neutral-600">Full-Stack Engineer berpengalaman 6+ tahun membangun produk SaaS Laravel & cloud.</p>
                                        </div>
                                        <div>
                                            <div class="border-b border-neutral-200 pb-0.5 text-[8px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                            <div class="mt-1 font-bold">Senior Software Engineer</div>
                                            <div class="text-[8px] text-neutral-500">PT Nusantara FinTech · 2023 – Sekarang</div>
                                            <ul class="mt-1 list-disc space-y-0.5 pl-3 text-neutral-600">
                                                <li>Menangani 450.000+ transaksi bulanan.</li>
                                                <li>Mempercepat dashboard merchant 62%.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($tpl->slug === 'modern-minimal')
                                <div class="w-full text-[9px] leading-relaxed">
                                    <div class="h-1.5 w-full" :style="`background-color: ${accent}`"></div>
                                    <div class="p-4">
                                        <div class="flex items-start justify-between border-b border-neutral-100 pb-2">
                                            <div>
                                                <div class="text-xs font-extrabold text-[#141414]">Raka Pratama</div>
                                                <div class="text-[9px] font-bold" :style="`color: ${accent}`">Senior Full-Stack Engineer</div>
                                            </div>
                                            <div class="text-right text-[7.5px] text-neutral-400">Jakarta, ID</div>
                                        </div>
                                        <div class="mt-2.5 space-y-2.5">
                                            <div class="border-l-2 border-neutral-200 pl-2">
                                                <div class="font-bold">Senior Software Engineer</div>
                                                <div class="text-[8px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                                <p class="mt-0.5 text-neutral-600">Optimasi layanan invoice & rekonsiliasi real-time berbasis Laravel.</p>
                                            </div>
                                            <div class="flex flex-wrap gap-1">
                                                <span class="rounded bg-neutral-100 px-1.5 py-0.5 text-[7.5px] font-semibold">Laravel</span>
                                                <span class="rounded bg-neutral-100 px-1.5 py-0.5 text-[7.5px] font-semibold">PostgreSQL</span>
                                                <span class="rounded bg-neutral-100 px-1.5 py-0.5 text-[7.5px] font-semibold">Docker</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="grid w-full grid-cols-12 text-[8.5px] leading-relaxed">
                                    <div class="col-span-4 p-3 text-white" :style="`background-color: ${accent}`">
                                        <div class="mx-auto mb-2 h-8 w-8 rounded-full bg-white/25"></div>
                                        <div class="text-[10.5px] font-extrabold leading-tight">Raka Pratama</div>
                                        <div class="text-[7.5px] text-white/80">Full-Stack Dev</div>
                                        <div class="mt-3 flex flex-wrap gap-1">
                                            <span class="rounded bg-white/15 px-1 py-0.5 text-[7px]">PHP 8</span>
                                            <span class="rounded bg-white/15 px-1 py-0.5 text-[7px]">Laravel</span>
                                            <span class="rounded bg-white/15 px-1 py-0.5 text-[7px]">Redis</span>
                                        </div>
                                    </div>
                                    <div class="col-span-8 p-3.5 space-y-2">
                                        <div>
                                            <div class="border-b-2 pb-0.5 text-[8px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Ringkasan</div>
                                            <p class="mt-1 text-neutral-600">Engineer berpengalaman membangun sistem web & pembayaran skala tinggi.</p>
                                        </div>
                                        <div>
                                            <div class="border-b-2 pb-0.5 text-[8px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                            <div class="mt-1 font-bold">Senior Software Engineer</div>
                                            <div class="text-[7.5px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Swatches Row --}}
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-[11px] font-bold text-neutral-400">Warna:</span>
                        <div class="flex items-center gap-1.5">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-offset-2 ring-[#141414] scale-110' : 'opacity-75 hover:opacity-100'"
                                    class="h-5 w-5 rounded-md transition"></button>
                            </template>
                        </div>
                    </div>

                    <p class="mt-3 flex-1 text-xs leading-relaxed text-neutral-500">{{ $tpl->description }}</p>

                    <div class="mt-5 grid grid-cols-2 gap-2.5">
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}`"
                            class="inline-flex items-center justify-center rounded-full bg-[#EA4C2A] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#D63E1E]">
                            Pakai Contoh
                        </a>
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}&blank=1`"
                            class="inline-flex items-center justify-center rounded-full bg-neutral-100 px-4 py-2.5 text-xs font-bold text-[#141414] transition hover:bg-neutral-200">
                            Mulai Kosong
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
