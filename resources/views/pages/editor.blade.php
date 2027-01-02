@extends('layouts.app')

@section('title', 'Editor: '.$resume->title.' — CV Kita')
@section('robots', 'noindex, nofollow')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
@php
    $editorConfig = [
        'uuid' => $resume->uuid,
        'updateUrl' => route('resumes.update', $resume),
        'photoUrl' => route('resumes.photo', $resume),
        'aiFillUrl' => route('resumes.ai.fill', $resume),
        'aiConfigured' => $aiConfigured ?? false,
        'pdfUrl' => route('resumes.export.pdf', $resume),
        'jsonUrl' => route('resumes.export.json', $resume),
        'csrfToken' => csrf_token(),
        'fontOptions' => $fontOptions,
        'sampleContent' => $sampleContent,
        'emptyContent' => $emptyContent,
        'defaultSectionOrder' => $defaultSectionOrder,
        'initial' => [
            'title' => $resume->title,
            'slug' => $resume->slug,
            'template_slug' => $resume->template_slug,
            'language' => $resume->language,
            'is_public' => $resume->is_public,
            'public_url' => route('public.resume.show', $resume->slug),
            'theme_config' => $resume->theme_config,
            'section_order' => $resume->section_order,
            'content' => $resume->content,
            'saved_at' => $resume->updated_at->format('H:i:s'),
        ],
    ];

    $navSections = [
        ['id' => 'personal', 'label' => 'Profil', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        ['id' => 'summary', 'label' => 'Ringkas', 'icon' => 'M4 6h16M4 12h16M4 18h10'],
        ['id' => 'experiences', 'label' => 'Kerja', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['id' => 'educations', 'label' => 'Studi', 'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
        ['id' => 'skills', 'label' => 'Keahlian', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
        ['id' => 'projects', 'label' => 'Karya', 'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
        ['id' => 'certifications', 'label' => 'Sertif', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
        ['id' => 'languages', 'label' => 'Bahasa', 'icon' => 'M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129'],
        ['id' => 'custom', 'label' => 'Lain', 'icon' => 'M12 6v6m0 0v6m0-6h6m-6 0H6'],
    ];
@endphp

<div
    x-data="resumeEditor(@js($editorConfig))"
    class="flex h-screen flex-col overflow-hidden bg-[#F8FAFC]"
>
    {{-- ================= CLEAN MODERN TOP BAR ================= --}}
    <header class="z-30 flex h-14 shrink-0 items-center justify-between gap-2 border-b border-slate-200/80 bg-white px-3 sm:px-4">
        {{-- Left --}}
        <div class="flex min-w-0 items-center gap-2 sm:gap-2.5">
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" title="Kembali" class="group inline-flex shrink-0 items-center">
                <x-brand-logo size="sm" :show-text="false" />
            </a>

            <input
                type="text"
                x-model="title"
                @input="markDirty()"
                placeholder="Judul CV..."
                class="hidden w-40 truncate rounded-xl border border-transparent px-2.5 py-1.5 text-xs font-bold text-slate-900 outline-none transition hover:bg-slate-100 focus:border-blue-500 focus:bg-white sm:block lg:w-56"
            >

            <span class="hidden shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold text-slate-500 md:inline-flex">
                <span class="h-1.5 w-1.5 rounded-full"
                    :class="saveStatus === 'saving' ? 'bg-blue-500 animate-pulse' : (saveStatus === 'saved' ? 'bg-emerald-500' : (saveStatus === 'error' ? 'bg-rose-500' : 'bg-amber-500'))"></span>
                <span x-text="saveStatus === 'saving' ? 'Menyimpan...' : (saveStatus === 'saved' ? 'Tersimpan' : 'Belum disimpan')"></span>
            </span>
        </div>

        {{-- Right Actions --}}
        <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
            {{-- AI Fill Trigger --}}
            <button type="button" @click="openAiModal()"
                class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-full bg-indigo-50 px-2.5 py-1.5 text-xs font-bold text-indigo-700 ring-1 ring-indigo-200 transition hover:bg-indigo-100 sm:gap-1.5 sm:px-3">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                </svg>
                <span class="hidden sm:inline">Isi pakai AI</span>
                <span class="sm:hidden">AI</span>
            </button>

            {{-- Live Score Pill --}}
            <div class="relative shrink-0">
                <button type="button" @click="showAtsPopover = !showAtsPopover"
                    :class="atsScore >= 85 ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : (atsScore >= 60 ? 'bg-blue-50 text-blue-700 ring-blue-200' : 'bg-amber-50 text-amber-700 ring-amber-200')"
                    class="inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-1.5 text-xs font-bold ring-1 transition hover:opacity-90 sm:gap-1.5 sm:px-3">
                    <span class="hidden sm:inline">Skor CV</span>
                    <span x-text="atsScore + '%'"></span>
                </button>

                <div x-show="showAtsPopover" x-cloak @click.outside="showAtsPopover = false"
                    class="fixed left-4 right-4 top-16 z-50 rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl sm:absolute sm:left-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-72">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <div class="text-xs font-bold text-slate-400">Kelengkapan CV</div>
                            <div class="text-base font-extrabold text-slate-900" x-text="atsLabel"></div>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700" x-text="atsScore + '/100'"></span>
                    </div>
                    <ul class="mt-3.5 space-y-2 text-xs">
                        <template x-for="(chk, i) in atsChecks" :key="i">
                            <li class="flex items-center gap-2" :class="chk.ok ? 'text-slate-800 font-semibold' : 'text-slate-400'">
                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full text-[10px] font-bold"
                                    :class="chk.ok ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-400'"
                                    x-text="chk.ok ? '✓' : '·'"></span>
                                <span x-text="chk.label"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            {{-- Undo / Redo --}}
            <div class="hidden shrink-0 items-center rounded-full bg-slate-100 p-0.5 sm:flex">
                <button type="button" @click="undo()" :disabled="!canUndo" title="Urungkan" class="rounded-full p-1.5 text-slate-600 transition hover:bg-white disabled:opacity-30">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a5 5 0 015 5v2M3 10l4-4m-4 4l4 4"/></svg>
                </button>
                <button type="button" @click="redo()" :disabled="!canRedo" title="Ulangi" class="rounded-full p-1.5 text-slate-600 transition hover:bg-white disabled:opacity-30">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 10H11a5 5 0 00-5 5v2m15-7l-4-4m4 4l-4 4"/></svg>
                </button>
            </div>

            {{-- Opsi --}}
            <div x-data="{ open: false }" class="relative shrink-0">
                <button type="button" @click="open = !open" aria-label="Opsi CV"
                    class="inline-flex h-8 w-8 items-center justify-center whitespace-nowrap rounded-full border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 sm:h-auto sm:w-auto sm:px-3 sm:py-1.5">
                    <svg class="h-4 w-4 sm:hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                    </svg>
                    <span class="hidden sm:inline">Opsi</span>
                </button>
                <div x-show="open" x-cloak @click.outside="open = false"
                    class="absolute right-0 z-50 mt-2 w-52 rounded-2xl border border-slate-200 bg-white p-1.5 text-xs shadow-2xl">
                    <button type="button" @click="undo(); open = false" :disabled="!canUndo" class="flex w-full rounded-xl px-3 py-2 text-left font-semibold text-slate-700 hover:bg-slate-100 disabled:opacity-40 sm:hidden">Urungkan (Undo)</button>
                    <button type="button" @click="redo(); open = false" :disabled="!canRedo" class="flex w-full rounded-xl px-3 py-2 text-left font-semibold text-slate-700 hover:bg-slate-100 disabled:opacity-40 sm:hidden">Ulangi (Redo)</button>
                    <div class="my-1 border-t border-slate-100 sm:hidden"></div>
                    <button type="button" @click="loadSampleData(); open = false" class="flex w-full rounded-xl px-3 py-2 text-left font-semibold text-slate-700 hover:bg-slate-100">Muat Contoh CV</button>
                    <a :href="jsonUrl" @click="open = false" class="flex w-full rounded-xl px-3 py-2 text-left font-semibold text-slate-700 hover:bg-slate-100">Simpan File Cadangan</a>
                    <label class="flex w-full cursor-pointer rounded-xl px-3 py-2 text-left font-semibold text-slate-700 hover:bg-slate-100">
                        Buka File Cadangan
                        <input type="file" accept=".json,application/json" @change="importJson($event); open = false" class="hidden">
                    </label>
                    <div class="my-1 border-t border-slate-100"></div>
                    <button type="button" @click="clearAllData(); open = false" class="flex w-full rounded-xl px-3 py-2 text-left font-semibold text-rose-600 hover:bg-rose-50">Kosongkan Semua</button>
                </div>
            </div>

            {{-- Share --}}
            <button type="button" @click="showShareModal = true" aria-label="Bagikan CV"
                class="relative inline-flex h-8 w-8 shrink-0 items-center justify-center whitespace-nowrap rounded-full border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 sm:h-auto sm:w-auto sm:gap-1.5 sm:px-3.5 sm:py-1.5">
                <svg class="h-3.5 w-3.5 sm:hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z"/>
                </svg>
                <span class="hidden h-2 w-2 rounded-full sm:inline-block" :class="isPublic ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                <span x-show="isPublic" class="absolute -right-0.5 -top-0.5 h-2 w-2 rounded-full bg-emerald-500 ring-2 ring-white sm:hidden"></span>
                <span class="hidden sm:inline">Bagikan</span>
            </button>

            @guest
                <a href="{{ route('register') }}" class="hidden shrink-0 whitespace-nowrap rounded-full bg-blue-50 px-3.5 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-100 lg:inline-flex">
                    Simpan Akun
                </a>
            @endguest

            {{-- PDF Export --}}
            <button type="button" @click="downloadPdf()" :disabled="isExportingPdf"
                class="inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-3 py-1.5 text-xs font-bold text-white shadow-md shadow-blue-600/20 transition hover:shadow-lg disabled:opacity-60 sm:gap-1.5 sm:px-4">
                <svg class="h-3.5 w-3.5 shrink-0 sm:hidden" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                <span class="hidden sm:inline" x-text="isExportingPdf ? 'Membuat PDF...' : 'Unduh PDF'"></span>
                <span class="sm:hidden" x-text="isExportingPdf ? '...' : 'PDF'"></span>
            </button>
        </div>
    </header>

    {{-- Mobile Title & Save Status Bar --}}
    <div class="flex shrink-0 items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/80 px-3 py-1.5 sm:hidden">
        <input
            type="text"
            x-model="title"
            @input="markDirty()"
            placeholder="Judul CV..."
            class="min-w-0 flex-1 truncate rounded-lg bg-transparent px-1.5 py-0.5 text-xs font-bold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-blue-200"
        >
        <span class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full bg-white px-2.5 py-0.5 text-[10px] font-semibold text-slate-500 ring-1 ring-slate-200/80">
            <span class="h-1.5 w-1.5 rounded-full"
                :class="saveStatus === 'saving' ? 'bg-blue-500 animate-pulse' : (saveStatus === 'saved' ? 'bg-emerald-500' : (saveStatus === 'error' ? 'bg-rose-500' : 'bg-amber-500'))"></span>
            <span x-text="saveStatus === 'saving' ? 'Menyimpan...' : (saveStatus === 'saved' ? 'Tersimpan' : 'Belum disimpan')"></span>
        </span>
    </div>

    {{-- Mobile Switcher --}}
    <div class="flex items-center gap-1.5 border-b border-slate-200 bg-white p-2 text-xs font-bold lg:hidden">
        <button type="button" @click="mobileView = 'editor'; activeTab = 'content'"
            :class="mobileView === 'editor' && activeTab === 'content' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'"
            class="flex-1 rounded-full py-2">Isi CV</button>
        <button type="button" @click="mobileView = 'editor'; activeTab = 'design'"
            :class="mobileView === 'editor' && activeTab === 'design' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'"
            class="flex-1 rounded-full py-2">Desain</button>
        <button type="button" @click="mobileView = 'preview'"
            :class="mobileView === 'preview' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'"
            class="flex-1 rounded-full py-2">Lihat A4</button>
    </div>

    {{-- ================= 3-PANE SOFT-MODERN WORKSPACE ================= --}}
    <div class="flex min-h-0 flex-1 overflow-hidden">
        {{-- PANE 1: SOFT-WHITE VERTICAL SVG ICON RAIL --}}
        <nav
            :class="mobileView === 'editor' ? 'flex' : 'hidden lg:flex'"
            class="w-[74px] shrink-0 flex-col justify-between border-r border-slate-200/80 bg-white py-3"
        >
            <div class="flex flex-col items-center gap-1 overflow-y-auto px-2">
                @foreach ($navSections as $nav)
                    <button
                        type="button"
                        @click="activeTab = 'content'; openSection = '{{ $nav['id'] }}'"
                        :class="activeTab === 'content' && openSection === '{{ $nav['id'] }}' ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-200/80' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-900'"
                        class="flex w-full flex-col items-center rounded-xl py-2 transition"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon'] }}" />
                        </svg>
                        <span class="mt-1 text-[10px] font-bold">{{ $nav['label'] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="border-t border-slate-100 px-2 pt-2.5">
                <button
                    type="button"
                    @click="activeTab = 'design'"
                    :class="activeTab === 'design' ? 'bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-600/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                    class="flex w-full flex-col items-center rounded-xl py-2.5 transition"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                    <span class="mt-1 text-[10px] font-extrabold">Desain</span>
                </button>
            </div>
        </nav>

        {{-- PANE 2: CLEAN FOCUSED FORM INSPECTOR --}}
        <aside
            :class="mobileView === 'editor' ? 'flex' : 'hidden lg:flex'"
            class="min-w-0 flex-1 flex-col border-r border-slate-200/80 bg-white lg:w-[405px] lg:flex-none xl:w-[440px]"
        >
            <div class="flex-1 overflow-y-auto p-5">
                <div x-show="activeTab === 'content'">
                    @include('editor.content-forms')
                </div>
                <div x-show="activeTab === 'design'" x-cloak>
                    @include('editor.design-panel')
                </div>
            </div>
        </aside>

        {{-- PANE 3: LIVE A4 PREVIEW STAGE + FLOATING GLASS BAR --}}
        <section
            :class="mobileView === 'preview' ? 'flex' : 'hidden lg:flex'"
            class="editor-canvas-bg relative min-w-0 flex-1 flex-col overflow-hidden"
        >
            <div class="flex-1 overflow-auto p-6 pb-24 sm:p-10 sm:pb-24">
                <div class="mx-auto flex flex-col items-center" :style="`min-height: ${Math.round(1123 * zoom + 48)}px;`">
                    <div class="origin-top transition-transform duration-150" :style="`transform: scale(${zoom}); width: 210mm;`">
                        <div class="mb-2.5 flex items-center justify-between text-xs font-semibold text-slate-500">
                            <span>Pratinjau Kertas A4</span>
                            <span class="rounded-full bg-white/80 px-3 py-0.5 text-[11px] font-bold text-slate-700 shadow-2xs"
                                x-text="templateSlug === 'ats-classic' ? 'Klasik Rapi' : (templateSlug === 'modern-minimal' ? 'Modern Minimalis' : 'Elegan 2 Kolom')"></span>
                        </div>
                        <div class="rounded-sm shadow-[0_24px_60px_-15px_rgba(15,23,42,0.22)] ring-1 ring-slate-900/5">
                            @include('editor.live-preview')
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sleek Deep-Navy Floating Preview Pill --}}
            <div class="pointer-events-auto absolute bottom-5 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1 rounded-full bg-slate-900/95 px-3 py-2 text-xs font-bold text-white shadow-2xl backdrop-blur-md ring-1 ring-white/15">
                <button type="button" @click="zoom = Math.max(0.45, +(zoom - 0.1).toFixed(2))" class="flex h-7 w-7 items-center justify-center rounded-full hover:bg-white/15">−</button>
                <span class="w-11 text-center text-xs" x-text="Math.round(zoom * 100) + '%'"></span>
                <button type="button" @click="zoom = Math.min(1.25, +(zoom + 0.1).toFixed(2))" class="flex h-7 w-7 items-center justify-center rounded-full hover:bg-white/15">+</button>
                <button type="button" @click="autoFitZoom()" class="rounded-full px-2.5 py-1 text-[11px] text-slate-300 hover:bg-white/15 hover:text-white">Pas Layar</button>
                <span class="mx-1 h-4 w-px bg-white/15"></span>
                <button type="button" @click="language = language === 'id' ? 'en' : 'id'; markDirty()" class="rounded-full bg-white/10 px-2.5 py-1 text-[11px] text-sky-300 hover:bg-white/20" x-text="language === 'id' ? 'ID' : 'EN'" title="Ganti bahasa judul CV"></button>
                <button type="button" @click="downloadPdf()" :disabled="isExportingPdf" class="ml-1 rounded-full bg-blue-600 px-4 py-1.5 text-[11px] font-bold text-white hover:bg-blue-500 disabled:opacity-60">Unduh PDF</button>
            </div>
        </section>
    </div>

    {{-- AI Fill Modal --}}
    <div x-show="showAiModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
        <div @click.outside="!isGeneratingAi && (showAiModal = false)" class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl sm:p-7">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Susun Isi CV dengan AI</h2>
                        <p class="text-[11px] font-medium text-slate-500">Tulis 2–3 kalimat santai, AI langsung mengisi seluruh CV-mu</p>
                    </div>
                </div>
                <button type="button" @click="!isGeneratingAi && (showAiModal = false)" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200">&times;</button>
            </div>

            <div class="mt-5 space-y-4">
                <div x-show="aiError" x-cloak class="rounded-2xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700" x-text="aiError"></div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-slate-700">Nama Lengkap</label>
                        <input type="text" x-model="aiForm.full_name" placeholder="Opsional"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-medium outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-bold text-slate-700">Posisi Tujuan</label>
                        <input type="text" x-model="aiForm.target_role" placeholder="Contoh: Admin Keuangan"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-medium outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-[11px] font-bold text-slate-700">Cerita Singkat Tentang Dirimu</label>
                    <textarea x-model="aiForm.story" rows="5"
                        placeholder="Contoh: Saya lulusan S1 Akuntansi 2025, pernah magang 5 bulan di bagian pembukuan, bisa Microsoft Excel & Accurate, teliti membuat laporan kas bulanan..."
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-3 text-xs leading-relaxed outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"></textarea>
                    <p class="mt-1 text-[11px] text-slate-400">Hasil AI bisa langsung kamu edit atau batalkan lewat tombol Urungkan (Undo).</p>
                </div>

                <template x-if="!aiConfigured">
                    <div class="rounded-2xl border border-indigo-200 bg-indigo-50/70 p-3.5 space-y-2">
                        <div class="text-[11px] font-extrabold text-indigo-950">Masukkan API Key (OpenAI / Groq / OpenRouter)</div>
                        <div class="grid gap-2 sm:grid-cols-12">
                            <select x-model="aiForm.provider" class="rounded-xl border border-indigo-200 bg-white px-2.5 py-2 text-xs font-bold text-slate-700 outline-none sm:col-span-4">
                                <option value="auto">Otomatis</option>
                                <option value="openai">OpenAI</option>
                                <option value="groq">Groq</option>
                                <option value="openrouter">OpenRouter</option>
                            </select>
                            <input type="password" x-model="aiForm.api_key" placeholder="Tempel API key (sk-... / gsk_... / sk-or-...)"
                                class="rounded-xl border border-indigo-200 bg-white px-3 py-2 text-xs outline-none focus:border-indigo-500 sm:col-span-8">
                        </div>
                    </div>
                </template>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2">
                <button type="button" @click="!isGeneratingAi && (showAiModal = false)" class="rounded-full bg-slate-100 px-5 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                <button type="button" @click="generateWithAi()" :disabled="isGeneratingAi"
                    class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-2.5 text-xs font-bold text-white shadow-md transition hover:shadow-lg disabled:cursor-wait disabled:opacity-70">
                    <svg x-show="isGeneratingAi" x-cloak class="h-3.5 w-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span x-text="isGeneratingAi ? 'Menyusun CV...' : 'Susun Isi CV'"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- Share Modal --}}
    <div x-show="showShareModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
        <div @click.outside="showShareModal = false" class="w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h2 class="text-xl font-extrabold text-slate-900">Bagikan CV Online</h2>
                <button type="button" @click="showShareModal = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200">&times;</button>
            </div>

            <div class="mt-5 space-y-4">
                <label class="flex cursor-pointer items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div>
                        <div class="text-xs font-bold text-slate-900">Aktifkan Tautan Publik</div>
                        <div class="text-[11px] text-slate-500">Bisa langsung dibuka & diunduh lewat browser</div>
                    </div>
                    <input type="checkbox" x-model="isPublic" @change="saveNow(false)" class="h-4 w-4 rounded border-slate-300 text-blue-600">
                </label>

                <div class="flex items-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 focus-within:border-blue-500 focus-within:bg-white">
                    <span class="bg-slate-100 px-3.5 py-2.5 text-xs font-semibold text-slate-500">/cv/</span>
                    <input type="text" x-model="slug" @change="saveNow(false)" class="w-full bg-transparent px-3 py-2.5 text-xs font-bold text-slate-900 outline-none">
                </div>

                <div x-show="isPublic" class="rounded-2xl bg-blue-50 p-4">
                    <div class="flex items-center gap-2">
                        <input type="text" readonly :value="publicUrl" class="w-full rounded-xl border border-blue-200 bg-white px-3 py-2 text-xs text-slate-700 outline-none">
                        <button type="button" @click="copyPublicLink()" class="shrink-0 rounded-full bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700" x-text="copiedPublicUrl ? 'Tersalin!' : 'Salin'"></button>
                    </div>
                    <a :href="publicUrl" target="_blank" class="mt-2.5 inline-block text-xs font-bold text-blue-700 hover:underline">Buka Halaman CV →</a>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" @click="showShareModal = false" class="rounded-full bg-slate-900 px-6 py-2.5 text-xs font-bold text-white hover:bg-blue-600">Selesai</button>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toastMessage" x-cloak x-transition
        :class="toastType === 'error' ? 'bg-rose-600 text-white' : 'bg-slate-900 text-white'"
        class="fixed bottom-5 left-24 z-50 flex items-center gap-2 rounded-full px-5 py-2.5 text-xs font-bold shadow-2xl">
        <span class="h-2 w-2 rounded-full" :class="toastType === 'error' ? 'bg-white' : 'bg-emerald-400'"></span>
        <span x-text="toastMessage"></span>
    </div>
</div>
@endsection
