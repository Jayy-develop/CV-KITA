@extends('layouts.app')

@section('title', ($resume->content['personal']['fullName'] ?? $resume->title).' — CV Kita')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div class="min-h-screen editor-canvas-bg pb-24">
    {{-- Top Minimal Bar --}}
    <div class="no-print sticky top-0 z-30 border-b border-neutral-200/80 bg-white/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#141414] text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </span>
                <span class="text-lg font-extrabold tracking-tight text-[#141414]">cv<span class="text-[#EA4C2A]">kita</span></span>
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('resumes.quick-start', ['template' => $resume->template_slug]) }}" class="hidden rounded-full bg-neutral-100 px-4 py-2 text-xs font-bold text-[#141414] transition hover:bg-neutral-200 sm:inline-flex">
                    Pakai Template Ini
                </a>
                <a href="{{ route('public.resume.pdf', $resume->slug) }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#EA4C2A] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#D63E1E]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Paper Sheet --}}
    <div class="mx-auto mt-8 flex justify-center overflow-x-auto px-4">
        <div class="rounded-sm shadow-2xl ring-1 ring-black/10">
            @include('templates.render', [
                'resume' => $resume,
                'fontStack' => $fontStack,
            ])
        </div>
    </div>

    {{-- Floating Obsidian Pill Bar --}}
    <div class="no-print fixed bottom-6 left-1/2 z-40 flex -translate-x-1/2 items-center gap-2 rounded-full bg-[#141414] px-4 py-2.5 text-xs font-semibold text-white shadow-2xl">
        <span class="hidden text-neutral-400 sm:inline">{{ $resume->content['personal']['fullName'] ?: $resume->title }}</span>
        <span class="hidden h-4 w-px bg-white/15 sm:inline"></span>
        <button type="button" onclick="window.print()" class="rounded-full px-3 py-1 text-neutral-200 transition hover:bg-white/10">Cetak</button>
        <a href="{{ route('public.resume.pdf', $resume->slug) }}" class="rounded-full bg-[#EA4C2A] px-4 py-1.5 font-bold text-white transition hover:bg-[#D63E1E]">Unduh PDF</a>
    </div>
</div>
@endsection
