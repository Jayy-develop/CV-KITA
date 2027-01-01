@extends('layouts.app')

@section('title', ($resume->content['personal']['fullName'] ?? $resume->title).' — CV Kita')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div class="min-h-screen editor-canvas-bg pb-14">
    {{-- Top Action Bar --}}
    <div class="no-print sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-extrabold text-slate-900">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900 text-xs font-bold text-white">CK</span>
                <span>CV <span class="text-indigo-600">Kita</span></span>
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('resumes.quick-start', ['template' => $resume->template_slug]) }}" class="hidden rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 sm:inline-flex">
                    Buat CV Seperti Ini
                </a>
                <a href="{{ route('public.resume.pdf', $resume->slug) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-indigo-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Paper Wrapper --}}
    <div class="mx-auto mt-8 flex justify-center overflow-x-auto px-4">
        <div class="rounded-sm shadow-2xl ring-1 ring-slate-300/80">
            @include('templates.render', [
                'resume' => $resume,
                'fontStack' => $fontStack,
            ])
        </div>
    </div>
</div>
@endsection
