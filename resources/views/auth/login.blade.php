@extends('layouts.app')

@section('title', 'Masuk — CV Kita')

@section('content')
<div class="relative overflow-hidden bg-[#F5F6F8] py-16 sm:py-24">
    <div class="pointer-events-none absolute -left-16 top-12 h-56 w-56 rounded-full bg-[#FFE875]/50"></div>
    <div class="pointer-events-none absolute -right-12 bottom-12 h-64 w-64 rounded-full bg-[#FCE9E4]"></div>

    <div class="relative mx-auto max-w-md px-4">
        <div class="rounded-3xl bg-white p-8 shadow-xl shadow-black/5 ring-1 ring-black/5 sm:p-10">
            <div class="mb-7 text-center">
                <span class="inline-flex items-center rounded-full bg-[#FCE9E4] px-3 py-1 text-xs font-bold text-[#EA4C2A]">Selamat datang kembali</span>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-[#141414]">Masuk ke CV Kita</h1>
                <p class="mt-1.5 text-sm text-neutral-500">Kelola banyak versi CV dan akses dari perangkat mana saja.</p>
            </div>

            <div class="mb-6 rounded-2xl bg-[#FFF2EB] p-4 text-xs text-neutral-700">
                <p class="font-bold text-[#EA4C2A]">Akun Demo Siap Pakai</p>
                <p class="mt-1">Email: <code class="font-mono font-bold text-[#141414]">demo@cvkita.id</code> · Password: <code class="font-mono font-bold text-[#141414]">password123</code></p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-2xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Email</label>
                    <input type="email" name="email" value="{{ old('email', 'demo@cvkita.id') }}" required autofocus
                        class="w-full rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3 text-sm text-[#141414] outline-none transition focus:border-[#EA4C2A] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Kata Sandi</label>
                    <input type="password" name="password" value="password123" required
                        class="w-full rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3 text-sm text-[#141414] outline-none transition focus:border-[#EA4C2A] focus:bg-white">
                </div>

                <label class="flex items-center gap-2 text-xs font-medium text-neutral-600">
                    <input type="checkbox" name="remember" checked class="h-4 w-4 rounded border-neutral-300 text-[#EA4C2A] focus:ring-[#EA4C2A]">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="w-full rounded-full bg-[#EA4C2A] py-3.5 text-sm font-bold text-white shadow-md shadow-[#EA4C2A]/20 transition hover:bg-[#D63E1E]">
                    Masuk ke Dashboard
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-neutral-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-[#EA4C2A] hover:underline">Daftar gratis</a>
            </p>
        </div>
    </div>
</div>
@endsection
