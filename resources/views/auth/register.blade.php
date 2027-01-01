@extends('layouts.app')

@section('title', 'Daftar Gratis — CV Kita')
@section('meta_description', 'Daftar akun gratis di CV Kita untuk menyimpan banyak versi CV, mengganti template, dan berbagi link CV online.')
@section('robots', 'noindex, nofollow')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div x-data="{ showPass: false, submitting: false }" class="grid min-h-screen bg-[#F8FAFC] lg:grid-cols-12">
    {{-- Left Form --}}
    <div class="relative flex flex-col justify-between bg-white px-6 py-7 sm:px-10 lg:col-span-5 lg:px-14 xl:px-16">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="group inline-flex items-center transition hover:opacity-90">
                <x-brand-logo size="md" />
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Beranda
            </a>
        </div>

        <div class="mx-auto w-full max-w-[390px] py-6">
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200/80 bg-emerald-50/80 px-3.5 py-1 text-xs font-bold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Gratis Selamanya
            </div>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-[34px] sm:leading-[1.15]">
                Buat Akun <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Baru</span>
            </h1>
            <p class="mt-2 text-sm text-slate-500">Simpan semua CV kamu agar mudah diedit ulang kapan saja.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" @submit="submitting = true" class="mt-6 space-y-3.5">
                @csrf
                <div>
                    <label for="name" class="mb-1.5 block text-xs font-bold text-slate-700">Nama Lengkap</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Contoh: Raka Pratama"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-bold text-slate-700">Alamat Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-bold text-slate-700">Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input id="password" :type="showPass ? 'text' : 'password'" name="password" required placeholder="Minimal 8 karakter"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3 pl-11 pr-12 text-sm font-medium text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                        <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-700">
                            <svg x-show="!showPass" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showPass" x-cloak class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-bold text-slate-700">Ulangi Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                        <input id="password_confirmation" :type="showPass ? 'text' : 'password'" name="password_confirmation" required placeholder="Ketik ulang kata sandi"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>

                <button type="submit" :disabled="submitting" class="group mt-1 flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:-translate-y-0.5 hover:shadow-xl disabled:cursor-wait disabled:opacity-75">
                    <span x-text="submitting ? 'Membuat akun...' : 'Daftar & Buka Dashboard'"></span>
                    <svg x-show="!submitting" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-blue-600 transition hover:text-indigo-600 hover:underline">Masuk di sini</a>
            </p>
        </div>

        <div class="border-t border-slate-100 pt-4 text-[11px] font-medium text-slate-400">
            CV yang baru saja kamu buat otomatis tersimpan ke akun barumu.
        </div>
    </div>

    {{-- Right Showcase --}}
    <div class="midnight-stage relative hidden flex-col items-center justify-center overflow-hidden p-10 text-white lg:col-span-7 lg:flex xl:p-14">
        <div class="auth-grid-overlay pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -top-24 -right-24 h-80 w-80 rounded-full bg-indigo-500/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-teal-400/20 blur-3xl"></div>

        <div class="relative z-10 w-full max-w-lg">
            <div class="relative">
                <div class="float-slow absolute -right-5 -top-7 z-20 flex items-center gap-2 rounded-2xl bg-white/95 px-3.5 py-2 text-slate-900 shadow-2xl ring-1 ring-white">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-100 text-xs font-extrabold text-emerald-700">✓</span>
                    <div>
                        <div class="text-[11px] font-extrabold leading-tight">PDF Tajam A4</div>
                        <div class="text-[10px] text-slate-500">Tanpa watermark</div>
                    </div>
                </div>

                <div class="grid grid-cols-12 overflow-hidden rounded-3xl bg-white text-slate-900 shadow-[0_32px_90px_-20px_rgba(0,0,0,0.55)] ring-1 ring-white/25">
                    <div class="col-span-4 bg-gradient-to-b from-teal-700 to-teal-800 p-6 text-white">
                        <div class="mb-3.5 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 text-base font-extrabold ring-1 ring-white/25">NL</div>
                        <div class="text-base font-extrabold leading-tight">Nadia Larasati</div>
                        <div class="mt-0.5 text-[10.5px] font-medium text-teal-100">Desainer Grafis</div>
                        <div class="mt-5 border-t border-white/20 pt-3 text-[9.5px] text-teal-50/90 space-y-1">
                            <div>nadia@email.id</div>
                            <div>Bandung</div>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-1.5">
                            <span class="rounded-md bg-white/15 px-2 py-0.5 text-[9px] font-semibold">Canva</span>
                            <span class="rounded-md bg-white/15 px-2 py-0.5 text-[9px] font-semibold">Photoshop</span>
                            <span class="rounded-md bg-white/15 px-2 py-0.5 text-[9px] font-semibold">Katalog</span>
                        </div>
                    </div>
                    <div class="col-span-8 p-7 text-[11px] leading-relaxed space-y-4">
                        <div>
                            <div class="border-b-2 border-teal-700 pb-0.5 text-[10px] font-extrabold uppercase tracking-wide text-teal-700">Ringkasan</div>
                            <p class="mt-1.5 text-slate-600">Desainer kreatif 5+ tahun membuat materi promosi, katalog produk, dan konten media sosial yang menarik.</p>
                        </div>
                        <div>
                            <div class="border-b-2 border-teal-700 pb-0.5 text-[10px] font-extrabold uppercase tracking-wide text-teal-700">Pengalaman</div>
                            <div class="mt-1.5 font-bold text-slate-900">Desainer Grafis Senior</div>
                            <div class="text-[10px] font-semibold text-teal-700">Ruang Karya Kreatif · 2023 – Sekarang</div>
                            <ul class="mt-1.5 list-disc space-y-1 pl-4 text-slate-600">
                                <li>Kampanye produk menaikkan interaksi audiens 34%.</li>
                                <li>Menyusun panduan desain dan warna merek perusahaan.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 text-center">
                <h2 class="text-xl font-extrabold tracking-tight text-white">Mulai gratis, selesai dalam 5 menit.</h2>
                <p class="mt-1.5 text-xs text-slate-300">Ganti template, warna, atau bahasa Indonesia/Inggris kapan saja.</p>
            </div>
        </div>
    </div>
</div>
@endsection
