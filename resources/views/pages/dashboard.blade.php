@extends('layouts.app')

@section('title', 'Workspace — CV KITA')

@section('content')
<div x-data="{ showCreateModal: false }" class="min-h-[calc(100vh-8rem)] bg-[#F7F7F5]">
    {{-- Slim Carbon Workspace Top Bar --}}
    <div class="carbon-grid-bg border-b border-white/10 text-white">
        <div class="mx-auto flex max-w-[1440px] flex-col justify-between gap-4 px-4 py-7 sm:px-6 md:flex-row md:items-center lg:px-8">
            <div class="flex items-center gap-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-md bg-[#0047FF] font-display text-lg font-extrabold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-[#C8FF00]">WORKSPACE · {{ str_pad((string) $resumes->count(), 2, '0', STR_PAD_LEFT) }} CV</div>
                    <h1 class="font-display text-2xl font-extrabold tracking-tight">{{ auth()->user()->name }}</h1>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form method="GET" action="{{ route('dashboard') }}" class="relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari CV..."
                        class="w-44 rounded-md border border-white/15 bg-white/5 py-2 pl-8 pr-3 text-xs text-white placeholder-zinc-400 outline-none focus:border-[#C8FF00] sm:w-56">
                    <svg class="pointer-events-none absolute left-2.5 top-2.5 h-3.5 w-3.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>

                <button @click="showCreateModal = true" class="inline-flex items-center gap-1.5 rounded-md bg-[#0047FF] px-4 py-2 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#C8FF00] hover:text-[#09090B]">
                    + Buat CV
                </button>
            </div>
        </div>
    </div>

    {{-- Visual CV Cards Grid --}}
    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            {{-- Ghost Create Card (Figma/Framer style) --}}
            <button type="button" @click="showCreateModal = true"
                class="group flex min-h-[340px] flex-col items-center justify-center rounded-lg border-2 border-dashed border-[#09090B]/20 bg-white/60 p-6 text-center transition hover:border-[#0047FF] hover:bg-white">
                <span class="flex h-12 w-12 items-center justify-center rounded-md bg-[#09090B] text-xl font-bold text-[#C8FF00] transition group-hover:scale-105 group-hover:bg-[#0047FF] group-hover:text-white">+</span>
                <span class="font-display mt-4 text-base font-extrabold text-[#09090B]">Dokumen Baru</span>
                <span class="mt-1 font-mono-tech text-[10px] uppercase tracking-wider text-zinc-400">A4 · ATS READY</span>
            </button>

            @foreach ($resumes as $resume)
                @php
                    $tpl = $templates->get($resume->template_slug);
                    $accent = $resume->theme_config['accentColor'] ?? '#09090B';
                    $p = $resume->content['personal'] ?? [];
                    $firstExp = $resume->content['experiences'][0] ?? null;
                    $firstSkills = $resume->content['skills'][0]['items'] ?? '';
                @endphp
                <div class="group flex flex-col overflow-hidden rounded-lg border border-[#09090B]/12 bg-white shadow-xs transition hover:-translate-y-0.5 hover:border-[#09090B]/35 hover:shadow-xl">
                    {{-- Real Live Mini A4 Thumbnail Stage --}}
                    <div class="swiss-drafting-bg relative flex h-56 items-stretch justify-center overflow-hidden border-b border-[#09090B]/10 p-4">
                        {{-- Mini Paper --}}
                        <div class="flex w-44 overflow-hidden rounded-[2px] bg-white shadow-lg ring-1 ring-[#09090B]/15 transition duration-200 group-hover:scale-[1.03]">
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
                                            <p class="text-zinc-500 line-clamp-3">{{ $resume->content['summary'] }}</p>
                                        @endif
                                        @if ($firstExp)
                                            <div class="border-b pb-0.5 font-bold uppercase text-[6px]" style="color: {{ $accent }}; border-color: {{ $accent }}">Pengalaman</div>
                                            <div class="font-bold text-[#09090B] line-clamp-1">{{ $firstExp['role'] ?? '' }}</div>
                                            <div class="text-zinc-500 line-clamp-1">{{ $firstExp['company'] ?? '' }}</div>
                                        @endif
                                    </div>
                                </div>
                            @elseif ($resume->template_slug === 'modern-minimal')
                                <div class="w-full text-[6.5px] leading-snug">
                                    <div class="h-1.5 w-full" style="background-color: {{ $accent }}"></div>
                                    <div class="p-2.5 space-y-1.5">
                                        <div class="border-b border-zinc-100 pb-1.5">
                                            <div class="text-[8.5px] font-extrabold text-[#09090B] line-clamp-1">{{ $p['fullName'] ?: 'Nama Lengkap' }}</div>
                                            <div class="font-bold line-clamp-1" style="color: {{ $accent }}">{{ $p['jobTitle'] ?? '' }}</div>
                                        </div>
                                        @if ($firstExp)
                                            <div class="border-l-2 border-zinc-200 pl-1.5">
                                                <div class="font-bold text-[#09090B] line-clamp-1">{{ $firstExp['role'] ?? '' }}</div>
                                                <div class="text-zinc-500 line-clamp-1">{{ $firstExp['company'] ?? '' }}</div>
                                            </div>
                                        @endif
                                        @if ($firstSkills)
                                            <div class="pt-0.5 text-[5.5px] text-zinc-500 line-clamp-2">{{ $firstSkills }}</div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="w-full p-2.5 text-[6.5px] leading-snug space-y-1.5">
                                    <div class="border-b-2 pb-1.5" style="border-color: {{ $accent }}">
                                        <div class="text-[8.5px] font-extrabold line-clamp-1" style="color: {{ $accent }}">{{ $p['fullName'] ?: 'Nama Lengkap' }}</div>
                                        <div class="text-zinc-500 line-clamp-1">{{ $p['jobTitle'] ?? '' }}</div>
                                    </div>
                                    @if (!empty($resume->content['summary']))
                                        <p class="text-zinc-500 line-clamp-3">{{ $resume->content['summary'] }}</p>
                                    @endif
                                    @if ($firstExp)
                                        <div>
                                            <div class="border-b border-zinc-200 font-bold uppercase text-[6px]" style="color: {{ $accent }}">Pengalaman</div>
                                            <div class="mt-0.5 font-bold text-[#09090B] line-clamp-1">{{ $firstExp['role'] ?? '' }}</div>
                                            <div class="text-zinc-500 line-clamp-1">{{ $firstExp['company'] ?? '' }}</div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- Hover Quick Overlay --}}
                        <div class="absolute inset-0 flex items-center justify-center gap-2 bg-[#09090B]/70 opacity-0 backdrop-blur-[1px] transition group-hover:opacity-100">
                            <a href="{{ route('resumes.edit', $resume) }}" class="rounded-md bg-[#C8FF00] px-3.5 py-2 font-mono-tech text-[11px] font-bold uppercase text-[#09090B] hover:bg-white">
                                Edit ↗
                            </a>
                            <a href="{{ route('resumes.export.pdf', $resume) }}" class="rounded-md bg-white/15 px-3 py-2 font-mono-tech text-[11px] font-bold uppercase text-white ring-1 ring-white/25 hover:bg-white/25">
                                PDF
                            </a>
                        </div>

                        {{-- Status Pill --}}
                        @if ($resume->is_public)
                            <a href="{{ route('public.resume.show', $resume->slug) }}" target="_blank"
                               class="absolute right-2.5 top-2.5 rounded-xs bg-[#09090B] px-2 py-0.5 font-mono-tech text-[9.5px] font-bold uppercase text-[#C8FF00]">
                                LIVE · {{ $resume->views_count }}
                            </a>
                        @endif
                    </div>

                    {{-- Clean Card Footer --}}
                    <div class="flex flex-1 flex-col justify-between p-4">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="font-display text-sm font-extrabold text-[#09090B] line-clamp-1">
                                    <a href="{{ route('resumes.edit', $resume) }}" class="hover:text-[#0047FF]">{{ $resume->title }}</a>
                                </h2>
                                <span class="h-2.5 w-2.5 shrink-0 rounded-xs" style="background-color: {{ $accent }}"></span>
                            </div>
                            <div class="mt-1 flex items-center justify-between font-mono-tech text-[10px] text-zinc-400">
                                <span>{{ $tpl?->name ?? $resume->template_slug }}</span>
                                <span>{{ $resume->updated_at->diffForHumans(null, true) }}</span>
                            </div>
                        </div>

                        <div class="mt-3.5 flex items-center justify-between border-t border-zinc-100 pt-3">
                            <a href="{{ route('resumes.edit', $resume) }}" class="font-mono-tech text-[11px] font-bold uppercase text-[#0047FF] hover:underline">Buka Studio ↗</a>
                            <div class="flex items-center gap-1.5">
                                <form method="POST" action="{{ route('resumes.duplicate', $resume) }}">
                                    @csrf
                                    <button type="submit" title="Duplikasi" class="rounded px-2 py-1 font-mono-tech text-[10px] font-bold uppercase text-zinc-500 hover:bg-zinc-100 hover:text-[#09090B]">Salin</button>
                                </form>
                                <form method="POST" action="{{ route('resumes.destroy', $resume) }}" onsubmit="return confirm('Hapus CV ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" class="rounded px-2 py-1 font-mono-tech text-[10px] font-bold uppercase text-rose-500 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-xs">
        <div @click.outside="showCreateModal = false" class="w-full max-w-md rounded-lg border border-[#09090B]/20 bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-zinc-100 pb-3.5">
                <h2 class="font-display text-xl font-extrabold text-[#09090B]">Dokumen Baru</h2>
                <button @click="showCreateModal = false" class="rounded px-2 py-0.5 text-sm font-bold text-zinc-400 hover:bg-zinc-100">&times;</button>
            </div>

            <form method="POST" action="{{ route('resumes.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Judul CV</label>
                    <input type="text" name="title" placeholder="CV Software Engineer" required
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2.5 text-sm outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase text-zinc-500">Template</label>
                    <select name="template_slug" class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3 py-2.5 text-sm font-semibold outline-none focus:border-[#0047FF] focus:bg-white">
                        @foreach ($templates as $tpl)
                            <option value="{{ $tpl->slug }}">{{ $tpl->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <label class="flex cursor-pointer items-center gap-2 rounded-md border border-[#09090B]/15 p-2.5 text-xs font-bold has-[:checked]:border-[#0047FF] has-[:checked]:bg-[#0047FF]/5">
                        <input type="radio" name="mode" value="sample" checked class="text-[#0047FF]">
                        Isi Contoh
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 rounded-md border border-[#09090B]/15 p-2.5 text-xs font-bold has-[:checked]:border-[#0047FF] has-[:checked]:bg-[#0047FF]/5">
                        <input type="radio" name="mode" value="blank" class="text-[#0047FF]">
                        Kosong
                    </label>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCreateModal = false" class="rounded-md border border-zinc-200 px-4 py-2 text-xs font-bold text-zinc-600">Batal</button>
                    <button type="submit" class="rounded-md bg-[#0047FF] px-5 py-2 text-xs font-bold uppercase text-white hover:bg-[#09090B]">Buat ↗</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
