@extends('layouts.app')

@section('title', 'Masuk — CV Kita')

@section('content')
<div class="paper-grid-bg py-16 sm:py-24">
    <div class="mx-auto max-w-md px-4">
        <div class="rounded-2xl border border-[#E6E2D8] bg-white p-8 shadow-xl shadow-[#0B2B26]/5 sm:p-10">
            <div class="mb-7 text-center">
                <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#E6F4F1] px-3 py-1 text-xs font-bold text-[#0F766E]">
                    Studio Karier Pribadi
                </span>
                <h1 class="font-display mt-3 text-3xl font-bold tracking-tight text-[#0B2B26]">Masuk ke CV <em class="text-[#0D9488]">Kita</em></h1>
                <p class="mt-1.5 text-sm text-[#0B2B26]/60">Akses seluruh versi CV tersimpan dan tautan publikmu.</p>
            </div>

            <div class="mb-6 rounded-xl border border-[#E6E2D8] bg-[#F3EFE6] p-4 text-xs text-[#0B2B26]/80">
                <p class="font-extrabold text-[#0B2B26]">Akun Demo Siap Pakai</p>
                <p class="mt-1">Email: <code class="font-mono font-bold text-[#0F766E]">demo@cvkita.id</code> · Password: <code class="font-mono font-bold text-[#0F766E]">password123</code></p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Email</label>
                    <input type="email" name="email" value="{{ old('email', 'demo@cvkita.id') }}" required autofocus
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-4 py-3 text-sm text-[#0B2B26] outline-none transition focus:border-[#0D9488] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Kata Sandi</label>
                    <input type="password" name="password" value="password123" required
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-4 py-3 text-sm text-[#0B2B26] outline-none transition focus:border-[#0D9488] focus:bg-white">
                </div>

                <label class="flex items-center gap-2 text-xs font-medium text-[#0B2B26]/70">
                    <input type="checkbox" name="remember" checked class="h-4 w-4 rounded border-[#E6E2D8] text-[#0D9488] focus:ring-[#0D9488]">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="w-full rounded-xl bg-[#0B2B26] py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#0D9488]">
                    Masuk ke Dashboard
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-[#0B2B26]/60">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-[#0D9488] hover:underline">Daftar gratis</a>
            </p>
        </div>
    </div>
</div>
@endsection
