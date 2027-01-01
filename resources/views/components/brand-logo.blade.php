@props([
    'size' => 'md',
    'showText' => true,
    'dark' => false,
])

@php
    $boxClass = match ($size) {
        'sm' => 'h-8 w-8',
        'lg' => 'h-10 w-10',
        default => 'h-9 w-9',
    };
    $textClass = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-xl',
        default => 'text-lg',
    };
    $gradId = 'ckg-'.\Illuminate\Support\Str::random(5);
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <svg class="{{ $boxClass }} shrink-0 drop-shadow-xs transition-transform duration-200 group-hover:scale-105" viewBox="0 0 64 64" fill="none" aria-hidden="true">
        <defs>
            <linearGradient id="{{ $gradId }}" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#2563EB"/>
                <stop offset="100%" stop-color="#4F46E5"/>
            </linearGradient>
        </defs>
        <rect width="64" height="64" rx="16" fill="url(#{{ $gradId }})"/>
        <path d="M40 12H49C50.6569 12 52 13.3431 52 15V24L40 12Z" fill="#34D399"/>
        <path d="M31 20H21.5C16.8056 20 13 23.8056 13 28.5V35.5C13 40.1944 16.8056 44 21.5 44H31" stroke="#FFFFFF" stroke-width="6.5" stroke-linecap="round"/>
        <path d="M36.5 23.5V44" stroke="#93C5FD" stroke-width="6.5" stroke-linecap="round"/>
        <path d="M49.5 26L39.5 34.5L49.5 43.5" stroke="#FFFFFF" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>

    @if ($showText)
        <span class="font-display {{ $textClass }} font-extrabold tracking-tight {{ $dark ? 'text-white' : 'text-slate-900' }}">
            CV <span class="{{ $dark ? 'text-sky-300' : 'text-blue-600' }}">Kita</span>
        </span>
    @endif
</span>
