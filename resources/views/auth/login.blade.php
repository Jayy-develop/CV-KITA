@extends('layouts.app')

@section('title', 'Masuk — CV Kita')
@section('meta_description', 'Masuk ke akun CV Kita untuk mengelola, mengedit, dan mengunduh koleksi CV lamaran kerja milikmu.')
@section('robots', 'noindex, nofollow')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div x-data="{ email: '{{ old('email', '') }}', password: '', showPass: false, fillDemo() { this.email = 'demo@cvkita.id'; this.password = 'password123'; } }" class="grid min-h-screen bg-white lg:grid-cols-12">
    {{-- Left Form --}}
    <div class="flex flex-col justify-between px-6 py-8 sm:px-12 lg:col-span-5 lg:px-14">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="group inline-flex items-center">
                <x-brand-logo size="md" />
            </a>
            <a href="{{ route('home') }}" class="rounded-full px-3 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">← Beranda</a>
        </div>

        <div class="mx-auto w-full max-w-sm py-10">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3.5 py-1 text-xs font-bold text-blue-700">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                Selamat datang kembali
            </span>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Masuk ke Akunmu</h1>
            <p class="mt-1.5 text-sm text-slate-500">Semua CV yang kamu simpan siap dibuka kembali.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">Alamat Email</label>
                    <input type="email" name="email" x-model="email" required autofocus placeholder="nama@email.com"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700">Kata Sandi</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" x-model="password" required placeholder="Masukkan kata sandi"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 pr-16 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                        <button type="button" @click="showPass = !showPass" class="absolute right-4 top-3 text-xs font-bold text-slate-400 hover:text-slate-700" x-text="showPass ? 'Sembunyi' : 'Lihat'"></button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex items-center gap-2 text-xs font-medium text-slate-600">
                        <input type="checkbox" name="remember" checked class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        Ingat saya
                    </label>
                    <button type="button" @click="fillDemo()" class="rounded-full bg-emerald-50 px-3.5 py-1.5 text-xs font-bold text-emerald-700 ring-1 ring-emerald-200/80 transition hover:bg-emerald-100">
                        Isi Akun Demo
                    </button>
                </div>

                <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:-translate-y-0.5 hover:shadow-xl">
                    Masuk ke Dashboard →
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">Daftar gratis</a>
            </div>
        </div>

        <div class="rounded-2xl bg-slate-50 px-4 py-3 text-xs text-slate-500">
            Akun demo: <strong class="text-slate-800">demo@cvkita.id</strong> · Sandi: <strong class="text-slate-800">password123</strong>
        </div>
    </div>

    {{-- Right Luminous Midnight Showcase --}}
    <div class="midnight-stage relative hidden flex-col items-center justify-center overflow-hidden p-12 text-white lg:col-span-7 lg:flex">
        <div class="relative w-full max-w-md">
            <div class="mb-4 flex items-center justify-between text-xs font-semibold text-slate-300">
                <span>Tampilan CV Siap Kirim</span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-300 ring-1 ring-emerald-400/30">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Skor 97/100 · Rapi
                </span>
            </div>

            <div class="overflow-hidden rounded-2xl bg-white text-slate-900 shadow-2xl shadow-black/40 ring-1 ring-white/20">
                <div class="h-2 w-full bg-gradient-to-r from-blue-600 to-indigo-600"></div>
                <div class="p-7 text-[11px] leading-relaxed">
                    <div class="flex items-start justify-between border-b border-slate-100 pb-4">
                        <div>
                            <div class="text-xl font-extrabold tracking-tight text-slate-900">Raka Pratama</div>
                            <div class="text-xs font-bold text-blue-600">Manajer Operasional & Bisnis</div>
                        </div>
                        <div class="text-right text-[10px] text-slate-400">
                            <div>raka@email.id</div>
                            <div>Jakarta Selatan</div>
                        </div>
                    </div>

                    <div class="mt-4 space-y-3.5">
                        <p class="text-slate-600">Berpengalaman 6+ tahun memimpin tim operasional, melayani mitra perusahaan, dan meningkatkan efisiensi kerja harian.</p>

                        <div class="border-l-2 border-blue-500 pl-3.5">
                            <div class="flex justify-between font-bold text-slate-900">
                                <span>Manajer Operasional</span>
                                <span class="text-[10px] font-normal text-slate-400">2023 – Sekarang</span>
                            </div>
                            <div class="text-[10px] font-semibold text-blue-600">PT Nusantara Niaga Mandiri</div>
                            <ul class="mt-1.5 list-disc space-y-1 pl-4 text-slate-600">
                                <li>Mengelola 450+ mitra aktif setiap bulan dengan kepuasan 98%.</li>
                                <li>Memimpin tim beranggotakan 8 orang dan menyusun laporan bulanan.</li>
                            </ul>
                        </div>

                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach (['Manajemen Tim', 'Microsoft Excel', 'Laporan Keuangan', 'Negosiasi', 'Pelayanan Klien'] as $tag)
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-700">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-center gap-6 text-xs font-medium text-slate-300">
                <span>✓ Simpan Banyak CV</span>
                <span>✓ Unduh PDF Gratis</span>
                <span>✓ Link CV Online</span>
            </div>
        </div>
    </div>
</div>
@endsection
