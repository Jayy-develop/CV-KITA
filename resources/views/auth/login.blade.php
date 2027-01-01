@extends('layouts.app')

@section('title', 'Masuk — CV KITA')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div x-data="{ email: '{{ old('email', '') }}', password: '', showPass: false, fillDemo() { this.email = 'demo@cvkita.id'; this.password = 'password123'; } }" class="grid min-h-screen lg:grid-cols-12">
    {{-- Left Form Column --}}
    <div class="flex flex-col justify-between bg-white px-6 py-8 sm:px-12 lg:col-span-5 lg:px-14">
        {{-- Top Brand --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#09090B] font-mono-tech text-xs font-bold text-[#C8FF00] transition group-hover:bg-[#0047FF] group-hover:text-white">CK</span>
                <span class="font-display text-lg font-extrabold tracking-tight text-[#09090B]">CV<span class="text-[#0047FF]">—</span>KITA</span>
            </a>
            <a href="{{ route('home') }}" class="font-mono-tech text-[11px] font-bold uppercase text-zinc-400 hover:text-[#09090B]">← Beranda</a>
        </div>

        {{-- Form Center --}}
        <div class="mx-auto w-full max-w-sm py-10">
            <div class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-[#0047FF]">ACCESS // WORKSPACE</div>
            <h1 class="font-display mt-2 text-4xl font-extrabold tracking-[-0.04em] text-[#09090B]">Masuk</h1>

            @if ($errors->any())
                <div class="mt-5 rounded-md border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="mt-7 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Email</label>
                    <input type="email" name="email" x-model="email" required autofocus placeholder="nama@email.com"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-3 text-sm font-medium text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Password</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" x-model="password" required placeholder="••••••••"
                            class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-3 pr-14 text-sm font-medium text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                        <button type="button" @click="showPass = !showPass" class="absolute right-3 top-3 font-mono-tech text-[10px] font-bold uppercase text-zinc-400 hover:text-[#09090B]" x-text="showPass ? 'HIDE' : 'SHOW'"></button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex items-center gap-2 text-xs font-medium text-zinc-600">
                        <input type="checkbox" name="remember" checked class="h-4 w-4 rounded border-zinc-300 text-[#0047FF] focus:ring-[#0047FF]">
                        Ingat saya
                    </label>
                    <button type="button" @click="fillDemo()" class="rounded-sm bg-[#C8FF00] px-2.5 py-1 font-mono-tech text-[10px] font-bold uppercase text-[#09090B] transition hover:bg-[#09090B] hover:text-[#C8FF00]">
                        Isi Akun Demo
                    </button>
                </div>

                <button type="submit" class="w-full rounded-md bg-[#09090B] py-3.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#0047FF]">
                    Masuk ke Dashboard ↗
                </button>
            </form>

            <div class="mt-7 border-t border-[#09090B]/10 pt-5 text-xs text-zinc-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-[#0047FF] hover:underline">Daftar gratis ↗</a>
            </div>
        </div>

        <div class="font-mono-tech text-[10px] uppercase tracking-widest text-zinc-400">
            DEMO: demo@cvkita.id / password123
        </div>
    </div>

    {{-- Right Dramatic Carbon Visual Stage --}}
    <div class="carbon-grid-bg relative hidden flex-col items-center justify-center overflow-hidden p-12 text-white lg:col-span-7 lg:flex">
        {{-- Ambient Subtle Cobalt Glow --}}
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-[#0047FF]/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-[#C8FF00]/10 blur-3xl"></div>

        <div class="relative w-full max-w-md">
            {{-- Floating Telemetry Chip --}}
            <div class="mb-3 flex items-center justify-between font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">
                <span>LIVE PREVIEW // A4</span>
                <span class="rounded-xs bg-[#C8FF00] px-2 py-0.5 text-[#09090B]">ATS 97% PASS</span>
            </div>

            {{-- Crisp Elevated A4 Showcase Sheet --}}
            <div class="overflow-hidden rounded-[3px] bg-white text-[#09090B] shadow-2xl shadow-black/60 ring-1 ring-white/20">
                <div class="h-2 w-full bg-[#0047FF]"></div>
                <div class="p-7 text-[11px] leading-relaxed">
                    <div class="flex items-start justify-between border-b border-zinc-100 pb-4">
                        <div>
                            <div class="text-xl font-extrabold tracking-tight text-[#09090B]">Raka Pratama</div>
                            <div class="text-xs font-bold text-[#0047FF]">Senior Full-Stack Laravel Engineer</div>
                        </div>
                        <div class="text-right font-mono-tech text-[9px] text-zinc-400">
                            <div>raka@email.id</div>
                            <div>JAKARTA, ID</div>
                        </div>
                    </div>

                    <div class="mt-4 space-y-3.5">
                        <p class="text-zinc-600">Full-Stack Engineer 6+ tahun membangun aplikasi SaaS & pembayaran skala produksi dengan uptime 99,96%.</p>

                        <div class="border-l-2 border-[#0047FF] pl-3.5">
                            <div class="flex justify-between font-bold">
                                <span>Senior Software Engineer</span>
                                <span class="font-mono-tech text-[9.5px] text-zinc-400">2023—NOW</span>
                            </div>
                            <div class="text-[10px] font-semibold text-[#0047FF]">PT Nusantara FinTech Digital</div>
                            <ul class="mt-1.5 list-disc space-y-1 pl-4 text-zinc-600">
                                <li>450.000+ transaksi/bulan · Redis & PostgreSQL.</li>
                                <li>Load time dashboard merchant turun 62%.</li>
                            </ul>
                        </div>

                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach (['PHP 8', 'Laravel', 'PostgreSQL', 'Redis', 'Tailwind', 'Docker'] as $tag)
                                <span class="rounded bg-zinc-100 px-2 py-0.5 font-mono-tech text-[9.5px] font-bold text-zinc-700">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-between font-mono-tech text-[10px] uppercase tracking-wider text-zinc-500">
                <span>MULTI-CV VAULT</span>
                <span>PUBLIC /CV/SLUG</span>
                <span>VECTOR PDF</span>
            </div>
        </div>
    </div>
</div>
@endsection
