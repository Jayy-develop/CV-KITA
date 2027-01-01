@extends('layouts.app')

@section('title', 'Template CV ATS Friendly & Modern Gratis (PDF A4) — CV Kita')
@section('meta_description', 'Pilih koleksi template CV ATS friendly, modern minimalis, dan elegan 2 kolom gratis di CV Kita. Cocok untuk fresh graduate, pelamar BUMN, bank, dan profesional.')
@section('meta_keywords', 'template cv ats friendly, template cv gratis, desain cv modern minimalis, template cv fresh graduate, contoh template cv bahasa indonesia')

@push('schema')
@php
    $siteUrl = rtrim((string) config('app.url', 'https://cvkita.biz.id'), '/');
    $tplBreadcrumb = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => $siteUrl.'/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Template CV', 'item' => $siteUrl.'/templates'],
        ],
    ];
    $tplCollection = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Koleksi Template CV Gratis — CV Kita',
        'url' => $siteUrl.'/templates',
        'inLanguage' => 'id-ID',
        'description' => 'Koleksi template CV ukuran A4 gratis: Klasik Rapi (ATS-Friendly), Modern Minimalis, dan Elegan 2 Kolom.',
    ];
@endphp
<script type="application/ld+json">{!! json_encode($tplBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($tplCollection, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div x-data="{ query: '', preset: 'freshgrad' }" class="min-h-[calc(100vh-8rem)] bg-[#F8FAFC] pb-20">
    {{-- Airy Header --}}
    <div class="hero-aura border-b border-slate-200/80 pb-12 pt-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="inline-block rounded-full bg-blue-50 px-3.5 py-1 text-xs font-bold text-blue-700">Koleksi Desain A4</span>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                    Pilih template CV favoritmu
                </h1>
                <p class="mt-2.5 text-sm text-slate-600 sm:text-base">
                    Coba ganti warna aksen dan contoh profesi langsung di kartu, lalu mulai edit secara gratis.
                </p>
            </div>

            {{-- Floating Filter Bar --}}
            <div class="mt-8 flex flex-col justify-between gap-3 rounded-2xl border border-slate-200/90 bg-white p-3 shadow-sm lg:flex-row lg:items-center">
                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach ($categories as $cat)
                        <a href="{{ route('templates.index', $cat === 'Semua' ? [] : ['category' => $cat]) }}"
                            class="rounded-full px-4 py-2 text-xs font-bold transition {{ $activeCategory === $cat ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="inline-flex items-center rounded-full bg-slate-100 p-1 text-xs font-bold">
                        <button type="button" @click="preset = 'freshgrad'" :class="preset === 'freshgrad' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500'" class="rounded-full px-3.5 py-1.5 transition">Baru Lulus</button>
                        <button type="button" @click="preset = 'engineer'" :class="preset === 'engineer' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500'" class="rounded-full px-3.5 py-1.5 transition">Karyawan</button>
                        <button type="button" @click="preset = 'designer'" :class="preset === 'designer' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500'" class="rounded-full px-3.5 py-1.5 transition">Kreatif</button>
                    </div>

                    <input type="text" x-model="query" placeholder="Cari template..."
                        class="w-44 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-medium text-slate-900 outline-none focus:border-blue-500 focus:bg-white">
                </div>
            </div>
        </div>
    </div>

    {{-- Template Cards --}}
    <div class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 lg:px-8">
        <div class="grid gap-7 md:grid-cols-3">
            @foreach ($templates as $tpl)
                <div
                    x-data="{
                        accent: '{{ $tpl->default_accent }}',
                        nameLower: '{{ strtolower($tpl->name.' '.$tpl->category) }}',
                        swatches: ['#0F172A', '#2563EB', '#059669', '#7C3AED', '#D97706']
                    }"
                    x-show="!query.trim() || nameLower.includes(query.toLowerCase())"
                    class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xs transition duration-200 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/70"
                >
                    <div>
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-extrabold text-slate-900">{{ $tpl->name }}</h2>
                                <p class="text-xs font-medium text-slate-400">{{ $tpl->category }}</p>
                            </div>
                            @if ($tpl->badge)
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-[11px] font-bold text-blue-700">{{ $tpl->badge }}</span>
                            @endif
                        </div>

                        <div class="soft-stage-bg mt-4 flex aspect-[1/1.28] items-stretch overflow-hidden rounded-2xl p-4">
                            <div class="flex w-full overflow-hidden rounded-lg bg-white shadow-lg ring-1 ring-slate-900/5">
                                @if ($tpl->slug === 'ats-classic')
                                    <div class="w-full p-4 text-[9px] leading-relaxed">
                                        <div class="border-b-2 pb-2" :style="`border-color: ${accent}`">
                                            <div class="text-xs font-extrabold" :style="`color: ${accent}`" x-text="preset === 'designer' ? 'Nadia Larasati' : (preset === 'freshgrad' ? 'Bagas Mahendra' : 'Raka Pratama')"></div>
                                            <div class="text-[9px] font-semibold text-slate-500" x-text="preset === 'designer' ? 'Desainer Grafis & Konten' : (preset === 'freshgrad' ? 'Lulusan Manajemen Bisnis' : 'Manajer Operasional')"></div>
                                        </div>
                                        <div class="mt-2.5 space-y-2">
                                            <div>
                                                <div class="border-b border-slate-200 pb-0.5 text-[8px] font-bold uppercase" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                                <div class="mt-1 font-bold">Pengalaman Utama</div>
                                                <ul class="mt-1 list-disc space-y-0.5 pl-3 text-slate-600">
                                                    <li>Pencapaian kerja rapi & mudah dibaca HRD.</li>
                                                    <li>Format ukuran A4 siap cetak & kirim.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($tpl->slug === 'modern-minimal')
                                    <div class="w-full text-[9px] leading-relaxed">
                                        <div class="h-1.5 w-full" :style="`background-color: ${accent}`"></div>
                                        <div class="p-4 space-y-2.5">
                                            <div class="border-b border-slate-100 pb-2">
                                                <div class="text-xs font-extrabold text-slate-900" x-text="preset === 'designer' ? 'Nadia Larasati' : (preset === 'freshgrad' ? 'Bagas Mahendra' : 'Raka Pratama')"></div>
                                                <div class="text-[9px] font-bold" :style="`color: ${accent}`" x-text="preset === 'designer' ? 'Desainer Grafis & Konten' : (preset === 'freshgrad' ? 'Lulusan Manajemen Bisnis' : 'Manajer Operasional')"></div>
                                            </div>
                                            <div class="border-l-2 border-slate-200 pl-2">
                                                <div class="font-bold">Pengalaman Kerja</div>
                                                <p class="mt-0.5 text-slate-600">Mengelola proyek & pencapaian kerja harian dengan rapi.</p>
                                            </div>
                                            <div class="flex flex-wrap gap-1">
                                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[7.5px] font-semibold">Excel</span>
                                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[7.5px] font-semibold">Komunikasi</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="grid w-full grid-cols-12 text-[8.5px] leading-relaxed">
                                        <div class="col-span-4 p-3 text-white" :style="`background-color: ${accent}`">
                                            <div class="mb-2 h-8 w-8 rounded-full bg-white/25"></div>
                                            <div class="text-[10.5px] font-extrabold leading-tight" x-text="preset === 'designer' ? 'Nadia Larasati' : (preset === 'freshgrad' ? 'Bagas Mahendra' : 'Raka Pratama')"></div>
                                        </div>
                                        <div class="col-span-8 p-3.5 space-y-2">
                                            <div class="border-b-2 pb-0.5 text-[8px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                            <div class="font-bold">Posisi & Pencapaian</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-400">Pilih Warna:</span>
                            <div class="flex items-center gap-1.5">
                                <template x-for="hex in swatches" :key="hex">
                                    <button type="button" @click="accent = hex"
                                        :style="`background-color: ${hex}`"
                                        :class="accent === hex ? 'ring-2 ring-offset-2 ring-blue-600 scale-110' : 'opacity-75 hover:opacity-100'"
                                        class="h-5 w-5 rounded-full transition"></button>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}&preset=${preset}`"
                                class="rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 py-2.5 text-center text-xs font-bold text-white shadow-sm transition hover:shadow-md">
                                Pakai Contoh
                            </a>
                            <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}&blank=1`"
                                class="rounded-full border border-slate-200 bg-white py-2.5 text-center text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                                Mulai Kosong
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
