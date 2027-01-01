@extends('layouts.app')

@section('title', 'Studio: '.$resume->title.' — CV KITA')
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
    class="flex h-screen flex-col overflow-hidden bg-[#F7F7F5]"
>
    {{-- ================= LINEAR/FIGMA-STYLE 56PX TOP CHROME ================= --}}
    <header class="z-30 flex h-14 shrink-0 items-center justify-between gap-2 border-b border-[#09090B]/12 bg-white px-3 sm:px-4">
        {{-- Left: Back + Title + Autosave --}}
        <div class="flex min-w-0 items-center gap-2">
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" title="Kembali"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-[#09090B]/12 bg-[#F7F7F5] text-[#09090B] transition hover:border-[#09090B]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            <div class="min-w-0">
                <input
                    type="text"
                    x-model="title"
                    @input="markDirty()"
                    placeholder="Judul dokumen..."
                    class="w-32 truncate rounded-md border border-transparent px-2.5 py-1 text-xs font-bold text-[#09090B] outline-none transition hover:bg-[#F7F7F5] focus:border-[#0047FF] focus:bg-white sm:w-52"
                >
            </div>

            <div class="hidden items-center gap-1.5 border-l border-[#09090B]/10 pl-3 font-mono-tech text-[10px] font-semibold uppercase text-zinc-500 xl:flex">
                <span class="h-1.5 w-1.5 rounded-full"
                    :class="saveStatus === 'saving' ? 'bg-[#0047FF] animate-pulse' : (saveStatus === 'saved' ? 'bg-emerald-500' : (saveStatus === 'error' ? 'bg-rose-500' : 'bg-amber-500'))"></span>
                <span x-text="saveStatus === 'saving' ? 'SAVING...' : (saveStatus === 'saved' ? ('SAVED' + (lastSavedAt ? ' ' + lastSavedAt : '')) : (saveStatus === 'error' ? 'SAVE ERR' : 'UNSAVED'))"></span>
            </div>
        </div>

        {{-- Center: Precision Mode Toggle + Live Monospace ATS Telemetry --}}
        <div class="hidden items-center gap-2 lg:flex">
            <div class="inline-flex rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-0.5 font-mono-tech text-[11px] font-bold uppercase">
                <button type="button" @click="activeTab = 'content'"
                    :class="activeTab === 'content' ? 'bg-[#09090B] text-white' : 'text-zinc-500 hover:text-[#09090B]'"
                    class="rounded-sm px-4 py-1.5 transition">
                    01 Konten
                </button>
                <button type="button" @click="activeTab = 'design'"
                    :class="activeTab === 'design' ? 'bg-[#09090B] text-white' : 'text-zinc-500 hover:text-[#09090B]'"
                    class="rounded-sm px-4 py-1.5 transition">
                    02 Desain
                </button>
            </div>

            {{-- Live ATS Score Telemetry Button + Popover --}}
            <div class="relative">
                <button type="button" @click="showAtsPopover = !showAtsPopover"
                    :class="atsScore >= 85 ? 'bg-[#09090B] text-[#C8FF00]' : (atsScore >= 60 ? 'bg-[#0047FF] text-white' : 'bg-rose-600 text-white')"
                    class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 font-mono-tech text-[11px] font-bold uppercase transition hover:opacity-90">
                    <span>ATS</span>
                    <span x-text="atsScore + '%'"></span>
                </button>

                <div x-show="showAtsPopover" x-cloak @click.outside="showAtsPopover = false"
                    class="absolute left-1/2 mt-2 w-80 -translate-x-1/2 rounded-lg border border-[#09090B]/18 bg-white p-5 shadow-2xl">
                    <div class="flex items-center justify-between border-b border-[#09090B]/10 pb-3">
                        <div>
                            <div class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">ATS TELEMETRY</div>
                            <div class="font-display mt-0.5 text-lg font-extrabold text-[#09090B]" x-text="atsScore + '/100 · ' + atsLabel"></div>
                        </div>
                        <span class="rounded-sm bg-[#09090B] px-2.5 py-1 font-mono-tech text-xs font-bold text-[#C8FF00]" x-text="atsScore + '%'"></span>
                    </div>

                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-zinc-100">
                        <div class="h-full transition-all duration-300"
                            :class="atsScore >= 85 ? 'bg-[#0047FF]' : (atsScore >= 60 ? 'bg-amber-500' : 'bg-rose-500')"
                            :style="`width: ${atsScore}%`"></div>
                    </div>

                    <ul class="mt-4 space-y-2 text-xs">
                        <template x-for="(chk, i) in atsChecks" :key="i">
                            <li class="flex items-center gap-2" :class="chk.ok ? 'text-[#09090B]' : 'text-zinc-400'">
                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-xs font-mono-tech text-[10px] font-bold"
                                    :class="chk.ok ? 'bg-[#C8FF00] text-[#09090B]' : 'bg-zinc-100 text-zinc-400'"
                                    x-text="chk.ok ? '✓' : '·'"></span>
                                <span x-text="chk.label" :class="chk.ok ? 'font-semibold' : ''"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Right: Undo/Redo, Opsi, Share, Klein-Blue PDF Export --}}
        <div class="flex items-center gap-1.5">
            <div class="hidden items-center rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-0.5 sm:flex">
                <button type="button" @click="undo()" :disabled="!canUndo" title="Undo"
                    class="rounded-sm p-1.5 text-zinc-600 transition hover:bg-white disabled:opacity-30">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a5 5 0 015 5v2M3 10l4-4m-4 4l4 4"/></svg>
                </button>
                <button type="button" @click="redo()" :disabled="!canRedo" title="Redo"
                    class="rounded-sm p-1.5 text-zinc-600 transition hover:bg-white disabled:opacity-30">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 10H11a5 5 0 00-5 5v2m15-7l-4-4m4 4l-4 4"/></svg>
                </button>
            </div>

            {{-- More Menu --}}
            <div x-data="{ open: false }" class="relative">
                <button type="button" @click="open = !open"
                    class="inline-flex items-center gap-1 rounded-md border border-[#09090B]/12 bg-white px-2.5 py-1.5 font-mono-tech text-[11px] font-bold uppercase text-[#09090B] transition hover:border-[#09090B]">
                    <span class="hidden sm:inline">Opsi</span>
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v.01M12 12v.01M12 19v.01"/></svg>
                </button>
                <div x-show="open" x-cloak @click.outside="open = false"
                    class="absolute right-0 mt-1.5 w-56 rounded-lg border border-[#09090B]/15 bg-white p-1.5 text-xs shadow-2xl">
                    <button type="button" @click="loadSampleData(); open = false" class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left font-semibold text-[#09090B] hover:bg-[#F7F7F5]">
                        Muat Contoh Data CV
                    </button>
                    <a :href="jsonUrl" @click="open = false" class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left font-semibold text-[#09090B] hover:bg-[#F7F7F5]">
                        Export Backup JSON
                    </a>
                    <label class="flex w-full cursor-pointer items-center gap-2 rounded-md px-3 py-2 text-left font-semibold text-[#09090B] hover:bg-[#F7F7F5]">
                        Import dari JSON
                        <input type="file" accept=".json,application/json" @change="importJson($event); open = false" class="hidden">
                    </label>
                    <div class="my-1 border-t border-zinc-100"></div>
                    <button type="button" @click="clearAllData(); open = false" class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left font-semibold text-rose-600 hover:bg-rose-50">
                        Kosongkan Semua Isian
                    </button>
                </div>
            </div>

            {{-- Share --}}
            <button type="button" @click="showShareModal = true"
                class="inline-flex items-center gap-1.5 rounded-md border border-[#09090B]/12 bg-white px-3 py-1.5 font-mono-tech text-[11px] font-bold uppercase text-[#09090B] transition hover:border-[#09090B]">
                <span class="h-1.5 w-1.5 rounded-full" :class="isPublic ? 'bg-[#0047FF]' : 'bg-zinc-300'"></span>
                <span class="hidden sm:inline">Share</span>
            </button>

            @guest
                <a href="{{ route('register') }}" class="hidden rounded-md border border-[#0047FF]/30 bg-[#0047FF]/5 px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-[#0047FF] transition hover:bg-[#0047FF]/10 xl:inline-flex">
                    Save Akun
                </a>
            @endguest

            {{-- Klein-Blue Export PDF --}}
            <button type="button" @click="downloadPdf()" :disabled="isExportingPdf"
                class="inline-flex items-center gap-1.5 rounded-md bg-[#0047FF] px-3.5 py-1.5 font-mono-tech text-[11px] font-bold uppercase tracking-wider text-white transition hover:bg-[#09090B] disabled:opacity-60 sm:px-4">
                <svg x-show="isExportingPdf" x-cloak class="h-3.5 w-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span x-text="isExportingPdf ? 'RENDERING...' : 'UNDUH PDF ↗'"></span>
            </button>
        </div>
    </header>

    {{-- Mobile Switcher --}}
    <div class="flex items-center gap-1 border-b border-[#09090B]/12 bg-white p-1.5 font-mono-tech text-[11px] font-bold uppercase lg:hidden">
        <button type="button" @click="mobileView = 'editor'; activeTab = 'content'"
            :class="mobileView === 'editor' && activeTab === 'content' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'"
            class="flex-1 rounded-sm py-2 transition">01 Konten</button>
        <button type="button" @click="mobileView = 'editor'; activeTab = 'design'"
            :class="mobileView === 'editor' && activeTab === 'design' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'"
            class="flex-1 rounded-sm py-2 transition">02 Desain</button>
        <button type="button" @click="mobileView = 'preview'"
            :class="mobileView === 'preview' ? 'bg-[#09090B] text-[#C8FF00]' : 'bg-[#F7F7F5] text-zinc-600'"
            class="flex-1 rounded-sm py-2 transition">Preview A4</button>
    </div>

    {{-- ================= MAIN SPLIT STUDIO WORKSPACE ================= --}}
    <div class="flex min-h-0 flex-1 overflow-hidden">
        {{-- Left Inspector --}}
        <aside
            :class="mobileView === 'editor' ? 'flex' : 'hidden lg:flex'"
            class="w-full shrink-0 flex-col border-r border-[#09090B]/12 bg-[#F7F7F5] lg:w-[450px] xl:w-[485px]"
        >
            <div class="flex-1 overflow-y-auto p-3.5 space-y-3">
                {{-- Technical Tip Callout --}}
                <div x-show="activeTab === 'content'" class="flex items-start gap-2.5 rounded-md border border-[#09090B]/12 bg-white p-3 text-xs leading-relaxed text-zinc-600">
                    <span class="mt-0.5 shrink-0 rounded-xs bg-[#C8FF00] px-1.5 py-0.5 font-mono-tech text-[9.5px] font-bold uppercase text-[#09090B]">TIP</span>
                    <span x-text="currentSectionTip"></span>
                </div>

                <div x-show="activeTab === 'content'">
                    @include('editor.content-forms')
                </div>
                <div x-show="activeTab === 'design'" x-cloak>
                    @include('editor.design-panel')
                </div>
            </div>
        </aside>

        {{-- Right Drafting Stage + Carbon Floating Command Dock --}}
        <section
            :class="mobileView === 'preview' ? 'flex' : 'hidden lg:flex'"
            class="editor-canvas-bg relative min-w-0 flex-1 flex-col overflow-hidden"
        >
            <div class="flex-1 overflow-auto p-6 pb-24 sm:p-10 sm:pb-24">
                <div class="mx-auto flex flex-col items-center" :style="`min-height: ${Math.round(1123 * zoom + 56)}px;`">
                    <div class="origin-top transition-transform duration-150" :style="`transform: scale(${zoom}); width: 210mm;`">
                        {{-- Subtle Drafting Spec Above Paper --}}
                        <div class="mb-2 flex items-center justify-between font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-500">
                            <span>SHEET // A4 PORTRAIT</span>
                            <span x-text="'210 × 297 MM · ' + templateSlug.toUpperCase()"></span>
                        </div>
                        <div class="shadow-2xl shadow-black/20 ring-1 ring-[#09090B]/15">
                            @include('editor.live-preview')
                        </div>
                    </div>
                </div>
            </div>

            {{-- Carbon Floating Command Dock --}}
            <div class="pointer-events-auto absolute bottom-5 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1 rounded-md bg-[#09090B] px-2.5 py-1.5 font-mono-tech text-[11px] font-bold text-white shadow-2xl ring-1 ring-white/15">
                <button type="button" @click="zoom = Math.max(0.45, +(zoom - 0.1).toFixed(2))"
                    class="flex h-7 w-7 items-center justify-center rounded-sm text-sm hover:bg-white/15" title="Perkecil">−</button>
                <span class="w-11 text-center text-[11px]" x-text="Math.round(zoom * 100) + '%'"></span>
                <button type="button" @click="zoom = Math.min(1.25, +(zoom + 0.1).toFixed(2))"
                    class="flex h-7 w-7 items-center justify-center rounded-sm text-sm hover:bg-white/15" title="Perbesar">+</button>
                <button type="button" @click="autoFitZoom()"
                    class="rounded-sm px-2 py-1 text-[10px] text-zinc-400 hover:bg-white/15 hover:text-white">FIT</button>

                <span class="mx-1 h-4 w-px bg-white/15"></span>

                <button type="button" @click="language = language === 'id' ? 'en' : 'id'; markDirty()"
                    class="rounded-sm bg-white/10 px-2.5 py-1 text-[10px] text-[#C8FF00] hover:bg-white/20"
                    x-text="language.toUpperCase()" title="Bahasa Label CV"></button>

                <button type="button" @click="downloadPdf()" :disabled="isExportingPdf"
                    class="ml-1 rounded-sm bg-[#0047FF] px-3 py-1 text-[10px] font-bold text-white hover:bg-[#1e5bff] disabled:opacity-60">
                    PDF ↗
                </button>
            </div>
        </section>
    </div>

    {{-- ================= SHARE MODAL ================= --}}
    <div x-show="showShareModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-xs">
        <div @click.outside="showShareModal = false" class="w-full max-w-md rounded-lg border border-[#09090B]/20 bg-white p-7 shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#09090B]/10 pb-4">
                <div>
                    <div class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-[#0047FF]">PUBLIC ROUTE</div>
                    <h2 class="font-display text-2xl font-extrabold text-[#09090B]">Bagikan CV Online</h2>
                </div>
                <button type="button" @click="showShareModal = false" class="rounded-md border border-zinc-200 px-2.5 py-1 text-sm font-bold text-zinc-500 hover:bg-zinc-100">&times;</button>
            </div>

            <div class="mt-5 space-y-4">
                <label class="flex cursor-pointer items-center justify-between rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3.5">
                    <div>
                        <div class="text-xs font-bold text-[#09090B]">Aktifkan Tautan Publik</div>
                        <div class="text-[11px] text-zinc-500">HRD bisa melihat & mengunduh PDF langsung</div>
                    </div>
                    <input type="checkbox" x-model="isPublic" @change="saveNow(false)" class="h-4 w-4 rounded border-zinc-300 text-[#0047FF] focus:ring-[#0047FF]">
                </label>

                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Custom Slug</label>
                    <div class="flex items-center overflow-hidden rounded-md border border-[#09090B]/15 bg-[#F7F7F5] focus-within:border-[#0047FF] focus-within:bg-white">
                        <span class="bg-zinc-100 px-3 py-2 font-mono-tech text-xs text-zinc-500">/cv/</span>
                        <input type="text" x-model="slug" @change="saveNow(false)" class="w-full bg-transparent px-2.5 py-2 font-mono-tech text-xs font-bold text-[#09090B] outline-none">
                    </div>
                </div>

                <div x-show="isPublic" class="rounded-md border border-[#09090B]/15 bg-[#09090B] p-4 text-white">
                    <div class="font-mono-tech text-[10px] font-bold uppercase text-[#C8FF00]">LIVE PUBLIC URL</div>
                    <div class="mt-2 flex items-center gap-2">
                        <input type="text" readonly :value="publicUrl" class="w-full rounded-sm bg-white/10 px-2.5 py-1.5 font-mono-tech text-[11px] text-white outline-none">
                        <button type="button" @click="copyPublicLink()" class="shrink-0 rounded-sm bg-[#C8FF00] px-3 py-1.5 font-mono-tech text-[10px] font-bold uppercase text-[#09090B]" x-text="copiedPublicUrl ? 'COPIED' : 'COPY'"></button>
                    </div>
                    <a :href="publicUrl" target="_blank" class="mt-2.5 inline-block font-mono-tech text-[11px] font-bold text-[#C8FF00] hover:underline">Buka Halaman Publik ↗</a>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" @click="showShareModal = false" class="rounded-md bg-[#09090B] px-5 py-2 font-mono-tech text-[11px] font-bold uppercase text-white hover:bg-[#0047FF]">Selesai</button>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toastMessage" x-cloak x-transition
        :class="toastType === 'error' ? 'bg-rose-600 text-white' : 'bg-[#09090B] text-white'"
        class="fixed bottom-6 left-6 z-50 flex items-center gap-2 rounded-md px-4 py-2.5 font-mono-tech text-[11px] font-bold shadow-2xl ring-1 ring-white/15">
        <span class="h-1.5 w-1.5 rounded-full" :class="toastType === 'error' ? 'bg-white' : 'bg-[#C8FF00]'"></span>
        <span x-text="toastMessage"></span>
    </div>
</div>
@endsection
