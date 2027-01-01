@extends('layouts.app')

@section('title', ($resume->content['personal']['fullName'] ?? $resume->title).' — CV KITA')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div class="min-h-screen editor-canvas-bg pb-24">
    <div class="no-print sticky top-0 z-30 border-b border-[#09090B]/12 bg-[#F7F7F5]/95 backdrop-blur-md">
        <div class="mx-auto flex h-14 max-w-5xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-[#09090B] font-mono-tech text-[11px] font-bold text-[#C8FF00]">CK</span>
                <span class="font-display text-base font-extrabold tracking-tight text-[#09090B]">CV<span class="text-[#0047FF]">—</span>KITA</span>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('resumes.quick-start', ['template' => $resume->template_slug]) }}" class="hidden rounded-md border border-[#09090B]/15 bg-white px-3.5 py-1.5 text-xs font-bold text-[#09090B] hover:border-[#09090B] sm:inline-flex">
                    Pakai Template Ini
                </a>
                <a href="{{ route('public.resume.pdf', $resume->slug) }}" class="inline-flex items-center gap-1.5 rounded-md bg-[#0047FF] px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#09090B]">
                    Unduh PDF ↗
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto mt-8 flex justify-center overflow-x-auto px-4">
        <div class="shadow-2xl shadow-black/20 ring-1 ring-[#09090B]/15">
            @include('templates.render', [
                'resume' => $resume,
                'fontStack' => $fontStack,
            ])
        </div>
    </div>

    <div class="no-print fixed bottom-5 left-1/2 z-40 flex -translate-x-1/2 items-center gap-2 rounded-md bg-[#09090B] px-3.5 py-2 font-mono-tech text-[11px] font-semibold text-white shadow-2xl ring-1 ring-white/15">
        <span class="h-1.5 w-1.5 rounded-full bg-[#C8FF00]"></span>
        <span class="hidden text-zinc-400 sm:inline">{{ strtoupper($resume->content['personal']['fullName'] ?: $resume->title) }}</span>
        <span class="hidden h-3.5 w-px bg-white/15 sm:inline"></span>
        <button type="button" onclick="window.print()" class="rounded px-2.5 py-1 text-zinc-300 hover:bg-white/10">PRINT</button>
        <a href="{{ route('public.resume.pdf', $resume->slug) }}" class="rounded bg-[#0047FF] px-3 py-1 font-bold text-white hover:bg-[#1e5bff]">PDF ↗</a>
    </div>
</div>
@endsection
