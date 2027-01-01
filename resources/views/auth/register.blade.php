@extends('layouts.app')

@section('title', 'Daftar — CV KITA')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div class="grid min-h-screen lg:grid-cols-12">
    {{-- Left Form Column --}}
    <div class="flex flex-col justify-between bg-white px-6 py-8 sm:px-12 lg:col-span-5 lg:px-14">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#09090B] font-mono-tech text-xs font-bold text-[#C8FF00] transition group-hover:bg-[#0047FF] group-hover:text-white">CK</span>
                <span class="font-display text-lg font-extrabold tracking-tight text-[#09090B]">CV<span class="text-[#0047FF]">—</span>KITA</span>
            </a>
            <a href="{{ route('home') }}" class="font-mono-tech text-[11px] font-bold uppercase text-zinc-400 hover:text-[#09090B]">← Beranda</a>
        </div>

        <div class="mx-auto w-full max-w-sm py-8">
            <div class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-[#0047FF]">NEW ACCOUNT // FREE</div>
            <h1 class="font-display mt-2 text-4xl font-extrabold tracking-[-0.04em] text-[#09090B]">Daftar</h1>

            @if ($errors->any())
                <div class="mt-5 rounded-md border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-3.5">
                @csrf
                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Raka Pratama"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Password</label>
                    <input type="password" name="password" required placeholder="Min. 8 karakter"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi password"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <button type="submit" class="mt-1 w-full rounded-md bg-[#0047FF] py-3.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#09090B]">
                    Buat Akun ↗
                </button>
            </form>

            <div class="mt-6 border-t border-[#09090B]/10 pt-5 text-xs text-zinc-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#0047FF] hover:underline">Masuk ↗</a>
            </div>
        </div>

        <div class="font-mono-tech text-[10px] uppercase tracking-widest text-zinc-400">
            AUTO-SYNC GUEST CV ON SIGNUP
        </div>
    </div>

    {{-- Right Dramatic Carbon Visual Stage --}}
    <div class="carbon-grid-bg relative hidden flex-col items-center justify-center overflow-hidden p-12 text-white lg:col-span-7 lg:flex">
        <div class="pointer-events-none absolute -left-20 -top-20 h-96 w-96 rounded-full bg-[#0047FF]/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-[#C8FF00]/12 blur-3xl"></div>

        <div class="relative w-full max-w-md">
            <div class="mb-3 flex items-center justify-between font-mono-tech text-[10px] font-bold uppercase tracking-widest text-zinc-400">
                <span>TWO-COLUMN PRO // A4</span>
                <span class="rounded-xs bg-[#C8FF00] px-2 py-0.5 text-[#09090B]">FREE PDF</span>
            </div>

            <div class="grid overflow-hidden rounded-[3px] bg-white text-[#09090B] shadow-2xl shadow-black/60 ring-1 ring-white/20 grid-cols-12">
                <div class="col-span-4 bg-[#0F766E] p-5 text-white">
                    <div class="mb-3 h-11 w-11 rounded-full bg-white/25"></div>
                    <div class="text-sm font-extrabold leading-tight">Nadia Larasati</div>
                    <div class="mt-0.5 text-[10px] text-white/80">Product Designer</div>
                    <div class="mt-4 border-t border-white/20 pt-3 font-mono-tech text-[8.5px] text-white/85 space-y-1">
                        <div>nadia@design.id</div>
                        <div>Bandung, ID</div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-1">
                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]">Figma</span>
                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]">Design Sys</span>
                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]">UX</span>
                    </div>
                </div>
                <div class="col-span-8 p-6 text-[10.5px] leading-relaxed space-y-3.5">
                    <div>
                        <div class="border-b-2 border-[#0F766E] pb-0.5 text-[9.5px] font-extrabold uppercase tracking-wider text-[#0F766E]">Ringkasan</div>
                        <p class="mt-1.5 text-zinc-600">Product Designer 5+ tahun merancang design system & alur produk fintech.</p>
                    </div>
                    <div>
                        <div class="border-b-2 border-[#0F766E] pb-0.5 text-[9.5px] font-extrabold uppercase tracking-wider text-[#0F766E]">Pengalaman</div>
                        <div class="mt-1.5 font-bold">Senior Product Designer</div>
                        <div class="text-[9.5px] font-semibold text-[#0F766E]">SakuDigital Pay · 2023—NOW</div>
                        <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                            <li>Konversi KYC onboarding naik 34%.</li>
                            <li>120+ komponen Figma Design System.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
