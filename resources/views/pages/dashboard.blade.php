@extends('layouts.app')

@section('title', 'Dashboard CV Saya — CV Kita')

@section('content')
<div x-data="{ showCreateModal: false }" class="min-h-[calc(100vh-14rem)] bg-[#F5F6F8] py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Header Banner --}}
        <div class="flex flex-col justify-between gap-5 rounded-3xl bg-[#141414] p-7 text-white sm:flex-row sm:items-center sm:p-9">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/90">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#EA4C2A]"></span>
                    Workspace Pribadi
                </span>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">Dashboard CV Saya</h1>
                <p class="mt-1.5 text-sm text-neutral-400">Halo, <strong class="text-white">{{ auth()->user()->name }}</strong>. Kamu memiliki {{ $resumes->count() }} dokumen CV tersimpan.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('templates.index') }}" class="rounded-full bg-white/10 px-5 py-3 text-xs font-bold text-white transition hover:bg-white/20">
                    Jelajahi Template
                </a>
                <button @click="showCreateModal = true" class="inline-flex items-center gap-2 rounded-full bg-[#EA4C2A] px-6 py-3 text-xs font-bold text-white shadow-lg shadow-[#EA4C2A]/25 transition hover:bg-[#D63E1E]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat CV Baru
                </button>
            </div>
        </div>

        {{-- Search Pill --}}
        <div class="mt-7 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('dashboard') }}" class="relative w-full max-w-md">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul CV kamu..."
                    class="w-full rounded-full border border-neutral-200 bg-white py-3 pl-11 pr-5 text-sm text-[#141414] shadow-xs outline-none transition focus:border-[#EA4C2A]">
                <svg class="pointer-events-none absolute left-4 top-3.5 h-4 w-4 text-neutral-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </form>
            <div class="text-xs font-semibold text-neutral-500">
                Menampilkan <strong class="text-[#141414]">{{ $resumes->count() }}</strong> CV
            </div>
        </div>

        {{-- Grid --}}
        @if ($resumes->isEmpty())
            <div class="mt-8 rounded-3xl bg-white p-14 text-center shadow-xs ring-1 ring-black/5">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FCE9E4] text-[#EA4C2A]">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-extrabold text-[#141414]">Belum ada CV tersimpan</h2>
                <p class="mt-1 text-sm text-neutral-500">Mulai buat CV profesional pertamamu hanya dalam hitungan menit.</p>
                <button @click="showCreateModal = true" class="mt-6 rounded-full bg-[#EA4C2A] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#D63E1E]">
                    Buat CV Pertama
                </button>
            </div>
        @else
            <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($resumes as $resume)
                    @php
                        $tpl = $templates->get($resume->template_slug);
                        $accent = $resume->theme_config['accentColor'] ?? '#1e293b';
                    @endphp
                    <div class="group flex flex-col justify-between rounded-3xl bg-white p-6 shadow-xs ring-1 ring-black/5 transition hover:-translate-y-0.5 hover:shadow-xl">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 rounded-full bg-neutral-100 px-3 py-1 text-[11px] font-bold text-neutral-700">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $accent }}"></span>
                                    {{ $tpl?->name ?? $resume->template_slug }}
                                </span>
                                @if ($resume->is_public)
                                    <a href="{{ route('public.resume.show', $resume->slug) }}" target="_blank" class="rounded-full bg-[#DDF4E4] px-3 py-1 text-[11px] font-bold text-emerald-800 hover:bg-emerald-200/70">
                                        Publik · {{ $resume->views_count }}x
                                    </a>
                                @else
                                    <span class="rounded-full bg-neutral-100 px-3 py-1 text-[11px] font-semibold text-neutral-500">Privat</span>
                                @endif
                            </div>

                            <h3 class="mt-4 text-lg font-extrabold text-[#141414] line-clamp-1">
                                <a href="{{ route('resumes.edit', $resume) }}" class="transition group-hover:text-[#EA4C2A]">{{ $resume->title }}</a>
                            </h3>
                            <p class="mt-1 text-xs font-medium text-neutral-500">
                                {{ $resume->content['personal']['fullName'] ?: 'Belum ada nama' }}
                                @if (!empty($resume->content['personal']['jobTitle']))
                                    · {{ $resume->content['personal']['jobTitle'] }}
                                @endif
                            </p>
                            <p class="mt-2.5 text-[11px] text-neutral-400">
                                Diperbarui {{ $resume->updated_at->diffForHumans() }} · {{ strtoupper($resume->language) }}
                            </p>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-neutral-100 pt-4">
                            <a href="{{ route('resumes.edit', $resume) }}" class="flex-1 rounded-full bg-[#141414] px-4 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#EA4C2A]">
                                Edit CV
                            </a>
                            <a href="{{ route('resumes.export.pdf', $resume) }}" class="rounded-full bg-neutral-100 px-3.5 py-2.5 text-xs font-bold text-[#141414] transition hover:bg-neutral-200">
                                PDF
                            </a>
                            <form method="POST" action="{{ route('resumes.duplicate', $resume) }}">
                                @csrf
                                <button type="submit" class="rounded-full bg-neutral-100 px-3 py-2.5 text-xs font-semibold text-neutral-600 transition hover:bg-neutral-200">
                                    Salin
                                </button>
                            </form>
                            <form method="POST" action="{{ route('resumes.destroy', $resume) }}" onsubmit="return confirm('Hapus CV ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-rose-50 px-3 py-2.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-100">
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
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/55 p-4 backdrop-blur-xs">
        <div @click.outside="showCreateModal = false" class="w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-extrabold text-[#141414]">Buat CV Baru</h2>
                <button @click="showCreateModal = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-neutral-100 text-neutral-500 hover:bg-neutral-200">&times;</button>
            </div>

            <form method="POST" action="{{ route('resumes.store') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Judul Dokumen CV</label>
                    <input type="text" name="title" placeholder="Contoh: CV Software Engineer 2027" required
                        class="w-full rounded-2xl border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm outline-none focus:border-[#EA4C2A] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Pilih Template</label>
                    <select name="template_slug" class="w-full rounded-2xl border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm font-semibold outline-none focus:border-[#EA4C2A] focus:bg-white">
                        @foreach ($templates as $tpl)
                            <option value="{{ $tpl->slug }}">{{ $tpl->name }} ({{ $tpl->category }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Isi Awal</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="flex cursor-pointer items-center gap-2 rounded-2xl border border-neutral-200 p-3 text-xs font-bold text-neutral-700 has-[:checked]:border-[#EA4C2A] has-[:checked]:bg-[#FFF2EB]">
                            <input type="radio" name="mode" value="sample" checked class="text-[#EA4C2A]">
                            Contoh Profesional
                        </label>
                        <label class="flex cursor-pointer items-center gap-2 rounded-2xl border border-neutral-200 p-3 text-xs font-bold text-neutral-700 has-[:checked]:border-[#EA4C2A] has-[:checked]:bg-[#FFF2EB]">
                            <input type="radio" name="mode" value="blank" class="text-[#EA4C2A]">
                            Mulai Kosong
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" @click="showCreateModal = false" class="rounded-full bg-neutral-100 px-5 py-2.5 text-xs font-bold text-neutral-600 hover:bg-neutral-200">Batal</button>
                    <button type="submit" class="rounded-full bg-[#EA4C2A] px-6 py-2.5 text-xs font-bold text-white hover:bg-[#D63E1E]">Lanjut ke Editor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
