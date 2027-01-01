@extends('layouts.app')

@section('title', 'Daftar — CV KITA')

@section('content')
<div class="swiss-drafting-bg min-h-[calc(100vh-8rem)] py-14 sm:py-20">
    <div class="mx-auto max-w-md px-4">
        <div class="rounded-lg border border-[#09090B]/15 bg-white p-8 shadow-xl shadow-black/5">
            <div class="mb-6 border-b border-[#09090B]/10 pb-5">
                <div class="font-mono-tech text-[10px] font-bold uppercase tracking-widest text-[#0047FF]">NEW ACCOUNT // FREE</div>
                <h1 class="font-display mt-1.5 text-3xl font-extrabold tracking-[-0.03em] text-[#09090B]">Daftar CV—KITA</h1>
                <p class="mt-1 text-xs text-zinc-500">CV guest yang baru kamu edit otomatis diklaim ke akunmu.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-md border border-rose-300 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Raka Pratama"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Password</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block font-mono-tech text-[10px] font-bold uppercase tracking-wider text-zinc-500">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi password"
                        class="w-full rounded-md border border-[#09090B]/15 bg-[#F7F7F5] px-3.5 py-2.5 text-sm font-medium text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                </div>

                <button type="submit" class="w-full rounded-md bg-[#0047FF] py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#09090B]">
                    Buat Akun & Buka Dashboard ↗
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-zinc-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#0047FF] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
