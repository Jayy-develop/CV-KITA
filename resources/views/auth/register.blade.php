@extends('layouts.app')

@section('title', 'Daftar Akun — CV Kita')

@section('content')
<div class="relative overflow-hidden bg-[#F5F6F8] py-16 sm:py-24">
    <div class="pointer-events-none absolute -left-16 top-12 h-56 w-56 rounded-full bg-[#DCE3FF]/60"></div>
    <div class="pointer-events-none absolute -right-12 bottom-12 h-64 w-64 rounded-full bg-[#DDF4E4]"></div>

    <div class="relative mx-auto max-w-md px-4">
        <div class="rounded-3xl bg-white p-8 shadow-xl shadow-black/5 ring-1 ring-black/5 sm:p-10">
            <div class="mb-7 text-center">
                <span class="inline-flex items-center rounded-full bg-[#DCE3FF] px-3 py-1 text-xs font-bold text-[#3B5BFF]">100% Gratis</span>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-[#141414]">Buat Akun CV Kita</h1>
                <p class="mt-1.5 text-sm text-neutral-500">CV yang baru kamu edit otomatis tersimpan ke akunmu.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-2xl bg-rose-50 px-4 py-3 text-sm text-rose-700">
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
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Contoh: Raka Pratama"
                        class="w-full rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3 text-sm text-[#141414] outline-none transition focus:border-[#EA4C2A] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3 text-sm text-[#141414] outline-none transition focus:border-[#EA4C2A] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3 text-sm text-[#141414] outline-none transition focus:border-[#EA4C2A] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-neutral-700">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi"
                        class="w-full rounded-2xl border border-neutral-200 bg-neutral-50/70 px-4 py-3 text-sm text-[#141414] outline-none transition focus:border-[#EA4C2A] focus:bg-white">
                </div>

                <button type="submit" class="w-full rounded-full bg-[#EA4C2A] py-3.5 text-sm font-bold text-white shadow-md shadow-[#EA4C2A]/20 transition hover:bg-[#D63E1E]">
                    Daftar & Buka Dashboard
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-neutral-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#EA4C2A] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
