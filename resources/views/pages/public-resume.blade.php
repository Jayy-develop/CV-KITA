@extends('layouts.app')

@php
    $pubName = trim((string) ($resume->content['personal']['fullName'] ?? '')) ?: $resume->title;
    $pubRole = trim((string) ($resume->content['personal']['jobTitle'] ?? ''));
    $pubSummary = trim((string) ($resume->content['summary'] ?? ''));
    $pubDesc = $pubSummary !== ''
        ? \Illuminate\Support\Str::limit($pubSummary, 155)
        : 'Lihat dan unduh CV online '.$pubName.($pubRole ? ' ('.$pubRole.')' : '').' yang dibuat dengan CV Kita.';
@endphp

@section('title', $pubName.($pubRole ? ' — '.$pubRole : '').' | CV Kita')
@section('meta_description', $pubDesc)
@section('og_type', 'profile')
@section('hide_nav', true)
@section('hide_footer', true)

@push('schema')
@php
    $siteUrl = rtrim((string) config('app.url', 'https://cvkita.biz.id'), '/');
    $personSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfilePage',
        'url' => $siteUrl.'/cv/'.$resume->slug,
        'mainEntity' => array_filter([
            '@type' => 'Person',
            'name' => $pubName,
            'jobTitle' => $pubRole ?: null,
            'description' => $pubSummary ?: null,
        ]),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($personSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="min-h-screen editor-canvas-bg pb-24">
    <div class="no-print sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur-xl">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="group inline-flex items-center">
                <x-brand-logo size="sm" />
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('resumes.quick-start', ['template' => $resume->template_slug]) }}" class="hidden rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50 sm:inline-flex">
                    Pakai Template Ini
                </a>
                <a href="{{ route('public.resume.pdf', $resume->slug) }}" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-2 text-xs font-bold text-white shadow-md shadow-blue-600/20 transition hover:shadow-lg">
                    Unduh PDF
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto mt-8 flex justify-center overflow-x-auto px-4">
        <div class="rounded-sm shadow-2xl shadow-slate-900/15 ring-1 ring-slate-900/5">
            @include('templates.render', [
                'resume' => $resume,
                'fontStack' => $fontStack,
            ])
        </div>
    </div>

    <div class="no-print fixed bottom-5 left-1/2 z-40 flex -translate-x-1/2 items-center gap-2 rounded-full bg-slate-900/95 px-4 py-2.5 text-xs font-semibold text-white shadow-2xl backdrop-blur-md">
        <span class="hidden text-slate-300 sm:inline">{{ $resume->content['personal']['fullName'] ?: $resume->title }}</span>
        <span class="hidden h-4 w-px bg-white/15 sm:inline"></span>
        <button type="button" onclick="window.print()" class="rounded-full px-3 py-1 text-slate-200 hover:bg-white/10">Cetak</button>
        <a href="{{ route('public.resume.pdf', $resume->slug) }}" class="rounded-full bg-blue-600 px-4 py-1.5 font-bold text-white hover:bg-blue-500">Unduh PDF</a>
    </div>
</div>
@endsection
