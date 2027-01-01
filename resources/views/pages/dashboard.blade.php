@extends('layouts.app')

@section('title', 'Dashboard CV Saya — CV Kita')

@section('content')
<div x-data="{ showCreateModal: false }" class="min-h-[calc(100vh-14rem)] bg-[#FAFAF7] py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Deep Forest Editorial Workspace Banner --}}
        <div class="forest-grid-bg flex flex-col justify-between gap-6 rounded-2xl p-7 text-white shadow-lg sm:flex-row sm:items-center sm:p-9">
            <div>
                <span class="inline-flex items-center gap-2 rounded-lg bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    Arsip Dokumen Karier
                </span>
                <h1 class="font-display mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Dashboard CV Saya</h1>
                <p class="mt-1.5 text-sm text-emerald-100/75">Halo, <strong class="text-white">{{ auth()->user()->name }}</strong>. Kamu mengelola {{ $resumes->count() }} dokumen CV aktif.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('templates.index') }}" class="rounded-xl border border-white/20 bg-white/5 px-5 py-3 text-xs font-bold text-white transition hover:bg-white/15">
                    Koleksi Template
                </a>
                <button @click="showCreateModal = true" class="inline-flex items-center gap-2 rounded-xl bg-[#0D9488] px-5 py-3 text-xs font-bold text-white shadow-md transition hover:bg-[#14B8A6]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat CV Baru
                </button>
            </div>
        </div>

        {{-- Search Bar --}}
        <div class="mt-7 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('dashboard') }}" class="relative w-full max-w-md">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul dokumen CV..."
                    class="w-full rounded-xl border border-[#E6E2D8] bg-white py-2.5 pl-10 pr-4 text-sm text-[#0B2B26] outline-none transition focus:border-[#0D9488]">
                <svg class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-[#0B2B26]/40" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </form>
            <div class="text-xs font-semibold text-[#0B2B26]/60">
                Total: <strong class="text-[#0B2B26]">{{ $resumes->count() }}</strong> dokumen
            </div>
        </div>

        {{-- Grid --}}
        @if ($resumes->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-[#D6D1C4] bg-white p-14 text-center">
                <h2 class="font-display text-2xl font-bold text-[#0B2B26]">Belum ada CV tersimpan</h2>
                <p class="mt-1.5 text-sm text-[#0B2B26]/60">Mulai rakit CV profesional pertamamu dengan live preview A4.</p>
                <button @click="showCreateModal = true" class="mt-6 rounded-xl bg-[#0B2B26] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#0D9488]">
                    Buat CV Pertama
                </button>
            </div>
        @else
            <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($resumes as $resume)
                    @php
                        $tpl = $templates->get($resume->template_slug);
                        $accent = $resume->theme_config['accentColor'] ?? '#0B2B26';
                    @endphp
                    <div class="group flex flex-col justify-between rounded-2xl border border-[#E6E2D8] bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-[#0D9488]/50 hover:shadow-xl hover:shadow-[#0B2B26]/5">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 rounded-lg bg-[#F3EFE6] px-2.5 py-1 text-[11px] font-bold text-[#0B2B26]">
                                    <span class="h-2.5 w-2.5 rounded-sm" style="background-color: {{ $accent }}"></span>
                                    {{ $tpl?->name ?? $resume->template_slug }}
                                </span>
                                @if ($resume->is_public)
                                    <a href="{{ route('public.resume.show', $resume->slug) }}" target="_blank" class="rounded-lg bg-[#E6F4F1] px-2.5 py-1 text-[11px] font-bold text-[#0F766E] hover:bg-[#d2ece7]">
                                        Publik · {{ $resume->views_count }}x
                                    </a>
                                @else
                                    <span class="rounded-lg bg-[#FAFAF7] px-2.5 py-1 text-[11px] font-semibold text-[#0B2B26]/45 border border-[#E6E2D8]">Privat</span>
                                @endif
                            </div>

                            <h3 class="font-display mt-4 text-xl font-bold text-[#0B2B26] line-clamp-1">
                                <a href="{{ route('resumes.edit', $resume) }}" class="transition group-hover:text-[#0D9488]">{{ $resume->title }}</a>
                            </h3>
                            <p class="mt-1 text-xs font-medium text-[#0B2B26]/65">
                                {{ $resume->content['personal']['fullName'] ?: 'Belum ada nama' }}
                                @if (!empty($resume->content['personal']['jobTitle']))
                                    · {{ $resume->content['personal']['jobTitle'] }}
                                @endif
                            </p>
                            <p class="mt-2.5 text-[11px] text-[#0B2B26]/45">
                                Diperbarui {{ $resume->updated_at->diffForHumans() }} · Bahasa {{ strtoupper($resume->language) }}
                            </p>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-[#F3EFE6] pt-4">
                            <a href="{{ route('resumes.edit', $resume) }}" class="flex-1 rounded-xl bg-[#0B2B26] px-4 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#0D9488]">
                                Buka Editor
                            </a>
                            <a href="{{ route('resumes.export.pdf', $resume) }}" class="rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-3.5 py-2.5 text-xs font-bold text-[#0B2B26] transition hover:bg-[#F3EFE6]">
                                PDF
                            </a>
                            <form method="POST" action="{{ route('resumes.duplicate', $resume) }}">
                                @csrf
                                <button type="submit" class="rounded-xl border border-[#E6E2D8] bg-white px-3 py-2.5 text-xs font-semibold text-[#0B2B26]/70 transition hover:bg-[#F3EFE6]">
                                    Salin
                                </button>
                            </form>
                            <form method="POST" action="{{ route('resumes.destroy', $resume) }}" onsubmit="return confirm('Hapus CV ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-100">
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
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#071E1A]/60 p-4 backdrop-blur-xs">
        <div @click.outside="showCreateModal = false" class="w-full max-w-md rounded-2xl border border-[#E6E2D8] bg-white p-7 shadow-2xl">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#0B2B26]">Dokumen CV Baru</h2>
                <button @click="showCreateModal = false" class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#F3EFE6] text-[#0B2B26] hover:bg-[#E6E2D8]">&times;</button>
            </div>

            <form method="POST" action="{{ route('resumes.store') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Judul Dokumen</label>
                    <input type="text" name="title" placeholder="Contoh: CV Software Engineer 2027" required
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-4 py-3 text-sm outline-none focus:border-[#0D9488] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Template Awal</label>
                    <select name="template_slug" class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-4 py-3 text-sm font-semibold outline-none focus:border-[#0D9488] focus:bg-white">
                        @foreach ($templates as $tpl)
                            <option value="{{ $tpl->slug }}">{{ $tpl->name }} ({{ $tpl->category }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Isi Awal</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#E6E2D8] p-3 text-xs font-bold text-[#0B2B26] has-[:checked]:border-[#0D9488] has-[:checked]:bg-[#E6F4F1]">
                            <input type="radio" name="mode" value="sample" checked class="text-[#0D9488]">
                            Contoh Profesional
                        </label>
                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#E6E2D8] p-3 text-xs font-bold text-[#0B2B26] has-[:checked]:border-[#0D9488] has-[:checked]:bg-[#E6F4F1]">
                            <input type="radio" name="mode" value="blank" class="text-[#0D9488]">
                            Kertas Kosong
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" @click="showCreateModal = false" class="rounded-xl border border-[#E6E2D8] px-5 py-2.5 text-xs font-bold text-[#0B2B26]/70 hover:bg-[#F3EFE6]">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#0B2B26] px-6 py-2.5 text-xs font-bold text-white hover:bg-[#0D9488]">Buka Editor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
