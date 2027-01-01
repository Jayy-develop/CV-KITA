@extends('layouts.app')

@section('title', 'Galeri Template CV — CV Kita')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Galeri Template CV</h1>
            <p class="mt-1.5 text-sm text-slate-600">Pilih desain yang paling sesuai dengan industri dan posisi yang kamu lamar.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach ($categories as $cat)
                <a href="{{ route('templates.index', $cat === 'Semua' ? [] : ['category' => $cat]) }}"
                    class="rounded-xl px-4 py-2 text-xs font-semibold transition {{ $activeCategory === $cat ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="mt-8 grid gap-7 md:grid-cols-3">
        @foreach ($templates as $tpl)
            <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs transition hover:border-indigo-300 hover:shadow-lg">
                <div class="relative flex h-64 items-center justify-center bg-slate-100/90 p-6">
                    @if ($tpl->badge)
                        <span class="absolute right-3.5 top-3.5 rounded-full bg-white px-2.5 py-1 text-[10px] font-bold text-slate-700 shadow-xs ring-1 ring-slate-200">{{ $tpl->badge }}</span>
                    @endif
                    <div class="flex h-48 w-36 flex-col overflow-hidden rounded-sm bg-white shadow-lg ring-1 ring-slate-200">
                        @if ($tpl->slug === 'two-column')
                            <div class="grid h-full grid-cols-12">
                                <div class="col-span-4 p-2 space-y-2" style="background-color: {{ $tpl->default_accent }}">
                                    <div class="mx-auto h-6 w-6 rounded-full bg-white/30"></div>
                                    <div class="h-1.5 w-full rounded bg-white/80"></div>
                                    <div class="h-1 w-3/4 rounded bg-white/50"></div>
                                    <div class="space-y-1 pt-2">
                                        <div class="h-1 w-full rounded bg-white/40"></div>
                                        <div class="h-1 w-4/5 rounded bg-white/40"></div>
                                        <div class="h-1 w-3/5 rounded bg-white/40"></div>
                                    </div>
                                </div>
                                <div class="col-span-8 p-2.5 space-y-2">
                                    <div class="h-1.5 w-14 rounded" style="background-color: {{ $tpl->default_accent }}"></div>
                                    <div class="h-1 w-full rounded bg-slate-200"></div>
                                    <div class="h-1 w-5/6 rounded bg-slate-200"></div>
                                    <div class="pt-1 h-1.5 w-16 rounded" style="background-color: {{ $tpl->default_accent }}"></div>
                                    <div class="h-1 w-full rounded bg-slate-200"></div>
                                    <div class="h-1 w-11/12 rounded bg-slate-200"></div>
                                    <div class="h-1 w-3/4 rounded bg-slate-200"></div>
                                </div>
                            </div>
                        @else
                            @if ($tpl->slug === 'modern-minimal')
                                <div class="h-1.5 w-full" style="background-color: {{ $tpl->default_accent }}"></div>
                            @endif
                            <div class="p-3 space-y-2.5">
                                <div class="{{ $tpl->slug === 'ats-classic' ? 'border-b-2 pb-1.5' : '' }}" style="border-color: {{ $tpl->default_accent }}">
                                    <div class="h-2.5 w-20 rounded bg-slate-900"></div>
                                    <div class="mt-1 h-1.5 w-14 rounded" style="background-color: {{ $tpl->default_accent }}; opacity: 0.65;"></div>
                                </div>
                                <div class="space-y-1">
                                    <div class="h-1.5 w-12 rounded bg-slate-700"></div>
                                    <div class="h-1 w-full rounded bg-slate-200"></div>
                                    <div class="h-1 w-5/6 rounded bg-slate-200"></div>
                                </div>
                                <div class="space-y-1">
                                    <div class="h-1.5 w-16 rounded bg-slate-700"></div>
                                    <div class="h-1 w-full rounded bg-slate-200"></div>
                                    <div class="h-1 w-11/12 rounded bg-slate-200"></div>
                                    <div class="h-1 w-4/5 rounded bg-slate-200"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-900">{{ $tpl->name }}</h2>
                        <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-[11px] font-semibold text-indigo-700">{{ $tpl->category }}</span>
                    </div>
                    <p class="mt-2 flex-1 text-xs leading-relaxed text-slate-600">{{ $tpl->description }}</p>

                    <div class="mt-5 grid grid-cols-2 gap-2">
                        <a href="{{ route('resumes.quick-start', ['template' => $tpl->slug]) }}"
                            class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-indigo-600">
                            Pakai (Contoh)
                        </a>
                        <a href="{{ route('resumes.quick-start', ['template' => $tpl->slug, 'blank' => 1]) }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                            Mulai Kosong
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
