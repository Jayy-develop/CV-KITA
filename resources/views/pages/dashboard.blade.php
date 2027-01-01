@extends('layouts.app')

@section('title', 'CV Saya — CV Kita')
@section('robots', 'noindex, nofollow')

@section('content')
<div x-data="{ showCreateModal: false }" class="min-h-[calc(100vh-8rem)] bg-[#F8FAFC] py-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Luminous Gradient Greeting Banner --}}
        <div class="flex flex-col justify-between gap-6 rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-600 to-blue-700 p-7 text-white shadow-xl shadow-blue-600/20 md:flex-row md:items-center sm:p-9">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-xl font-extrabold text-white ring-1 ring-white/25 backdrop-blur-xs">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="text-xs font-semibold text-blue-100">Halo, selamat datang kembali · {{ $resumes->count() }} CV tersimpan</div>
                    <h1 class="mt-0.5 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ auth()->user()->name }}</h1>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form method="GET" action="{{ route('dashboard') }}" class="relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari CV kamu..."
                        class="w-48 rounded-full border border-white/25 bg-white/15 py-2.5 pl-9 pr-4 text-xs font-medium text-white placeholder-blue-100/80 outline-none backdrop-blur-xs focus:bg-white/25 sm:w-56">
                    <svg class="pointer-events-none absolute left-3 top-3 h-3.5 w-3.5 text-blue-100" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>

                <a href="{{ route('ai.builder') }}" class="inline-flex items-center gap-1.5 rounded-full border border-white/30 bg-white/15 px-4 py-2.5 text-xs font-extrabold text-white backdrop-blur-xs transition hover:-translate-y-0.5 hover:bg-white/25">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
                    Buat pakai AI
                </a>

                <button @click="showCreateModal = true" class="inline-flex items-center gap-1.5 rounded-full bg-white px-5 py-2.5 text-xs font-extrabold text-blue-700 shadow-md transition hover:-translate-y-0.5 hover:bg-blue-50">
                    + Buat CV Baru
                </button>
            </div>
        </div>

        {{-- Visual CV Cards Grid --}}
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            {{-- Ghost Create Card --}}
            <button type="button" @click="showCreateModal = true"
                class="group flex min-h-[345px] flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-300/90 bg-white/70 p-6 text-center transition hover:-translate-y-1 hover:border-blue-400 hover:bg-white hover:shadow-xl hover:shadow-blue-900/5">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl font-bold text-blue-600 transition group-hover:scale-105 group-hover:bg-blue-600 group-hover:text-white">+</span>
                <span class="mt-4 text-base font-extrabold text-slate-900">Buat CV Baru</span>
                <span class="mt-1 text-xs font-medium text-slate-400">Kertas A4 · Gratis PDF</span>
            </button>

            @foreach ($resumes as $resume)
                @php
                    $tpl = $templates->get($resume->template_slug);
                    $accent = $resume->theme_config['accentColor'] ?? '#2563EB';
                    $p = $resume->content['personal'] ?? [];
                    $firstExp = $resume->content['experiences'][0] ?? null;
                    $firstSkills = $resume->content['skills'][0]['items'] ?? '';
                @endphp
                <div class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-xs transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-slate-200/70">
                    {{-- Real Live Mini A4 Thumbnail Stage --}}
                    <div class="soft-stage-bg relative flex h-56 items-stretch justify-center overflow-hidden border-b border-slate-100 p-4">
                        <div class="flex w-44 overflow-hidden rounded-md bg-white shadow-md ring-1 ring-slate-900/5 transition duration-200 group-hover:scale-[1.03]">
                            @if ($resume->template_slug === 'two-column')
                                <div class="grid w-full grid-cols-12 text-[6.5px] leading-snug">
                                    <div class="col-span-4 p-2 text-white" style="background-color: {{ $accent }}">
                                        <div class="font-extrabold leading-tight line-clamp-2">{{ $p['fullName'] ?: 'Nama' }}</div>
                                        <div class="mt-0.5 text-[5.5px] opacity-80 line-clamp-2">{{ $p['jobTitle'] ?? '' }}</div>
                                        @if ($firstSkills)
                                            <div class="mt-2 border-t border-white/20 pt-1 text-[5px] opacity-85 line-clamp-3">{{ $firstSkills }}</div>
                                        @endif
                                    </div>
                                    <div class="col-span-8 p-2.5 space-y-1.5">
                                        @if (!empty($resume->content['summary']))
                                            <div class="border-b pb-0.5 font-bold uppercase text-[6px]" style="color: {{ $accent }}; border-color: {{ $accent }}">Profil</div>
                                            <p class="text-slate-500 line-clamp-3">{{ $resume->content['summary'] }}</p>
                                        @endif
                                        @if ($firstExp)
                                            <div class="border-b pb-0.5 font-bold uppercase text-[6px]" style="color: {{ $accent }}; border-color: {{ $accent }}">Pengalaman</div>
                                            <div class="font-bold text-slate-900 line-clamp-1">{{ $firstExp['role'] ?? '' }}</div>
                                            <div class="text-slate-500 line-clamp-1">{{ $firstExp['company'] ?? '' }}</div>
                                        @endif
                                    </div>
                                </div>
                            @elseif ($resume->template_slug === 'modern-minimal')
                                <div class="w-full text-[6.5px] leading-snug">
                                    <div class="h-1.5 w-full" style="background-color: {{ $accent }}"></div>
                                    <div class="p-2.5 space-y-1.5">
                                        <div class="border-b border-slate-100 pb-1.5">
                                            <div class="text-[8.5px] font-extrabold text-slate-900 line-clamp-1">{{ $p['fullName'] ?: 'Nama Lengkap' }}</div>
                                            <div class="font-bold line-clamp-1" style="color: {{ $accent }}">{{ $p['jobTitle'] ?? '' }}</div>
                                        </div>
                                        @if ($firstExp)
                                            <div class="border-l-2 border-slate-200 pl-1.5">
                                                <div class="font-bold text-slate-900 line-clamp-1">{{ $firstExp['role'] ?? '' }}</div>
                                                <div class="text-slate-500 line-clamp-1">{{ $firstExp['company'] ?? '' }}</div>
                                            </div>
                                        @endif
                                        @if ($firstSkills)
                                            <div class="pt-0.5 text-[5.5px] text-slate-500 line-clamp-2">{{ $firstSkills }}</div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="w-full p-2.5 text-[6.5px] leading-snug space-y-1.5">
                                    <div class="border-b-2 pb-1.5" style="border-color: {{ $accent }}">
                                        <div class="text-[8.5px] font-extrabold line-clamp-1" style="color: {{ $accent }}">{{ $p['fullName'] ?: 'Nama Lengkap' }}</div>
                                        <div class="text-slate-500 line-clamp-1">{{ $p['jobTitle'] ?? '' }}</div>
                                    </div>
                                    @if (!empty($resume->content['summary']))
                                        <p class="text-slate-500 line-clamp-3">{{ $resume->content['summary'] }}</p>
                                    @endif
                                    @if ($firstExp)
                                        <div>
                                            <div class="border-b border-slate-200 font-bold uppercase text-[6px]" style="color: {{ $accent }}">Pengalaman</div>
                                            <div class="mt-0.5 font-bold text-slate-900 line-clamp-1">{{ $firstExp['role'] ?? '' }}</div>
                                            <div class="text-slate-500 line-clamp-1">{{ $firstExp['company'] ?? '' }}</div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- Hover Overlay --}}
                        <div class="absolute inset-0 flex items-center justify-center gap-2 bg-slate-900/55 opacity-0 backdrop-blur-[2px] transition group-hover:opacity-100">
                            <a href="{{ route('resumes.edit', $resume) }}" class="rounded-full bg-white px-4 py-2 text-xs font-extrabold text-slate-900 shadow-md hover:bg-blue-600 hover:text-white">
                                Edit CV
                            </a>
                            <a href="{{ route('resumes.export.pdf', $resume) }}" class="rounded-full bg-white/20 px-3.5 py-2 text-xs font-bold text-white ring-1 ring-white/40 backdrop-blur-xs hover:bg-white/30">
                                PDF
                            </a>
                        </div>

                        @if ($resume->is_public)
                            <a href="{{ route('public.resume.show', $resume->slug) }}" target="_blank"
                               class="absolute right-3 top-3 rounded-full bg-emerald-500 px-2.5 py-0.5 text-[10px] font-bold text-white shadow-sm">
                                Publik · {{ $resume->views_count }}x
                            </a>
                        @endif
                    </div>

                    {{-- Footer --}}
                    <div class="flex flex-1 flex-col justify-between p-4">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-sm font-extrabold text-slate-900 line-clamp-1">
                                    <a href="{{ route('resumes.edit', $resume) }}" class="hover:text-blue-600">{{ $resume->title }}</a>
                                </h2>
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $accent }}"></span>
                            </div>
                            <div class="mt-1 flex items-center justify-between text-[11px] text-slate-400">
                                <span>{{ $tpl?->name ?? $resume->template_slug }}</span>
                                <span>{{ $resume->updated_at->diffForHumans(null, true) }}</span>
                            </div>
                        </div>

                        <div class="mt-3.5 flex items-center justify-between border-t border-slate-100 pt-3">
                            <a href="{{ route('resumes.edit', $resume) }}" class="text-xs font-bold text-blue-600 hover:underline">Edit CV →</a>
                            <div class="flex items-center gap-1">
                                <form method="POST" action="{{ route('resumes.duplicate', $resume) }}">
                                    @csrf
                                    <button type="submit" class="rounded-full px-2.5 py-1 text-[11px] font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-900">Salin</button>
                                </form>
                                <form method="POST" action="{{ route('resumes.destroy', $resume) }}" onsubmit="return confirm('Hapus CV ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full px-2.5 py-1 text-[11px] font-semibold text-rose-500 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
        <div @click.outside="showCreateModal = false" class="w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h2 class="text-xl font-extrabold text-slate-900">Buat CV Baru</h2>
                <button @click="showCreateModal = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200">&times;</button>
            </div>

            <form method="POST" action="{{ route('resumes.store') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">Judul CV</label>
                    <input type="text" name="title" placeholder="Contoh: CV Lamaran Kerja 2027" required
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">Pilih Gaya CV</label>
                    <select name="template_slug" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold outline-none focus:border-blue-500 focus:bg-white">
                        @foreach ($templates as $tpl)
                            <option value="{{ $tpl->slug }}">{{ $tpl->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <label class="flex cursor-pointer items-center gap-2 rounded-2xl border border-slate-200 p-3 text-xs font-bold text-slate-700 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                        <input type="radio" name="mode" value="sample" checked class="text-blue-600">
                        Isi Contoh Siap Edit
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 rounded-2xl border border-slate-200 p-3 text-xs font-bold text-slate-700 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                        <input type="radio" name="mode" value="blank" class="text-blue-600">
                        Mulai Kosong
                    </label>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCreateModal = false" class="rounded-full bg-slate-100 px-5 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                    <button type="submit" class="rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-2.5 text-xs font-bold text-white shadow-md">Lanjut Edit →</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
