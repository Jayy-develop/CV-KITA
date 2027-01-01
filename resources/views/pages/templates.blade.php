@extends('layouts.app')

@section('title', 'Studio Template CV — CV Kita')

@section('content')
<div x-data="{ query: '' }" class="bg-[#FAFAF7] pb-20">
    {{-- Header Band --}}
    <div class="border-b border-[#E6E2D8] bg-white pb-14 pt-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="inline-flex items-center rounded-lg bg-[#E6F4F1] px-3 py-1 text-xs font-bold text-[#0F766E]">
                Studio Template · Format A4
            </span>
            <h1 class="font-display mt-3 max-w-2xl text-3xl font-bold tracking-tight text-[#0B2B26] sm:text-5xl">
                Pilih gaya kertas untuk <em class="text-[#0D9488]">perjalanan kariermu</em>
            </h1>
            <p class="mt-3 max-w-2xl text-sm text-[#0B2B26]/65 sm:text-base">
                Coba variasi warna aksen langsung pada pratinjau kartu, lalu buka di editor penuh tanpa perlu daftar terlebih dahulu.
            </p>

            {{-- Filter & Search Bar --}}
            <div class="mt-8 flex flex-col items-stretch justify-between gap-3 rounded-2xl border border-[#E6E2D8] bg-[#FAFAF7] p-3 md:flex-row md:items-center">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($categories as $cat)
                        <a href="{{ route('templates.index', $cat === 'Semua' ? [] : ['category' => $cat]) }}"
                            class="rounded-xl px-4 py-2 text-xs font-bold transition {{ $activeCategory === $cat ? 'bg-[#0B2B26] text-white' : 'border border-[#E6E2D8] bg-white text-[#0B2B26]/70 hover:bg-[#F3EFE6]' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                <div class="relative md:w-64">
                    <input type="text" x-model="query" placeholder="Cari gaya template..."
                        class="w-full rounded-xl border border-[#E6E2D8] bg-white py-2 pl-9 pr-4 text-xs font-medium text-[#0B2B26] outline-none focus:border-[#0D9488]">
                    <svg class="pointer-events-none absolute left-3 top-2.5 h-3.5 w-3.5 text-[#0B2B26]/40" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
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
                        swatches: ['#0B2B26', '#0D9488', '#1E3A8A', '#B45309', '#6D28D9', '#111827']
                    }"
                    x-show="!query.trim() || nameLower.includes(query.toLowerCase())"
                    class="flex flex-col overflow-hidden rounded-2xl border border-[#E6E2D8] bg-white p-5 shadow-xs transition hover:-translate-y-1 hover:border-[#0D9488]/60 hover:shadow-xl hover:shadow-[#0B2B26]/5"
                >
                    <div class="mb-3.5 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="font-display text-xl font-bold text-[#0B2B26]">{{ $tpl->name }}</h2>
                                @if ($tpl->badge)
                                    <span class="rounded-md bg-[#E6F4F1] px-2 py-0.5 text-[10px] font-bold text-[#0F766E]">{{ $tpl->badge }}</span>
                                @endif
                            </div>
                            <p class="text-xs font-medium text-[#0B2B26]/50">{{ $tpl->category }} · Ramah ATS · A4</p>
                        </div>
                    </div>

                    {{-- Preview Stage --}}
                    <div class="paper-grid-bg relative flex aspect-[1/1.28] items-stretch overflow-hidden rounded-xl border border-[#E6E2D8] p-4">
                        <div class="flex w-full overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-[#0B2B26]/10">
                            @if ($tpl->slug === 'ats-classic')
                                <div class="w-full p-4 text-[9px] leading-relaxed">
                                    <div class="border-b-2 pb-2" :style="`border-color: ${accent}`">
                                        <div class="text-xs font-extrabold" :style="`color: ${accent}`">Raka Pratama</div>
                                        <div class="text-[9px] font-semibold text-slate-500">Senior Full-Stack Engineer</div>
                                        <div class="mt-0.5 text-[7.5px] text-slate-400">raka@email.id | +62 812-3456-7890</div>
                                    </div>
                                    <div class="mt-2.5 space-y-2">
                                        <div>
                                            <div class="border-b border-slate-200 pb-0.5 text-[8px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Ringkasan</div>
                                            <p class="mt-1 text-slate-600">Full-Stack Engineer berpengalaman 6+ tahun membangun produk SaaS Laravel & cloud.</p>
                                        </div>
                                        <div>
                                            <div class="border-b border-slate-200 pb-0.5 text-[8px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                            <div class="mt-1 font-bold">Senior Software Engineer</div>
                                            <div class="text-[8px] text-slate-500">PT Nusantara FinTech · 2023 – Sekarang</div>
                                            <ul class="mt-1 list-disc space-y-0.5 pl-3 text-slate-600">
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
                                        <div class="flex items-start justify-between border-b border-slate-100 pb-2">
                                            <div>
                                                <div class="text-xs font-extrabold text-slate-900">Raka Pratama</div>
                                                <div class="text-[9px] font-bold" :style="`color: ${accent}`">Senior Full-Stack Engineer</div>
                                            </div>
                                            <div class="text-right text-[7.5px] text-slate-400">Jakarta, ID</div>
                                        </div>
                                        <div class="mt-2.5 space-y-2.5">
                                            <div class="border-l-2 border-slate-200 pl-2">
                                                <div class="font-bold">Senior Software Engineer</div>
                                                <div class="text-[8px] font-semibold" :style="`color: ${accent}`">PT Nusantara FinTech</div>
                                                <p class="mt-0.5 text-slate-600">Optimasi layanan invoice & rekonsiliasi real-time berbasis Laravel.</p>
                                            </div>
                                            <div class="flex flex-wrap gap-1">
                                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[7.5px] font-semibold">Laravel</span>
                                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[7.5px] font-semibold">PostgreSQL</span>
                                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[7.5px] font-semibold">Docker</span>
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
                                            <p class="mt-1 text-slate-600">Engineer berpengalaman membangun sistem web & pembayaran skala tinggi.</p>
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
                        <span class="text-[11px] font-bold text-[#0B2B26]/50">Aksen:</span>
                        <div class="flex items-center gap-1.5">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-offset-2 ring-[#0B2B26] scale-110' : 'opacity-75 hover:opacity-100'"
                                    class="h-5 w-5 rounded-md transition"></button>
                            </template>
                        </div>
                    </div>

                    <p class="mt-3 flex-1 text-xs leading-relaxed text-[#0B2B26]/65">{{ $tpl->description }}</p>

                    <div class="mt-5 grid grid-cols-2 gap-2.5">
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}`"
                            class="inline-flex items-center justify-center rounded-xl bg-[#0B2B26] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#0D9488]">
                            Pakai Contoh
                        </a>
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}&blank=1`"
                            class="inline-flex items-center justify-center rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-4 py-2.5 text-xs font-bold text-[#0B2B26] transition hover:bg-[#F3EFE6]">
                            Mulai Kosong
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
