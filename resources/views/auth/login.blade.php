@extends('layouts.app')

@section('title', 'Masuk — CV KITA')

@section('content')
<div class="swiss-drafting-bg min-h-[calc(100vh-8rem)] py-14 sm:py-20">
    <div class="mx-auto max-w-md px-4">
        <div class="rounded-lg border border-[#09090B]/15 bg-white p-8 shadow-xl shadow-black/5">
            <div class="mb-6 border-b border-[#09090B]/10 pb-5">
                <div class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-[#0047FF]">AUTH // WORKSPACE</div>
                <h1 class="font-display mt-1.5 text-3xl font-extrabold tracking-[-0.03em] text-[#09090B]">Masuk ke CV—KITA</h1>
                <p class="mt-1 text-xs text-zinc-500">Sinkronkan semua versi CV dan tautan publikmu.</p>
            </div>

            <div class="mb-5 rounded-md border border-[#09090B]/12 bg-[#F7F7F5] p-3.5 font-mono-tech text-[11px] text-zinc-700">
                <div class="font-bold text-[#09090B]">DEMO ACCOUNT</div>
                <div class="mt-1">demo@cvkita.id / password123</div>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-md border border-rose-300 bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Email</label>
                    <input type="email" name="email" value="{{ old('email', 'demo@cvkita.id') }}" required autofocus
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Password</label>
                    <input type="password" name="password" value="password123" required
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                </div>

                <label class="flex items-center gap-2 text-xs font-medium text-zinc-600">
                    <input type="checkbox" name="remember" checked class="h-4 w-4 rounded border-zinc-300 text-[#0047FF] focus:ring-[#0047FF]">
                    Ingat sesi di perangkat ini
                </label>

                <button type="submit" class="w-full rounded-md bg-[#09090B] py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#0047FF]">
                    Masuk ke Dashboard ↗
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-zinc-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-[#0047FF] hover:underline">Daftar gratis</a>
            </p>
        </div>
    </div>
</div>
@endsection
