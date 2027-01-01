@extends('layouts.app')

@section('title', 'Dashboard CV Saya — CV Kita')

@section('content')
<div x-data="{ showCreateModal: false }" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Dashboard CV Saya</h1>
            <p class="mt-1 text-sm text-slate-500">Halo, {{ auth()->user()->name }}. Kelola, duplikasi, atau unduh semua versi CV kamu di sini.</p>
        </div>

        <div class="flex items-center gap-2.5">
            <button @click="showCreateModal = true" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Buat CV Baru
            </button>
        </div>
    </div>

    {{-- Search & stats --}}
    <div class="mt-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <form method="GET" action="{{ route('dashboard') }}" class="relative w-full max-w-sm">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul CV..."
                class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
            <svg class="pointer-events-none absolute left-3.5 top-3 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </form>
        <div class="text-xs font-medium text-slate-500">
            Total: <strong class="text-slate-900">{{ $resumes->count() }}</strong> dokumen CV
        </div>
    </div>

    {{-- Resume grid --}}
    @if ($resumes->isEmpty())
        <div class="mt-10 rounded-2xl border-2 border-dashed border-slate-200 bg-white p-12 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h2 class="mt-4 text-lg font-bold text-slate-900">Belum ada CV tersimpan</h2>
            <p class="mt-1 text-sm text-slate-500">Mulai buat CV pertamamu dengan contoh data profesional atau dari kertas kosong.</p>
            <button @click="showCreateModal = true" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-600">
                Buat CV Pertama
            </button>
        </div>
    @else
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($resumes as $resume)
                @php
                    $tpl = $templates->get($resume->template_slug);
                    $accent = $resume->theme_config['accentColor'] ?? '#1e293b';
                @endphp
                <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-indigo-200 hover:shadow-md">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="h-3 w-3 shrink-0 rounded-full" style="background-color: {{ $accent }}"></span>
                                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                                    {{ $tpl?->name ?? $resume->template_slug }}
                                </span>
                            </div>
                            @if ($resume->is_public)
                                <a href="{{ route('public.resume.show', $resume->slug) }}" target="_blank" class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200 hover:bg-emerald-100">
                                    Publik · {{ $resume->views_count }} views
                                </a>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-500">Privat</span>
                            @endif
                        </div>

                        <h3 class="mt-3.5 text-base font-bold text-slate-900 line-clamp-1">
                            <a href="{{ route('resumes.edit', $resume) }}" class="hover:text-indigo-600">{{ $resume->title }}</a>
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $resume->content['personal']['fullName'] ?: 'Belum ada nama' }}
                            @if (!empty($resume->content['personal']['jobTitle']))
                                · {{ $resume->content['personal']['jobTitle'] }}
                            @endif
                        </p>
                        <p class="mt-2 text-[11px] text-slate-400">
                            Diperbarui {{ $resume->updated_at->diffForHumans() }} · Bahasa {{ strtoupper($resume->language) }}
                        </p>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                        <a href="{{ route('resumes.edit', $resume) }}" class="flex-1 rounded-xl bg-slate-900 px-3 py-2 text-center text-xs font-bold text-white transition hover:bg-indigo-600">
                            Edit CV
                        </a>
                        <a href="{{ route('resumes.export.pdf', $resume) }}" title="Unduh PDF" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                            PDF
                        </a>
                        <form method="POST" action="{{ route('resumes.duplicate', $resume) }}">
                            @csrf
                            <button type="submit" title="Duplikasi CV" class="rounded-xl border border-slate-200 px-2.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                                Salin
                            </button>
                        </form>
                        <form method="POST" action="{{ route('resumes.destroy', $resume) }}" onsubmit="return confirm('Hapus CV ini secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus CV" class="rounded-xl border border-rose-200 px-2.5 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Create Modal --}}
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
        <div @click.outside="showCreateModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold text-slate-900">Buat CV Baru</h2>
                <button @click="showCreateModal = false" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700">&times;</button>
            </div>

            <form method="POST" action="{{ route('resumes.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">Judul Dokumen CV</label>
                    <input type="text" name="title" placeholder="Contoh: CV Backend Laravel 2027" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">Pilih Template Awal</label>
                    <select name="template_slug" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500">
                        @foreach ($templates as $tpl)
                            <option value="{{ $tpl->slug }}">{{ $tpl->name }} ({{ $tpl->category }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">Isi Awal</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 p-3 text-xs font-semibold text-slate-700 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/50">
                            <input type="radio" name="mode" value="sample" checked class="text-indigo-600">
                            Contoh Data Siap Edit
                        </label>
                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 p-3 text-xs font-semibold text-slate-700 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/50">
                            <input type="radio" name="mode" value="blank" class="text-indigo-600">
                            Mulai Kosong
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCreateModal = false" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2 text-xs font-bold text-white hover:bg-indigo-600">Lanjut ke Editor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
