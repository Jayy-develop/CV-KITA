@extends('layouts.app')

@section('title', 'Masuk — CV Kita')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div x-data="{ email: '{{ old('email', '') }}', password: '', showPass: false, fillDemo() { this.email = 'demo@cvkita.id'; this.password = 'password123'; } }" class="grid min-h-screen lg:grid-cols-12">
    {{-- Left Form --}}
    <div class="flex flex-col justify-between bg-white px-6 py-8 sm:px-12 lg:col-span-5 lg:px-14">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="group inline-flex items-center">
                <x-brand-logo size="md" />
            </a>
            <a href="{{ route('home') }}" class="text-xs font-semibold text-zinc-500 hover:text-[#09090B]">← Beranda</a>
        </div>

        <div class="mx-auto w-full max-w-sm py-10">
            <span class="inline-block rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-[#0047FF]">Selamat datang kembali</span>
            <h1 class="font-display mt-3 text-3xl font-extrabold tracking-tight text-[#09090B]">Masuk ke Akunmu</h1>
            <p class="mt-1.5 text-sm text-zinc-500">Lanjutkan edit CV yang tersimpan kapan saja.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-zinc-700">Alamat Email</label>
                    <input type="email" name="email" x-model="email" required autofocus placeholder="nama@email.com"
                        class="w-full rounded-xl border border-zinc-200 bg-[#F8F9FB] px-4 py-3 text-sm text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-zinc-700">Kata Sandi</label>
                    <div class="relative">
                        <input :type="showPass ? 'text' : 'password'" name="password" x-model="password" required placeholder="Masukkan kata sandi"
                            class="w-full rounded-xl border border-zinc-200 bg-[#F8F9FB] px-4 py-3 pr-16 text-sm text-[#09090B] outline-none transition focus:border-[#0047FF] focus:bg-white">
                        <button type="button" @click="showPass = !showPass" class="absolute right-3.5 top-3 text-xs font-bold text-zinc-400 hover:text-[#09090B]" x-text="showPass ? 'Sembunyi' : 'Lihat'"></button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex items-center gap-2 text-xs font-medium text-zinc-600">
                        <input type="checkbox" name="remember" checked class="h-4 w-4 rounded border-zinc-300 text-[#0047FF] focus:ring-[#0047FF]">
                        Ingat saya
                    </label>
                    <button type="button" @click="fillDemo()" class="rounded-full bg-[#C8FF00] px-3 py-1 text-[11px] font-extrabold text-[#09090B] transition hover:bg-[#09090B] hover:text-[#C8FF00]">
                        Pakai Akun Demo
                    </button>
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#0047FF] py-3.5 text-sm font-bold text-white shadow-md shadow-[#0047FF]/20 transition hover:bg-[#09090B]">
                    Masuk ke Dashboard →
                </button>
            </form>

            <div class="mt-6 border-t border-zinc-100 pt-5 text-center text-sm text-zinc-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-[#0047FF] hover:underline">Daftar gratis</a>
            </div>
        </div>

        <div class="text-xs text-zinc-400">
            Akun demo: <strong class="text-zinc-600">demo@cvkita.id</strong> · Sandi: <strong class="text-zinc-600">password123</strong>
        </div>
    </div>

    {{-- Right Showcase Panel --}}
    <div class="carbon-grid-bg relative hidden flex-col items-center justify-center overflow-hidden p-12 text-white lg:col-span-7 lg:flex">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-[#0047FF]/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-[#C8FF00]/10 blur-3xl"></div>

        <div class="relative w-full max-w-md">
            <div class="mb-3 flex items-center justify-between text-xs font-semibold text-zinc-400">
                <span>Contoh CV Siap Kirim</span>
                <span class="rounded-full bg-[#C8FF00] px-3 py-0.5 text-[11px] font-extrabold text-[#09090B]">Skor 97/100 · Rapi</span>
            </div>

            <div class="overflow-hidden rounded-xl bg-white text-[#09090B] shadow-2xl shadow-black/60 ring-1 ring-white/20">
                <div class="h-2 w-full bg-[#0047FF]"></div>
                <div class="p-7 text-[11px] leading-relaxed">
                    <div class="flex items-start justify-between border-b border-zinc-100 pb-4">
                        <div>
                            <div class="text-xl font-extrabold tracking-tight text-[#09090B]">Raka Pratama</div>
                            <div class="text-xs font-bold text-[#0047FF]">Manajer Operasional & Bisnis</div>
                        </div>
                        <div class="text-right text-[10px] text-zinc-400">
                            <div>raka@email.id</div>
                            <div>Jakarta Selatan</div>
                        </div>
                    </div>

                    <div class="mt-4 space-y-3.5">
                        <p class="text-zinc-600">Berpengalaman 6+ tahun memimpin tim operasional, melayani mitra perusahaan, dan meningkatkan efisiensi kerja harian.</p>

                        <div class="border-l-2 border-[#0047FF] pl-3.5">
                            <div class="flex justify-between font-bold">
                                <span>Manajer Operasional</span>
                                <span class="text-[10px] text-zinc-400">2023 – Sekarang</span>
                            </div>
                            <div class="text-[10px] font-semibold text-[#0047FF]">PT Nusantara Niaga Mandiri</div>
                            <ul class="mt-1.5 list-disc space-y-1 pl-4 text-zinc-600">
                                <li>Mengelola 450+ mitra aktif setiap bulan dengan kepuasan 98%.</li>
                                <li>Memimpin tim beranggotakan 8 orang dan menyusun laporan bulanan.</li>
                            </ul>
                        </div>

                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach (['Manajemen Tim', 'Microsoft Excel', 'Laporan Keuangan', 'Negosiasi', 'Pelayanan Klien'] as $tag)
                                <span class="rounded-md bg-zinc-100 px-2 py-0.5 text-[10px] font-semibold text-zinc-700">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-center gap-6 text-xs font-medium text-zinc-400">
                <span>✓ Simpan Banyak CV</span>
                <span>✓ Unduh PDF Gratis</span>
                <span>✓ Link CV Online</span>
            </div>
        </div>
    </div>
</div>
@endsection
