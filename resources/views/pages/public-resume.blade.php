@extends('layouts.app')

@section('title', ($resume->content['personal']['fullName'] ?? $resume->title).' — CV Kita')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div class="min-h-screen editor-canvas-bg pb-24">
    {{-- Top Minimal Bar --}}
    <div class="no-print sticky top-0 z-30 border-b border-[#E6E2D8] bg-[#FAFAF7]/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#0B2B26] text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1z"/>
                    </svg>
                </span>
                <span class="font-display text-lg font-bold text-[#0B2B26]">CV <em class="text-[#0D9488]">Kita</em></span>
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('resumes.quick-start', ['template' => $resume->template_slug]) }}" class="hidden rounded-xl border border-[#E6E2D8] bg-white px-4 py-2 text-xs font-bold text-[#0B2B26] transition hover:bg-[#F3EFE6] sm:inline-flex">
                    Pakai Template Ini
                </a>
                <a href="{{ route('public.resume.pdf', $resume->slug) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-[#0B2B26] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#0D9488]">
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
        <div class="rounded-sm shadow-2xl shadow-[#0B2B26]/15 ring-1 ring-[#0B2B26]/10">
            @include('templates.render', [
                'resume' => $resume,
                'fontStack' => $fontStack,
            ])
        </div>
    </div>

    {{-- Deep Forest Floating Dock --}}
    <div class="no-print fixed bottom-6 left-1/2 z-40 flex -translate-x-1/2 items-center gap-2 rounded-2xl bg-[#0B2B26] px-4 py-2.5 text-xs font-semibold text-white shadow-2xl ring-1 ring-white/10">
        <span class="hidden text-emerald-100/70 sm:inline">{{ $resume->content['personal']['fullName'] ?: $resume->title }}</span>
        <span class="hidden h-4 w-px bg-white/15 sm:inline"></span>
        <button type="button" onclick="window.print()" class="rounded-lg px-3 py-1.5 text-emerald-100 transition hover:bg-white/10">Cetak</button>
        <a href="{{ route('public.resume.pdf', $resume->slug) }}" class="rounded-xl bg-[#0D9488] px-4 py-1.5 font-bold text-white transition hover:bg-[#14B8A6]">Unduh PDF</a>
    </div>
</div>
@endsection
