@props([
    'size' => 'md', // sm | md | lg
    'showText' => true,
    'dark' => false,
])

@php
    $boxClass = match ($size) {
        'sm' => 'h-7 w-7',
        'lg' => 'h-10 w-10',
        default => 'h-8 w-8',
    };
    $textClass = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-xl',
        default => 'text-lg',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <svg class="{{ $boxClass }} shrink-0 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 64 64" fill="none" aria-hidden="true">
        <rect width="64" height="64" rx="14" fill="{{ $dark ? '#FFFFFF' : '#09090B' }}"/>
        <rect x="2" y="2" width="60" height="60" rx="12" stroke="{{ $dark ? '#09090B' : '#FFFFFF' }}" stroke-opacity="0.14" stroke-width="1.5"/>
        <path d="M40 12H50C51.1046 12 52 12.8954 52 14V24L40 12Z" fill="#C8FF00"/>
        <path d="M31 20H21C16.5817 20 13 23.5817 13 28V36C13 40.4183 16.5817 44 21 44H31" stroke="{{ $dark ? '#09090B' : '#FFFFFF' }}" stroke-width="6.5" stroke-linecap="square"/>
        <path d="M36 24V44" stroke="#0047FF" stroke-width="6.5" stroke-linecap="square"/>
        <path d="M50 26L39 35L50 44" stroke="{{ $dark ? '#09090B' : '#FFFFFF' }}" stroke-width="6" stroke-linecap="square" stroke-linejoin="miter"/>
    </svg>

    @if ($showText)
        <span class="font-display {{ $textClass }} font-extrabold tracking-[-0.04em] {{ $dark ? 'text-white' : 'text-[#09090B]' }}">
            CV<span class="mx-0.5 inline-block h-[3px] w-2.5 align-middle bg-[#0047FF]"></span>KITA
        </span>
    @endif
</span>
