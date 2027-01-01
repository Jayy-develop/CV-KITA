@extends('layouts.app')

@section('title', 'Daftar Gratis — CV Kita')
@section('meta_description', 'Daftar akun gratis di CV Kita untuk menyimpan banyak versi CV, mengganti template, dan berbagi link CV online.')
@section('robots', 'noindex, nofollow')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div class="grid min-h-screen bg-white lg:grid-cols-12">
    <div class="flex flex-col justify-between px-6 py-8 sm:px-12 lg:col-span-5 lg:px-14">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="group inline-flex items-center">
                <x-brand-logo size="md" />
            </a>
            <a href="{{ route('home') }}" class="rounded-full px-3 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">← Beranda</a>
        </div>

        <div class="mx-auto w-full max-w-sm py-8">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3.5 py-1 text-xs font-bold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Gratis Selamanya
            </span>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Buat Akun Baru</h1>
            <p class="mt-1.5 text-sm text-slate-500">Simpan semua CV kamu agar mudah diedit ulang kapan saja.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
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
                    <label class="mb-1 block text-xs font-bold text-slate-700">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Contoh: Raka Pratama"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-bold text-slate-700">Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required placeholder="Ketik ulang kata sandi"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                </div>

                <button type="submit" class="mt-1 w-full rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:-translate-y-0.5 hover:shadow-xl">
                    Daftar & Buka Dashboard →
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Masuk di sini</a>
            </div>
        </div>

        <div class="rounded-2xl bg-slate-50 px-4 py-3 text-xs text-slate-500">
            CV yang baru saja kamu buat otomatis tersimpan ke akun barumu.
        </div>
    </div>

    <div class="midnight-stage relative hidden flex-col items-center justify-center overflow-hidden p-12 text-white lg:col-span-7 lg:flex">
        <div class="relative w-full max-w-md">
            <div class="mb-4 flex items-center justify-between text-xs font-semibold text-slate-300">
                <span>Template Elegan 2 Kolom</span>
                <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-300 ring-1 ring-emerald-400/30">Gratis PDF</span>
            </div>

            <div class="grid grid-cols-12 overflow-hidden rounded-2xl bg-white text-slate-900 shadow-2xl shadow-black/40 ring-1 ring-white/20">
                <div class="col-span-4 bg-teal-700 p-5 text-white">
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
                        <div class="border-b-2 border-teal-700 pb-0.5 text-[9.5px] font-extrabold uppercase text-teal-700">Ringkasan</div>
                        <p class="mt-1.5 text-slate-600">Desainer kreatif 5+ tahun membuat materi promosi, katalog, dan konten media sosial.</p>
                    </div>
                    <div>
                        <div class="border-b-2 border-teal-700 pb-0.5 text-[9.5px] font-extrabold uppercase text-teal-700">Pengalaman</div>
                        <div class="mt-1.5 font-bold">Desainer Grafis Senior</div>
                        <div class="text-[9.5px] font-semibold text-teal-700">Ruang Karya Kreatif · 2023 – Sekarang</div>
                        <ul class="mt-1 list-disc space-y-0.5 pl-4 text-slate-600">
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
