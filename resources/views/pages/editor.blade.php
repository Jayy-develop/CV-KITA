@extends('layouts.app')

@section('title', 'Editor: '.$resume->title.' — CV Kita')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
@php
    $editorConfig = [
        'uuid' => $resume->uuid,
        'updateUrl' => route('resumes.update', $resume),
        'photoUrl' => route('resumes.photo', $resume),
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
@endphp

<div
    x-data="resumeEditor(@js($editorConfig))"
    class="flex h-screen flex-col overflow-hidden bg-slate-100"
>
    {{-- Top Editor Toolbar --}}
    <header class="z-30 flex h-14 shrink-0 items-center justify-between gap-2 border-b border-slate-200 bg-white px-3 sm:px-4">
        {{-- Left: Back + Editable Title --}}
        <div class="flex min-w-0 items-center gap-2.5">
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" title="Kembali"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            <div class="min-w-0">
                <input
                    type="text"
                    x-model="title"
                    @input="markDirty()"
                    placeholder="Judul CV..."
                    class="w-36 truncate rounded-lg border border-transparent px-2 py-1 text-sm font-bold text-slate-900 outline-none transition hover:border-slate-200 focus:border-indigo-400 focus:bg-slate-50 sm:w-60"
                >
            </div>

            {{-- Save Status --}}
            <div class="hidden items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600 md:flex">
                <template x-if="saveStatus === 'saving'">
                    <span class="flex items-center gap-1.5 text-indigo-600">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-indigo-500"></span>
                        Menyimpan...
                    </span>
                </template>
                <template x-if="saveStatus === 'saved'">
                    <span class="flex items-center gap-1.5 text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Tersimpan <span x-show="lastSavedAt" x-text="'· ' + lastSavedAt" class="text-slate-400"></span>
                    </span>
                </template>
                <template x-if="saveStatus === 'unsaved'">
                    <span class="flex items-center gap-1.5 text-amber-700">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Menunggu simpan...
                    </span>
                </template>
                <template x-if="saveStatus === 'error'">
                    <span class="flex items-center gap-1.5 text-rose-600">
                        <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                        Gagal simpan
                    </span>
                </template>
            </div>
        </div>

        {{-- Right: Undo/Redo, Tools, Share, PDF --}}
        <div class="flex items-center gap-1.5 sm:gap-2">
            {{-- Undo / Redo --}}
            <div class="hidden items-center rounded-lg border border-slate-200 bg-slate-50 p-0.5 sm:flex">
                <button type="button" @click="undo()" :disabled="!canUndo" title="Undo"
                    class="rounded-md p-1.5 text-slate-600 transition hover:bg-white disabled:opacity-35">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a5 5 0 015 5v2M3 10l4-4m-4 4l4 4"/></svg>
                </button>
                <button type="button" @click="redo()" :disabled="!canRedo" title="Redo"
                    class="rounded-md p-1.5 text-slate-600 transition hover:bg-white disabled:opacity-35">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 10H11a5 5 0 00-5 5v2m15-7l-4-4m4 4l-4 4"/></svg>
                </button>
            </div>

            {{-- More Menu (Sample, JSON Export/Import) --}}
            <div x-data="{ open: false }" class="relative">
                <button type="button" @click="open = !open"
                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    <span class="hidden sm:inline">Opsi</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v.01M12 12v.01M12 19v.01"/></svg>
                </button>
                <div x-show="open" x-cloak @click.outside="open = false"
                    class="absolute right-0 mt-1.5 w-52 rounded-xl border border-slate-200 bg-white p-1.5 text-xs shadow-xl">
                    <button type="button" @click="loadSampleData(); open = false" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left font-medium text-slate-700 hover:bg-slate-100">
                        Muat Contoh Data CV
                    </button>
                    <a :href="jsonUrl" @click="open = false" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left font-medium text-slate-700 hover:bg-slate-100">
                        Export Backup JSON
                    </a>
                    <label class="flex w-full cursor-pointer items-center gap-2 rounded-lg px-3 py-2 text-left font-medium text-slate-700 hover:bg-slate-100">
                        Import dari JSON
                        <input type="file" accept=".json,application/json" @change="importJson($event); open = false" class="hidden">
                    </label>
                    <div class="my-1 border-t border-slate-100"></div>
                    <button type="button" @click="clearAllData(); open = false" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left font-medium text-rose-600 hover:bg-rose-50">
                        Kosongkan Semua Isian
                    </button>
                </div>
            </div>

            {{-- Share Button --}}
            <button type="button" @click="showShareModal = true"
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                <span class="h-2 w-2 rounded-full" :class="isPublic ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                <span class="hidden sm:inline">Bagikan</span>
            </button>

            @guest
                <a href="{{ route('register') }}" class="hidden rounded-lg border border-indigo-200 bg-indigo-50 px-2.5 py-1.5 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100 lg:inline-flex">
                    Simpan ke Akun
                </a>
            @endguest

            {{-- Export PDF Button --}}
            <button type="button" @click="downloadPdf()" :disabled="isExportingPdf"
                class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs transition hover:bg-indigo-600 disabled:opacity-60">
                <svg x-show="!isExportingPdf" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <svg x-show="isExportingPdf" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span x-text="isExportingPdf ? 'Membuat PDF...' : 'Unduh PDF'"></span>
            </button>
        </div>
    </header>

    {{-- Mobile Switcher (Editor / Preview) --}}
    <div class="flex border-b border-slate-200 bg-white p-1.5 lg:hidden">
        <button type="button" @click="mobileView = 'editor'"
            :class="mobileView === 'editor' ? 'bg-slate-900 text-white' : 'text-slate-600'"
            class="flex-1 rounded-lg py-1.5 text-xs font-bold transition">
            Edit Konten & Desain
        </button>
        <button type="button" @click="mobileView = 'preview'"
            :class="mobileView === 'preview' ? 'bg-slate-900 text-white' : 'text-slate-600'"
            class="flex-1 rounded-lg py-1.5 text-xs font-bold transition">
            Live Preview A4
        </button>
    </div>

    {{-- Main Split-Screen Workspace --}}
    <div class="flex min-h-0 flex-1 overflow-hidden">
        {{-- Left Sidebar: Forms & Design --}}
        <aside
            :class="mobileView === 'editor' ? 'flex' : 'hidden lg:flex'"
            class="w-full shrink-0 flex-col border-r border-slate-200 bg-white lg:w-[440px] xl:w-[475px]"
        >
            {{-- Tab Switcher --}}
            <div class="grid grid-cols-2 border-b border-slate-200 bg-slate-50/70 p-2 gap-1.5">
                <button type="button" @click="activeTab = 'content'"
                    :class="activeTab === 'content' ? 'bg-white text-slate-900 shadow-xs ring-1 ring-slate-200' : 'text-slate-500 hover:text-slate-800'"
                    class="flex items-center justify-center gap-1.5 rounded-xl py-2 text-xs font-bold transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Konten CV
                </button>
                <button type="button" @click="activeTab = 'design'"
                    :class="activeTab === 'design' ? 'bg-white text-slate-900 shadow-xs ring-1 ring-slate-200' : 'text-slate-500 hover:text-slate-800'"
                    class="flex items-center justify-center gap-1.5 rounded-xl py-2 text-xs font-bold transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                    Desain & Urutan
                </button>
            </div>

            {{-- Scrollable Editor Body --}}
            <div class="flex-1 overflow-y-auto p-3.5 space-y-3">
                <div x-show="activeTab === 'content'">
                    @include('editor.content-forms')
                </div>
                <div x-show="activeTab === 'design'" x-cloak>
                    @include('editor.design-panel')
                </div>
            </div>
        </aside>

        {{-- Right Panel: Live A4 Preview Canvas --}}
        <section
            :class="mobileView === 'preview' ? 'flex' : 'hidden lg:flex'"
            class="editor-canvas-bg relative min-w-0 flex-1 flex-col overflow-hidden"
        >
            {{-- Preview Controls --}}
            <div class="flex items-center justify-between border-b border-slate-200/80 bg-white/80 px-4 py-2 backdrop-blur-xs">
                <div class="flex items-center gap-2 text-xs text-slate-600">
                    <span class="rounded-md bg-slate-100 px-2 py-0.5 font-bold text-slate-700">A4 (210 × 297 mm)</span>
                    <span class="hidden sm:inline text-slate-400">·</span>
                    <span class="hidden sm:inline font-medium" x-text="templateSlug === 'ats-classic' ? 'ATS Classic' : (templateSlug === 'modern-minimal' ? 'Modern Minimal' : 'Two-Column Pro')"></span>
                </div>

                <div class="flex items-center gap-1">
                    <button type="button" @click="zoom = Math.max(0.45, +(zoom - 0.1).toFixed(2))"
                        class="rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-bold text-slate-700 hover:bg-slate-50">−</button>
                    <span class="w-12 text-center text-xs font-bold text-slate-700" x-text="Math.round(zoom * 100) + '%'"></span>
                    <button type="button" @click="zoom = Math.min(1.25, +(zoom + 0.1).toFixed(2))"
                        class="rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-bold text-slate-700 hover:bg-slate-50">+</button>
                    <button type="button" @click="autoFitZoom()"
                        class="ml-1 rounded-md border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-600 hover:bg-slate-50">Fit</button>
                </div>
            </div>

            {{-- Scaled A4 Paper Container --}}
            <div class="flex-1 overflow-auto p-6 sm:p-8">
                <div class="mx-auto flex justify-center" :style="`min-height: ${Math.round(1123 * zoom + 40)}px;`">
                    <div
                        class="origin-top transition-transform duration-150"
                        :style="`transform: scale(${zoom}); width: 210mm;`"
                    >
                        <div class="rounded-[2px] shadow-2xl ring-1 ring-slate-300/90">
                            @include('editor.live-preview')
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Share Public Modal --}}
    <div x-show="showShareModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
        <div @click.outside="showShareModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-900">Bagikan CV Online</h2>
                <button type="button" @click="showShareModal = false" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700">&times;</button>
            </div>
            <p class="mt-1 text-xs text-slate-500">Aktifkan tautan publik agar HRD atau klien bisa melihat dan mengunduh CV kamu langsung dari browser.</p>

            <div class="mt-5 space-y-4">
                <label class="flex cursor-pointer items-center justify-between rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                    <div>
                        <div class="text-sm font-bold text-slate-900">Aktifkan Link Publik</div>
                        <div class="text-xs text-slate-500">Siapa saja yang punya tautan dapat melihat CV ini</div>
                    </div>
                    <input type="checkbox" x-model="isPublic" @change="saveNow(false)" class="h-5 w-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                </label>

                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">Custom Slug URL</label>
                    <div class="flex items-center overflow-hidden rounded-xl border border-slate-300 focus-within:border-indigo-500">
                        <span class="bg-slate-100 px-3 py-2 text-xs font-medium text-slate-500">/cv/</span>
                        <input type="text" x-model="slug" @change="saveNow(false)" class="w-full px-2.5 py-2 text-xs font-semibold text-slate-900 outline-none">
                    </div>
                </div>

                <div x-show="isPublic" class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3.5">
                    <div class="text-[11px] font-bold text-emerald-800">Tautan Publik Aktif:</div>
                    <div class="mt-1.5 flex items-center gap-2">
                        <input type="text" readonly :value="publicUrl" class="w-full rounded-lg border border-emerald-200 bg-white px-2.5 py-1.5 text-xs font-mono text-slate-700">
                        <button type="button" @click="copyPublicLink()" class="shrink-0 rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-800" x-text="copiedPublicUrl ? 'Disalin!' : 'Salin'"></button>
                    </div>
                    <a :href="publicUrl" target="_blank" class="mt-2 inline-block text-xs font-bold text-emerald-700 hover:underline">Buka halaman publik &rarr;</a>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" @click="showShareModal = false" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-600">Selesai</button>
            </div>
        </div>
    </div>

    {{-- Toast Notification --}}
    <div x-show="toastMessage" x-cloak x-transition
        :class="toastType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-900'"
        class="fixed bottom-5 right-5 z-50 rounded-xl border px-4 py-2.5 text-xs font-bold shadow-lg"
        x-text="toastMessage">
    </div>
</div>
@endsection
