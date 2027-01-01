@extends('layouts.app')

@section('title', 'Daftar Gratis — CV Kita')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div class="grid min-h-screen lg:grid-cols-12">
    <div class="flex flex-col justify-between bg-white px-6 py-8 sm:px-12 lg:col-span-5 lg:px-14">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="group inline-flex items-center">
                <x-brand-logo size="md" />
            </a>
            <a href="{{ route('home') }}" class="text-xs font-semibold text-zinc-500 hover:text-[#09090B]">← Beranda</a>
        </div>

        <div class="mx-auto w-full max-w-sm py-8">
            <span class="inline-block rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">100% Gratis</span>
            <h1 class="font-display mt-3 text-3xl font-extrabold tracking-tight text-[#09090B]">Buat Akun Baru</h1>
            <p class="mt-1.5 text-sm text-zinc-500">Simpan semua CV kamu dengan aman agar mudah diedit lagi.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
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
                    <label class="mb-1 block text-xs font-bold text-zinc-700">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Contoh: Raka Pratama"
                        class="w-full rounded-xl border border-zinc-200 bg-[#F8F9FB] px-4 py-2.5 text-sm text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-zinc-700">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full rounded-xl border border-zinc-200 bg-[#F8F9FB] px-4 py-2.5 text-sm text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-zinc-700">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border border-zinc-200 bg-[#F8F9FB] px-4 py-2.5 text-sm text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-zinc-700">Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required placeholder="Ketik ulang kata sandi"
                        class="w-full rounded-xl border border-zinc-200 bg-[#F8F9FB] px-4 py-2.5 text-sm text-[#09090B] outline-none focus:border-[#0047FF] focus:bg-white">
                </div>

                <button type="submit" class="mt-1 w-full rounded-xl bg-[#0047FF] py-3.5 text-sm font-bold text-white shadow-md shadow-[#0047FF]/20 transition hover:bg-[#09090B]">
                    Daftar & Buka Dashboard →
                </button>
            </form>

            <div class="mt-6 border-t border-zinc-100 pt-5 text-center text-sm text-zinc-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#0047FF] hover:underline">Masuk di sini</a>
            </div>
        </div>

        <div class="text-xs text-zinc-400">
            CV yang baru saja kamu buat otomatis tersimpan ke akun barumu.
        </div>
    </div>

    <div class="carbon-grid-bg relative hidden flex-col items-center justify-center overflow-hidden p-12 text-white lg:col-span-7 lg:flex">
        <div class="pointer-events-none absolute -left-20 -top-20 h-96 w-96 rounded-full bg-[#0047FF]/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-[#C8FF00]/12 blur-3xl"></div>

        <div class="relative w-full max-w-md">
            <div class="mb-3 flex items-center justify-between text-xs font-semibold text-zinc-400">
                <span>Template Two-Column Pro</span>
                <span class="rounded-full bg-[#C8FF00] px-3 py-0.5 text-[11px] font-extrabold text-[#09090B]">Gratis PDF</span>
            </div>

            <div class="grid overflow-hidden rounded-xl bg-white text-[#09090B] shadow-2xl shadow-black/60 ring-1 ring-white/20 grid-cols-12">
                <div class="col-span-4 bg-[#0F766E] p-5 text-white">
                    <div class="mb-3 h-11 w-11 rounded-full bg-white/25"></div>
                    <div class="text-sm font-extrabold leading-tight">Nadia Larasati</div>
                    <div class="mt-0.5 text-[10px] text-white/80">Desainer Grafis</div>
                    <div class="mt-4 border-t border-white/20 pt-3 text-[9px] text-white/85 space-y-1">
                        <div>nadia@email.id</div>
                        <div>Bandung</div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-1">
                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]">Canva</span>
                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]">Photoshop</span>
                    </div>
                </div>
                <div class="col-span-8 p-6 text-[10.5px] leading-relaxed space-y-3.5">
                    <div>
                        <div class="border-b-2 border-[#0F766E] pb-0.5 text-[9.5px] font-extrabold uppercase text-[#0F766E]">Ringkasan</div>
                        <p class="mt-1.5 text-zinc-600">Desainer kreatif 5+ tahun membuat materi promosi, katalog, dan konten media sosial.</p>
                    </div>
                    <div>
                        <div class="border-b-2 border-[#0F766E] pb-0.5 text-[9.5px] font-extrabold uppercase text-[#0F766E]">Pengalaman</div>
                        <div class="mt-1.5 font-bold">Desainer Grafis Senior</div>
                        <div class="text-[9.5px] font-semibold text-[#0F766E]">Ruang Karya Kreatif · 2023 – Sekarang</div>
                        <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                            <li>Kampanye produk menaikkan interaksi audiens 34%.</li>
                            <li>Menyusun panduan desain dan warna merek perusahaan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
