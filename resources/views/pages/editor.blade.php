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
    class="flex h-screen flex-col overflow-hidden bg-[#F5F6F8]"
>
    {{-- ================= TOP EDITOR HEADER ================= --}}
    <header class="z-30 flex h-16 shrink-0 items-center justify-between gap-2 border-b border-neutral-200/80 bg-white px-3 sm:px-5">
        {{-- Left: Back + Editable Title + Autosave --}}
        <div class="flex min-w-0 items-center gap-2.5">
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" title="Kembali"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-neutral-100 text-[#141414] transition hover:bg-neutral-200">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            <div class="min-w-0">
                <input
                    type="text"
                    x-model="title"
                    @input="markDirty()"
                    placeholder="Judul CV..."
                    class="w-32 truncate rounded-full border border-transparent px-3 py-1.5 text-sm font-extrabold text-[#141414] outline-none transition hover:bg-neutral-100 focus:border-[#EA4C2A] focus:bg-white sm:w-52"
                >
            </div>

            {{-- Compact Autosave Dot --}}
            <div class="hidden items-center gap-1.5 rounded-full bg-neutral-100 px-3 py-1 text-[11px] font-semibold text-neutral-600 xl:flex">
                <span class="h-2 w-2 rounded-full"
                    :class="saveStatus === 'saving' ? 'bg-[#3B5BFF] animate-pulse' : (saveStatus === 'saved' ? 'bg-emerald-500' : (saveStatus === 'error' ? 'bg-rose-500' : 'bg-amber-500'))"></span>
                <span x-text="saveStatus === 'saving' ? 'Menyimpan...' : (saveStatus === 'saved' ? ('Tersimpan' + (lastSavedAt ? ' · ' + lastSavedAt : '')) : (saveStatus === 'error' ? 'Gagal simpan' : 'Belum disimpan'))"></span>
            </div>
        </div>

        {{-- Center: Segmented Pill Toggle (Isi | Desain) + Live ATS Score Pill --}}
        <div class="hidden items-center gap-2.5 lg:flex">
            <div class="inline-flex rounded-full bg-neutral-100 p-1 text-xs font-extrabold">
                <button type="button" @click="activeTab = 'content'"
                    :class="activeTab === 'content' ? 'bg-white text-[#141414] shadow-xs' : 'text-neutral-500 hover:text-[#141414]'"
                    class="flex items-center gap-1.5 rounded-full px-5 py-1.5 transition">
                    Isi
                </button>
                <button type="button" @click="activeTab = 'design'"
                    :class="activeTab === 'design' ? 'bg-white text-[#141414] shadow-xs' : 'text-neutral-500 hover:text-[#141414]'"
                    class="flex items-center gap-1.5 rounded-full px-5 py-1.5 transition">
                    Desain
                </button>
            </div>

            {{-- Live ATS Score Button + Popover --}}
            <div class="relative">
                <button type="button" @click="showAtsPopover = !showAtsPopover"
                    :class="atsScore >= 85 ? 'bg-[#DDF4E4] text-emerald-900' : (atsScore >= 60 ? 'bg-[#DCE3FF] text-[#3B5BFF]' : 'bg-[#FFF2EB] text-[#EA4C2A]')"
                    class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-extrabold transition hover:opacity-90">
                    <span>ATS</span>
                    <span x-text="atsScore + '%'"></span>
                </button>

                <div x-show="showAtsPopover" x-cloak @click.outside="showAtsPopover = false"
                    class="absolute left-1/2 mt-2.5 w-80 -translate-x-1/2 rounded-3xl border border-neutral-200 bg-white p-5 shadow-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-neutral-400">Skor Kesiapan ATS</div>
                            <div class="mt-0.5 text-lg font-extrabold text-[#141414]" x-text="atsScore + '/100 · ' + atsLabel"></div>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#DCE3FF] text-xs font-extrabold text-[#3B5BFF]" x-text="atsScore + '%'"></span>
                    </div>

                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-neutral-100">
                        <div class="h-full rounded-full transition-all duration-300"
                            :class="atsScore >= 85 ? 'bg-emerald-500' : (atsScore >= 60 ? 'bg-[#3B5BFF]' : 'bg-[#EA4C2A]')"
                            :style="`width: ${atsScore}%`"></div>
                    </div>

                    <ul class="mt-4 space-y-2 text-xs">
                        <template x-for="(chk, i) in atsChecks" :key="i">
                            <li class="flex items-center gap-2" :class="chk.ok ? 'text-neutral-700' : 'text-neutral-400'">
                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full text-[10px] font-bold"
                                    :class="chk.ok ? 'bg-[#DDF4E4] text-emerald-700' : 'bg-neutral-100 text-neutral-400'"
                                    x-text="chk.ok ? '✓' : '·'"></span>
                                <span x-text="chk.label" :class="chk.ok ? 'font-semibold' : ''"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Right: Undo/Redo, Opsi, Share, Coral Download PDF --}}
        <div class="flex items-center gap-1.5 sm:gap-2">
            <div class="hidden items-center rounded-full bg-neutral-100 p-1 sm:flex">
                <button type="button" @click="undo()" :disabled="!canUndo" title="Undo"
                    class="rounded-full p-1.5 text-neutral-600 transition hover:bg-white disabled:opacity-35">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a5 5 0 015 5v2M3 10l4-4m-4 4l4 4"/></svg>
                </button>
                <button type="button" @click="redo()" :disabled="!canRedo" title="Redo"
                    class="rounded-full p-1.5 text-neutral-600 transition hover:bg-white disabled:opacity-35">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 10H11a5 5 0 00-5 5v2m15-7l-4-4m4 4l-4 4"/></svg>
                </button>
            </div>

            {{-- More Menu --}}
            <div x-data="{ open: false }" class="relative">
                <button type="button" @click="open = !open"
                    class="inline-flex items-center gap-1 rounded-full bg-neutral-100 px-3 py-2 text-xs font-bold text-[#141414] transition hover:bg-neutral-200">
                    <span class="hidden sm:inline">Opsi</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v.01M12 12v.01M12 19v.01"/></svg>
                </button>
                <div x-show="open" x-cloak @click.outside="open = false"
                    class="absolute right-0 mt-2 w-56 rounded-2xl border border-neutral-200 bg-white p-2 text-xs shadow-2xl">
                    <button type="button" @click="loadSampleData(); open = false" class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-left font-semibold text-neutral-700 hover:bg-neutral-100">
                        Muat Contoh Data CV
                    </button>
                    <a :href="jsonUrl" @click="open = false" class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-left font-semibold text-neutral-700 hover:bg-neutral-100">
                        Export Backup JSON
                    </a>
                    <label class="flex w-full cursor-pointer items-center gap-2 rounded-xl px-3 py-2.5 text-left font-semibold text-neutral-700 hover:bg-neutral-100">
                        Import dari JSON
                        <input type="file" accept=".json,application/json" @change="importJson($event); open = false" class="hidden">
                    </label>
                    <div class="my-1.5 border-t border-neutral-100"></div>
                    <button type="button" @click="clearAllData(); open = false" class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-left font-semibold text-rose-600 hover:bg-rose-50">
                        Kosongkan Semua Isian
                    </button>
                </div>
            </div>

            {{-- Share Pill --}}
            <button type="button" @click="showShareModal = true"
                class="inline-flex items-center gap-1.5 rounded-full bg-neutral-100 px-3.5 py-2 text-xs font-bold text-[#141414] transition hover:bg-neutral-200">
                <span class="h-2 w-2 rounded-full" :class="isPublic ? 'bg-emerald-500' : 'bg-neutral-400'"></span>
                <span class="hidden sm:inline">Bagikan</span>
            </button>

            @guest
                <a href="{{ route('register') }}" class="hidden rounded-full bg-[#DCE3FF] px-3.5 py-2 text-xs font-bold text-[#3B5BFF] transition hover:bg-[#c8d3ff] xl:inline-flex">
                    Simpan ke Akun
                </a>
            @endguest

            {{-- Coral Primary PDF CTA --}}
            <button type="button" @click="downloadPdf()" :disabled="isExportingPdf"
                class="inline-flex items-center gap-1.5 rounded-full bg-[#EA4C2A] px-4 py-2 text-xs font-bold text-white shadow-md shadow-[#EA4C2A]/20 transition hover:bg-[#D63E1E] disabled:opacity-60 sm:px-5">
                <svg x-show="!isExportingPdf" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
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

    {{-- Mobile Switcher (Isi / Desain / Preview) --}}
    <div class="flex items-center gap-1.5 border-b border-neutral-200 bg-white p-2 lg:hidden">
        <button type="button" @click="mobileView = 'editor'; activeTab = 'content'"
            :class="mobileView === 'editor' && activeTab === 'content' ? 'bg-[#141414] text-white' : 'bg-neutral-100 text-neutral-600'"
            class="flex-1 rounded-full py-2 text-xs font-bold transition">
            Isi
        </button>
        <button type="button" @click="mobileView = 'editor'; activeTab = 'design'"
            :class="mobileView === 'editor' && activeTab === 'design' ? 'bg-[#141414] text-white' : 'bg-neutral-100 text-neutral-600'"
            class="flex-1 rounded-full py-2 text-xs font-bold transition">
            Desain
        </button>
        <button type="button" @click="mobileView = 'preview'"
            :class="mobileView === 'preview' ? 'bg-[#141414] text-white' : 'bg-neutral-100 text-neutral-600'"
            class="flex-1 rounded-full py-2 text-xs font-bold transition">
            Preview A4
        </button>
    </div>

    {{-- ================= MAIN SPLIT-SCREEN WORKSPACE ================= --}}
    <div class="flex min-h-0 flex-1 overflow-hidden">
        {{-- Left Panel: Forms & Design --}}
        <aside
            :class="mobileView === 'editor' ? 'flex' : 'hidden lg:flex'"
            class="w-full shrink-0 flex-col border-r border-neutral-200/80 bg-[#F9FAFB] lg:w-[455px] xl:w-[495px]"
        >
            {{-- Scrollable Body --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-3.5">
                {{-- Warm Coral Contextual Tip Banner (CVMaker signature element) --}}
                <div x-show="activeTab === 'content'" class="flex items-start gap-3 rounded-2xl bg-[#FFF2EB] p-3.5 text-xs leading-relaxed text-neutral-700">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#EA4C2A] text-[10px] font-extrabold text-white">!</span>
                    <div>
                        <span class="font-extrabold text-[#EA4C2A]">Tips Bagian Ini: </span>
                        <span x-text="currentSectionTip"></span>
                    </div>
                </div>

                <div x-show="activeTab === 'content'">
                    @include('editor.content-forms')
                </div>
                <div x-show="activeTab === 'design'" x-cloak>
                    @include('editor.design-panel')
                </div>
            </div>
        </aside>

        {{-- Right Panel: Live A4 Preview Canvas + Floating Obsidian Toolbar --}}
        <section
            :class="mobileView === 'preview' ? 'flex' : 'hidden lg:flex'"
            class="editor-canvas-bg relative min-w-0 flex-1 flex-col overflow-hidden"
        >
            {{-- Scaled A4 Paper Container --}}
            <div class="flex-1 overflow-auto p-6 pb-24 sm:p-10 sm:pb-24">
                <div class="mx-auto flex justify-center" :style="`min-height: ${Math.round(1123 * zoom + 40)}px;`">
                    <div
                        class="origin-top transition-transform duration-150"
                        :style="`transform: scale(${zoom}); width: 210mm;`"
                    >
                        <div class="rounded-[3px] shadow-2xl shadow-black/15 ring-1 ring-black/10">
                            @include('editor.live-preview')
                        </div>
                    </div>
                </div>
            </div>

            {{-- Floating Deep Obsidian Preview Pill Toolbar (CVMaker signature element) --}}
            <div class="pointer-events-auto absolute bottom-5 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-[#141414] px-3 py-2 text-xs font-bold text-white shadow-2xl shadow-black/30 ring-1 ring-white/10">
                <span class="hidden px-2 text-[11px] font-semibold text-neutral-400 sm:inline"
                    x-text="templateSlug === 'ats-classic' ? 'ATS Classic' : (templateSlug === 'modern-minimal' ? 'Modern Minimal' : 'Two-Column')"></span>
                <span class="hidden h-4 w-px bg-white/15 sm:inline"></span>

                <button type="button" @click="zoom = Math.max(0.45, +(zoom - 0.1).toFixed(2))"
                    class="flex h-7 w-7 items-center justify-center rounded-full text-sm transition hover:bg-white/15" title="Perkecil">−</button>
                <span class="w-11 text-center text-[11px] font-extrabold text-white" x-text="Math.round(zoom * 100) + '%'"></span>
                <button type="button" @click="zoom = Math.min(1.25, +(zoom + 0.1).toFixed(2))"
                    class="flex h-7 w-7 items-center justify-center rounded-full text-sm transition hover:bg-white/15" title="Perbesar">+</button>
                <button type="button" @click="autoFitZoom()"
                    class="rounded-full px-2.5 py-1 text-[11px] font-semibold text-neutral-300 transition hover:bg-white/15 hover:text-white">Fit</button>

                <span class="h-4 w-px bg-white/15"></span>

                <button type="button" @click="language = language === 'id' ? 'en' : 'id'; markDirty()"
                    class="rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-extrabold text-white transition hover:bg-white/20"
                    x-text="language.toUpperCase()" title="Ganti Bahasa Label CV (ID / EN)"></button>

                <button type="button" @click="downloadPdf()" :disabled="isExportingPdf"
                    class="ml-0.5 rounded-full bg-[#EA4C2A] px-3.5 py-1.5 text-[11px] font-extrabold text-white transition hover:bg-[#D63E1E] disabled:opacity-60">
                    PDF
                </button>
            </div>
        </section>
    </div>

    {{-- ================= SHARE PUBLIC MODAL ================= --}}
    <div x-show="showShareModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/55 p-4 backdrop-blur-xs">
        <div @click.outside="showShareModal = false" class="w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-extrabold text-[#141414]">Bagikan CV Online</h2>
                <button type="button" @click="showShareModal = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-neutral-100 text-neutral-500 hover:bg-neutral-200">&times;</button>
            </div>
            <p class="mt-1.5 text-xs leading-relaxed text-neutral-500">Aktifkan tautan publik agar HRD atau klien dapat melihat dan mengunduh CV kamu langsung dari browser.</p>

            <div class="mt-5 space-y-4">
                <label class="flex cursor-pointer items-center justify-between rounded-2xl bg-[#F5F6F8] p-4">
                    <div>
                        <div class="text-sm font-bold text-[#141414]">Aktifkan Link Publik</div>
                        <div class="text-xs text-neutral-500">Siapa saja yang punya link dapat mengakses CV ini</div>
                    </div>
                    <input type="checkbox" x-model="isPublic" @change="saveNow(false)" class="h-5 w-5 rounded border-neutral-300 text-[#EA4C2A] focus:ring-[#EA4C2A]">
                </label>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Custom Slug URL</label>
                    <div class="flex items-center overflow-hidden rounded-2xl border border-neutral-200 bg-neutral-50 focus-within:border-[#EA4C2A] focus-within:bg-white">
                        <span class="bg-neutral-100 px-3.5 py-2.5 text-xs font-semibold text-neutral-500">/cv/</span>
                        <input type="text" x-model="slug" @change="saveNow(false)" class="w-full bg-transparent px-3 py-2.5 text-xs font-bold text-[#141414] outline-none">
                    </div>
                </div>

                <div x-show="isPublic" class="rounded-2xl bg-[#DDF4E4]/70 p-4">
                    <div class="text-[11px] font-extrabold text-emerald-900">Tautan Publik Aktif:</div>
                    <div class="mt-2 flex items-center gap-2">
                        <input type="text" readonly :value="publicUrl" class="w-full rounded-xl border border-emerald-200 bg-white px-3 py-2 text-xs font-mono text-neutral-700">
                        <button type="button" @click="copyPublicLink()" class="shrink-0 rounded-full bg-[#141414] px-4 py-2 text-xs font-bold text-white hover:bg-[#EA4C2A]" x-text="copiedPublicUrl ? 'Disalin!' : 'Salin'"></button>
                    </div>
                    <a :href="publicUrl" target="_blank" class="mt-2.5 inline-block text-xs font-extrabold text-emerald-800 hover:underline">Buka halaman publik &rarr;</a>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" @click="showShareModal = false" class="rounded-full bg-[#141414] px-6 py-2.5 text-xs font-bold text-white hover:bg-[#EA4C2A]">Selesai</button>
            </div>
        </div>
    </div>

    {{-- Toast Notification --}}
    <div x-show="toastMessage" x-cloak x-transition
        :class="toastType === 'error' ? 'bg-rose-600 text-white' : 'bg-[#141414] text-white'"
        class="fixed bottom-6 left-6 z-50 flex items-center gap-2 rounded-full px-5 py-3 text-xs font-bold shadow-2xl">
        <span class="h-2 w-2 rounded-full" :class="toastType === 'error' ? 'bg-white' : 'bg-emerald-400'"></span>
        <span x-text="toastMessage"></span>
    </div>
</div>
@endsection
