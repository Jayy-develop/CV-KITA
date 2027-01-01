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
    class="flex h-screen flex-col overflow-hidden bg-[#FAFAF7]"
>
    {{-- ================= TOP EDITOR HEADER ================= --}}
    <header class="z-30 flex h-16 shrink-0 items-center justify-between gap-2 border-b border-[#E6E2D8] bg-[#FAFAF7] px-3 sm:px-5">
        {{-- Left: Back + Editable Title + Autosave --}}
        <div class="flex min-w-0 items-center gap-2.5">
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" title="Kembali"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#E6E2D8] bg-white text-[#0B2B26] transition hover:bg-[#F3EFE6]">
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
                    class="w-32 truncate rounded-xl border border-transparent px-3 py-1.5 text-sm font-extrabold text-[#0B2B26] outline-none transition hover:bg-[#F3EFE6] focus:border-[#0D9488] focus:bg-white sm:w-52"
                >
            </div>

            {{-- Compact Autosave Dot --}}
            <div class="hidden items-center gap-1.5 rounded-lg border border-[#E6E2D8] bg-white px-2.5 py-1 text-[11px] font-semibold text-[#0B2B26]/70 xl:flex">
                <span class="h-2 w-2 rounded-full"
                    :class="saveStatus === 'saving' ? 'bg-[#0D9488] animate-pulse' : (saveStatus === 'saved' ? 'bg-emerald-500' : (saveStatus === 'error' ? 'bg-rose-500' : 'bg-[#D97706]'))"></span>
                <span x-text="saveStatus === 'saving' ? 'Menyimpan...' : (saveStatus === 'saved' ? ('Tersimpan' + (lastSavedAt ? ' · ' + lastSavedAt : '')) : (saveStatus === 'error' ? 'Gagal simpan' : 'Belum disimpan'))"></span>
            </div>
        </div>

        {{-- Center: Segmented Squircle Toggle (Isi | Desain) + Live ATS Score --}}
        <div class="hidden items-center gap-2.5 lg:flex">
            <div class="inline-flex rounded-xl border border-[#E6E2D8] bg-[#F3EFE6] p-1 text-xs font-extrabold">
                <button type="button" @click="activeTab = 'content'"
                    :class="activeTab === 'content' ? 'bg-[#0B2B26] text-white shadow-xs' : 'text-[#0B2B26]/60 hover:text-[#0B2B26]'"
                    class="rounded-lg px-5 py-1.5 transition">
                    Isi Konten
                </button>
                <button type="button" @click="activeTab = 'design'"
                    :class="activeTab === 'design' ? 'bg-[#0B2B26] text-white shadow-xs' : 'text-[#0B2B26]/60 hover:text-[#0B2B26]'"
                    class="rounded-lg px-5 py-1.5 transition">
                    Desain & Urutan
                </button>
            </div>

            {{-- Live ATS Score Button + Popover --}}
            <div class="relative">
                <button type="button" @click="showAtsPopover = !showAtsPopover"
                    :class="atsScore >= 85 ? 'bg-[#E6F4F1] text-[#0F766E] border-[#C5E5DF]' : (atsScore >= 60 ? 'bg-[#FEF3C7] text-[#B45309] border-[#FDE68A]' : 'bg-rose-50 text-rose-700 border-rose-200')"
                    class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-1.5 text-xs font-extrabold transition hover:opacity-90">
                    <span>ATS</span>
                    <span x-text="atsScore + '%'"></span>
                </button>

                <div x-show="showAtsPopover" x-cloak @click.outside="showAtsPopover = false"
                    class="absolute left-1/2 mt-2.5 w-80 -translate-x-1/2 rounded-2xl border border-[#E6E2D8] bg-white p-5 shadow-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-[#0B2B26]/45">Skor Kesiapan ATS</div>
                            <div class="font-display mt-0.5 text-xl font-bold text-[#0B2B26]" x-text="atsScore + '/100 · ' + atsLabel"></div>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#E6F4F1] text-xs font-extrabold text-[#0F766E]" x-text="atsScore + '%'"></span>
                    </div>

                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-[#F3EFE6]">
                        <div class="h-full rounded-full transition-all duration-300"
                            :class="atsScore >= 85 ? 'bg-[#0D9488]' : (atsScore >= 60 ? 'bg-[#D97706]' : 'bg-rose-500')"
                            :style="`width: ${atsScore}%`"></div>
                    </div>

                    <ul class="mt-4 space-y-2 text-xs">
                        <template x-for="(chk, i) in atsChecks" :key="i">
                            <li class="flex items-center gap-2" :class="chk.ok ? 'text-[#0B2B26]' : 'text-[#0B2B26]/40'">
                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-md text-[10px] font-bold"
                                    :class="chk.ok ? 'bg-[#E6F4F1] text-[#0F766E]' : 'bg-[#F3EFE6] text-[#0B2B26]/40'"
                                    x-text="chk.ok ? '✓' : '·'"></span>
                                <span x-text="chk.label" :class="chk.ok ? 'font-semibold' : ''"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Right: Undo/Redo, Opsi, Share, Deep Forest Download PDF --}}
        <div class="flex items-center gap-1.5 sm:gap-2">
            <div class="hidden items-center rounded-xl border border-[#E6E2D8] bg-white p-0.5 sm:flex">
                <button type="button" @click="undo()" :disabled="!canUndo" title="Undo"
                    class="rounded-lg p-1.5 text-[#0B2B26]/70 transition hover:bg-[#F3EFE6] disabled:opacity-30">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a5 5 0 015 5v2M3 10l4-4m-4 4l4 4"/></svg>
                </button>
                <button type="button" @click="redo()" :disabled="!canRedo" title="Redo"
                    class="rounded-lg p-1.5 text-[#0B2B26]/70 transition hover:bg-[#F3EFE6] disabled:opacity-30">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 10H11a5 5 0 00-5 5v2m15-7l-4-4m4 4l-4 4"/></svg>
                </button>
            </div>

            {{-- More Menu --}}
            <div x-data="{ open: false }" class="relative">
                <button type="button" @click="open = !open"
                    class="inline-flex items-center gap-1 rounded-xl border border-[#E6E2D8] bg-white px-3 py-2 text-xs font-bold text-[#0B2B26] transition hover:bg-[#F3EFE6]">
                    <span class="hidden sm:inline">Opsi</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v.01M12 12v.01M12 19v.01"/></svg>
                </button>
                <div x-show="open" x-cloak @click.outside="open = false"
                    class="absolute right-0 mt-2 w-56 rounded-2xl border border-[#E6E2D8] bg-white p-2 text-xs shadow-2xl">
                    <button type="button" @click="loadSampleData(); open = false" class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-left font-semibold text-[#0B2B26] hover:bg-[#F3EFE6]">
                        Muat Contoh Data CV
                    </button>
                    <a :href="jsonUrl" @click="open = false" class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-left font-semibold text-[#0B2B26] hover:bg-[#F3EFE6]">
                        Export Backup JSON
                    </a>
                    <label class="flex w-full cursor-pointer items-center gap-2 rounded-xl px-3 py-2.5 text-left font-semibold text-[#0B2B26] hover:bg-[#F3EFE6]">
                        Import dari JSON
                        <input type="file" accept=".json,application/json" @change="importJson($event); open = false" class="hidden">
                    </label>
                    <div class="my-1.5 border-t border-[#F3EFE6]"></div>
                    <button type="button" @click="clearAllData(); open = false" class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-left font-semibold text-rose-600 hover:bg-rose-50">
                        Kosongkan Semua Isian
                    </button>
                </div>
            </div>

            {{-- Share Button --}}
            <button type="button" @click="showShareModal = true"
                class="inline-flex items-center gap-1.5 rounded-xl border border-[#E6E2D8] bg-white px-3.5 py-2 text-xs font-bold text-[#0B2B26] transition hover:bg-[#F3EFE6]">
                <span class="h-2 w-2 rounded-full" :class="isPublic ? 'bg-[#0D9488]' : 'bg-[#D6D1C4]'"></span>
                <span class="hidden sm:inline">Bagikan</span>
            </button>

            @guest
                <a href="{{ route('register') }}" class="hidden rounded-xl bg-[#E6F4F1] px-3.5 py-2 text-xs font-bold text-[#0F766E] transition hover:bg-[#d5ece7] xl:inline-flex">
                    Simpan ke Akun
                </a>
            @endguest

            {{-- Primary PDF CTA --}}
            <button type="button" @click="downloadPdf()" :disabled="isExportingPdf"
                class="inline-flex items-center gap-1.5 rounded-xl bg-[#0B2B26] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#0D9488] disabled:opacity-60 sm:px-5">
                <svg x-show="!isExportingPdf" class="h-4 w-4 text-[#FCD34D]" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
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

    {{-- Mobile Switcher --}}
    <div class="flex items-center gap-1.5 border-b border-[#E6E2D8] bg-[#FAFAF7] p-2 lg:hidden">
        <button type="button" @click="mobileView = 'editor'; activeTab = 'content'"
            :class="mobileView === 'editor' && activeTab === 'content' ? 'bg-[#0B2B26] text-white' : 'bg-white text-[#0B2B26]/70 border border-[#E6E2D8]'"
            class="flex-1 rounded-xl py-2 text-xs font-bold transition">
            Isi
        </button>
        <button type="button" @click="mobileView = 'editor'; activeTab = 'design'"
            :class="mobileView === 'editor' && activeTab === 'design' ? 'bg-[#0B2B26] text-white' : 'bg-white text-[#0B2B26]/70 border border-[#E6E2D8]'"
            class="flex-1 rounded-xl py-2 text-xs font-bold transition">
            Desain
        </button>
        <button type="button" @click="mobileView = 'preview'"
            :class="mobileView === 'preview' ? 'bg-[#0B2B26] text-white' : 'bg-white text-[#0B2B26]/70 border border-[#E6E2D8]'"
            class="flex-1 rounded-xl py-2 text-xs font-bold transition">
            Preview A4
        </button>
    </div>

    {{-- ================= MAIN SPLIT-SCREEN WORKSPACE ================= --}}
    <div class="flex min-h-0 flex-1 overflow-hidden">
        {{-- Left Panel --}}
        <aside
            :class="mobileView === 'editor' ? 'flex' : 'hidden lg:flex'"
            class="w-full shrink-0 flex-col border-r border-[#E6E2D8] bg-[#FAFAF7] lg:w-[455px] xl:w-[495px]"
        >
            <div class="flex-1 overflow-y-auto p-4 space-y-3.5">
                {{-- Warm Parchment Contextual Editorial Tip --}}
                <div x-show="activeTab === 'content'" class="flex items-start gap-3 rounded-2xl border border-[#E6DFC9] bg-[#F7F3E6] p-3.5 text-xs leading-relaxed text-[#0B2B26]/85">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-lg bg-[#D97706] text-[10px] font-extrabold text-white">★</span>
                    <div>
                        <span class="font-extrabold text-[#B45309]">Catatan Editor: </span>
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

        {{-- Right Panel: Live A4 Preview Canvas + Deep Forest Floating Dock --}}
        <section
            :class="mobileView === 'preview' ? 'flex' : 'hidden lg:flex'"
            class="editor-canvas-bg relative min-w-0 flex-1 flex-col overflow-hidden"
        >
            <div class="flex-1 overflow-auto p-6 pb-24 sm:p-10 sm:pb-24">
                <div class="mx-auto flex justify-center" :style="`min-height: ${Math.round(1123 * zoom + 40)}px;`">
                    <div
                        class="origin-top transition-transform duration-150"
                        :style="`transform: scale(${zoom}); width: 210mm;`"
                    >
                        <div class="rounded-[3px] shadow-2xl shadow-[#0B2B26]/15 ring-1 ring-[#0B2B26]/12">
                            @include('editor.live-preview')
                        </div>
                    </div>
                </div>
            </div>

            {{-- Deep Forest Floating Preview Dock --}}
            <div class="pointer-events-auto absolute bottom-5 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1.5 rounded-2xl bg-[#0B2B26] px-3 py-2 text-xs font-bold text-white shadow-2xl shadow-[#0B2B26]/35 ring-1 ring-white/15">
                <span class="hidden px-2 text-[11px] font-semibold text-emerald-100/70 sm:inline"
                    x-text="templateSlug === 'ats-classic' ? 'ATS Classic' : (templateSlug === 'modern-minimal' ? 'Modern Minimal' : 'Two-Column')"></span>
                <span class="hidden h-4 w-px bg-white/15 sm:inline"></span>

                <button type="button" @click="zoom = Math.max(0.45, +(zoom - 0.1).toFixed(2))"
                    class="flex h-7 w-7 items-center justify-center rounded-lg text-sm transition hover:bg-white/15" title="Perkecil">−</button>
                <span class="w-11 text-center text-[11px] font-extrabold text-white" x-text="Math.round(zoom * 100) + '%'"></span>
                <button type="button" @click="zoom = Math.min(1.25, +(zoom + 0.1).toFixed(2))"
                    class="flex h-7 w-7 items-center justify-center rounded-lg text-sm transition hover:bg-white/15" title="Perbesar">+</button>
                <button type="button" @click="autoFitZoom()"
                    class="rounded-lg px-2.5 py-1 text-[11px] font-semibold text-emerald-100/80 transition hover:bg-white/15 hover:text-white">Fit</button>

                <span class="h-4 w-px bg-white/15"></span>

                <button type="button" @click="language = language === 'id' ? 'en' : 'id'; markDirty()"
                    class="rounded-lg bg-white/10 px-2.5 py-1 text-[11px] font-extrabold text-[#FCD34D] transition hover:bg-white/20"
                    x-text="language.toUpperCase()" title="Ganti Bahasa Label CV (ID / EN)"></button>

                <button type="button" @click="downloadPdf()" :disabled="isExportingPdf"
                    class="ml-0.5 rounded-xl bg-[#0D9488] px-3.5 py-1.5 text-[11px] font-extrabold text-white transition hover:bg-[#14B8A6] disabled:opacity-60">
                    PDF
                </button>
            </div>
        </section>
    </div>

    {{-- ================= SHARE PUBLIC MODAL ================= --}}
    <div x-show="showShareModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#071E1A]/60 p-4 backdrop-blur-xs">
        <div @click.outside="showShareModal = false" class="w-full max-w-md rounded-2xl border border-[#E6E2D8] bg-white p-7 shadow-2xl">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#0B2B26]">Bagikan CV Online</h2>
                <button type="button" @click="showShareModal = false" class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#F3EFE6] text-[#0B2B26] hover:bg-[#E6E2D8]">&times;</button>
            </div>
            <p class="mt-1.5 text-xs leading-relaxed text-[#0B2B26]/65">Aktifkan tautan publik agar HRD atau klien dapat melihat dan mengunduh CV kamu langsung dari browser.</p>

            <div class="mt-5 space-y-4">
                <label class="flex cursor-pointer items-center justify-between rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] p-4">
                    <div>
                        <div class="text-sm font-bold text-[#0B2B26]">Aktifkan Link Publik</div>
                        <div class="text-xs text-[#0B2B26]/60">Siapa saja yang punya link dapat mengakses CV ini</div>
                    </div>
                    <input type="checkbox" x-model="isPublic" @change="saveNow(false)" class="h-5 w-5 rounded border-[#E6E2D8] text-[#0D9488] focus:ring-[#0D9488]">
                </label>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Custom Slug URL</label>
                    <div class="flex items-center overflow-hidden rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] focus-within:border-[#0D9488] focus-within:bg-white">
                        <span class="bg-[#F3EFE6] px-3.5 py-2.5 text-xs font-semibold text-[#0B2B26]/60">/cv/</span>
                        <input type="text" x-model="slug" @change="saveNow(false)" class="w-full bg-transparent px-3 py-2.5 text-xs font-bold text-[#0B2B26] outline-none">
                    </div>
                </div>

                <div x-show="isPublic" class="rounded-xl border border-[#C5E5DF] bg-[#E6F4F1] p-4">
                    <div class="text-[11px] font-extrabold text-[#0F766E]">Tautan Publik Aktif:</div>
                    <div class="mt-2 flex items-center gap-2">
                        <input type="text" readonly :value="publicUrl" class="w-full rounded-lg border border-[#C5E5DF] bg-white px-3 py-2 text-xs font-mono text-[#0B2B26]">
                        <button type="button" @click="copyPublicLink()" class="shrink-0 rounded-xl bg-[#0B2B26] px-4 py-2 text-xs font-bold text-white hover:bg-[#0D9488]" x-text="copiedPublicUrl ? 'Disalin!' : 'Salin'"></button>
                    </div>
                    <a :href="publicUrl" target="_blank" class="mt-2.5 inline-block text-xs font-extrabold text-[#0F766E] hover:underline">Buka halaman publik &rarr;</a>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" @click="showShareModal = false" class="rounded-xl bg-[#0B2B26] px-6 py-2.5 text-xs font-bold text-white hover:bg-[#0D9488]">Selesai</button>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toastMessage" x-cloak x-transition
        :class="toastType === 'error' ? 'bg-rose-600 text-white' : 'bg-[#0B2B26] text-white'"
        class="fixed bottom-6 left-6 z-50 flex items-center gap-2 rounded-xl px-5 py-3 text-xs font-bold shadow-2xl ring-1 ring-white/10">
        <span class="h-2 w-2 rounded-full" :class="toastType === 'error' ? 'bg-white' : 'bg-[#5EEAD4]'"></span>
        <span x-text="toastMessage"></span>
    </div>
</div>
@endsection
