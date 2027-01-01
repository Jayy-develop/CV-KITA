@extends('layouts.app')

@section('title', 'Dashboard — CV KITA')

@section('content')
<div x-data="{ showCreateModal: false }" class="min-h-[calc(100vh-8rem)] bg-[#F7F7F5]">
    {{-- Top Architectural Header Strip --}}
    <div class="carbon-grid-bg border-b border-white/10 text-white">
        <div class="mx-auto flex max-w-[1440px] flex-col justify-between gap-6 px-4 py-10 sm:px-6 md:flex-row md:items-end lg:px-8">
            <div>
                <div class="inline-flex items-center gap-2 font-mono-tech text-[11px] font-semibold uppercase tracking-widest text-[#C8FF00]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#C8FF00]"></span>
                    VAULT // {{ auth()->user()->name }}
                </div>
                <h1 class="font-display mt-2 text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">Dokumen CV Tersimpan</h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('templates.index') }}" class="rounded-md border border-white/20 px-4 py-2.5 font-mono-tech text-[11px] font-bold uppercase tracking-wider text-white transition hover:bg-white/10">
                    Templates
                </a>
                <button @click="showCreateModal = true" class="inline-flex items-center gap-2 rounded-md bg-[#0047FF] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#1a5bff]">
                    + Buat CV Baru
                </button>
            </div>
        </div>
    </div>

    {{-- Search & Count Strip --}}
    <div class="border-b border-[#09090B]/12 bg-white">
        <div class="mx-auto flex max-w-[1440px] flex-col justify-between gap-3 px-4 py-3.5 sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('dashboard') }}" class="relative w-full max-w-md">
                <input type="text" name="q" value="{{ $search }}" placeholder="Filter judul CV..."
                    class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] py-2 pl-9 pr-4 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                <svg class="pointer-events-none absolute left-3 top-2.5 h-3.5 w-3.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </form>
            <div class="font-mono-tech text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                TOTAL: <strong class="text-[#09090B]">{{ str_pad((string) $resumes->count(), 2, '0', STR_PAD_LEFT) }}</strong> DOKUMEN
            </div>
        </div>
    </div>

    {{-- Grid --}}
    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        @if ($resumes->isEmpty())
            <div class="rounded-lg border border-dashed border-[#09090B]/25 bg-white p-14 text-center">
                <div class="font-mono-tech text-xs font-bold uppercase tracking-widest text-zinc-400">EMPTY VAULT</div>
                <h2 class="font-display mt-2 text-2xl font-extrabold text-[#09090B]">Belum ada dokumen CV</h2>
                <button @click="showCreateModal = true" class="mt-5 rounded-md bg-[#09090B] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#0047FF]">
                    + Buat Dokumen Pertama
                </button>
            </div>
        @else
            <div class="grid border-l border-t border-[#09090B]/12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($resumes as $idx => $resume)
                    @php
                        $tpl = $templates->get($resume->template_slug);
                        $accent = $resume->theme_config['accentColor'] ?? '#09090B';
                    @endphp
                    <div class="group flex flex-col justify-between border-b border-r border-[#09090B]/12 bg-white p-6 transition hover:bg-[#FAFAFA]">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">
                                    <span class="h-2.5 w-2.5 rounded-xs" style="background-color: {{ $accent }}"></span>
                                    {{ $tpl?->name ?? $resume->template_slug }}
                                </span>
                                @if ($resume->is_public)
                                    <a href="{{ route('public.resume.show', $resume->slug) }}" target="_blank" class="rounded-sm bg-[#C8FF00] px-2 py-0.5 font-mono-tech text-[10px] font-bold uppercase text-[#09090B]">
                                        LIVE · {{ $resume->views_count }}x
                                    </a>
                                @else
                                    <span class="rounded-sm bg-zinc-100 px-2 py-0.5 font-mono-tech text-[10px] font-bold uppercase text-zinc-500">PRIVATE</span>
                                @endif
                            </div>

                            <h3 class="font-display mt-4 text-xl font-extrabold tracking-tight text-[#09090B] line-clamp-1">
                                <a href="{{ route('resumes.edit', $resume) }}" class="group-hover:text-[#0047FF]">{{ $resume->title }}</a>
                            </h3>
                            <p class="mt-1 text-xs font-medium text-zinc-500">
                                {{ $resume->content['personal']['fullName'] ?: 'Tanpa Nama' }}
                                @if (!empty($resume->content['personal']['jobTitle']))
                                    — {{ $resume->content['personal']['jobTitle'] }}
                                @endif
                            </p>
                            <div class="mt-3 font-mono-tech text-[10px] uppercase tracking-wider text-zinc-400">
                                UPDATED {{ $resume->updated_at->diffForHumans() }} · LANG {{ strtoupper($resume->language) }}
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-[#09090B]/10 pt-4">
                            <a href="{{ route('resumes.edit', $resume) }}" class="flex-1 rounded-md bg-[#09090B] px-3.5 py-2 text-center text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#0047FF]">
                                Edit ↗
                            </a>
                            <a href="{{ route('resumes.export.pdf', $resume) }}" class="rounded-md border border-[#09090B]/15 px-3 py-2 font-mono-tech text-[11px] font-bold text-[#09090B] hover:border-[#09090B]">
                                PDF
                            </a>
                            <form method="POST" action="{{ route('resumes.duplicate', $resume) }}">
                                @csrf
                                <button type="submit" class="rounded-md border border-[#09090B]/15 px-3 py-2 text-xs font-semibold text-zinc-600 hover:border-[#09090B] hover:text-[#09090B]">
                                    Salin
                                </button>
                            </form>
                            <form method="POST" action="{{ route('resumes.destroy', $resume) }}" onsubmit="return confirm('Hapus CV ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-xs">
        <div @click.outside="showCreateModal = false" class="w-full max-w-md rounded-lg border border-[#09090B]/20 bg-white p-7 shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#09090B]/10 pb-4">
                <div>
                    <div class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-[#0047FF]">NEW DOCUMENT</div>
                    <h2 class="font-display text-2xl font-extrabold text-[#09090B]">Buat CV Baru</h2>
                </div>
                <button @click="showCreateModal = false" class="rounded-md border border-zinc-200 px-2.5 py-1 text-sm font-bold text-zinc-500 hover:bg-zinc-100">&times;</button>
            </div>

            <form method="POST" action="{{ route('resumes.store') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Judul Dokumen</label>
                    <input type="text" name="title" placeholder="CV Backend Engineer 2027" required
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Template</label>
                    <select name="template_slug" class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-semibold outline-none focus:border-[#0047FF] focus:bg-white">
                        @foreach ($templates as $tpl)
                            <option value="{{ $tpl->slug }}">{{ $tpl->name }} ({{ $tpl->category }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Mode Awal</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="flex cursor-pointer items-center gap-2 rounded-md border border-[#09090B]/15 p-3 text-xs font-bold text-[#09090B] has-[:checked]:border-[#0047FF] has-[:checked]:bg-[#0047FF]/5">
                            <input type="radio" name="mode" value="sample" checked class="text-[#0047FF]">
                            Contoh Profesional
                        </label>
                        <label class="flex cursor-pointer items-center gap-2 rounded-md border border-[#09090B]/15 p-3 text-xs font-bold text-[#09090B] has-[:checked]:border-[#0047FF] has-[:checked]:bg-[#0047FF]/5">
                            <input type="radio" name="mode" value="blank" class="text-[#0047FF]">
                            Kertas Kosong
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" @click="showCreateModal = false" class="rounded-md border border-zinc-200 px-4 py-2 text-xs font-bold text-zinc-600 hover:bg-zinc-100">Batal</button>
                    <button type="submit" class="rounded-md bg-[#0047FF] px-5 py-2 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#09090B]">Buka Studio ↗</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
