@extends('layouts.app')

@section('title', 'Daftar Akun — CV Kita')

@section('content')
<div class="paper-grid-bg py-16 sm:py-24">
    <div class="mx-auto max-w-md px-4">
        <div class="rounded-2xl border border-[#E6E2D8] bg-white p-8 shadow-xl shadow-[#0B2B26]/5 sm:p-10">
            <div class="mb-7 text-center">
                <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#FEF3C7] px-3 py-1 text-xs font-bold text-[#B45309]">
                    Gratis Selamanya
                </span>
                <h1 class="font-display mt-3 text-3xl font-bold tracking-tight text-[#0B2B26]">Buat Akun <em class="text-[#0D9488]">Baru</em></h1>
                <p class="mt-1.5 text-sm text-[#0B2B26]/60">CV yang baru kamu susun otomatis diklaim ke akun barumu.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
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
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Contoh: Raka Pratama"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-4 py-3 text-sm text-[#0B2B26] outline-none transition focus:border-[#0D9488] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-4 py-3 text-sm text-[#0B2B26] outline-none transition focus:border-[#0D9488] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-4 py-3 text-sm text-[#0B2B26] outline-none transition focus:border-[#0D9488] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#0B2B26]/70">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi"
                        class="w-full rounded-xl border border-[#E6E2D8] bg-[#FAFAF7] px-4 py-3 text-sm text-[#0B2B26] outline-none transition focus:border-[#0D9488] focus:bg-white">
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#0B2B26] py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#0D9488]">
                    Daftar & Buka Dashboard
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-[#0B2B26]/60">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#0D9488] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
