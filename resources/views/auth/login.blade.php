@extends('layouts.app')

@section('title', 'Masuk — CV Kita')
@section('meta_description', 'Masuk ke akun CV Kita untuk mengelola, mengedit, dan mengunduh koleksi CV lamaran kerja milikmu.')
@section('robots', 'noindex, nofollow')
@section('hide_nav', true)
@section('hide_footer', true)

@section('content')
<div
    x-data="{
        email: @js(old('email', '')),
        password: '',
        showPass: false,
        submitting: false,
        demoFilled: false,
        fillDemo() {
            this.email = 'demo@cvkita.id';
            this.password = 'password123';
            this.demoFilled = true;
            setTimeout(() => this.demoFilled = false, 2000);
        }
    }"
    class="hero-aura relative flex min-h-screen flex-col justify-between overflow-x-hidden px-4 py-6 sm:px-6"
>
    {{-- Soft Ambient Dot Texture --}}
    <div class="pointer-events-none absolute inset-0 opacity-45" style="background-image: radial-gradient(rgba(37, 99, 235, 0.14) 1px, transparent 1px); background-size: 28px 28px;"></div>

    {{-- Minimal Top Header --}}
    <header class="relative z-10 mx-auto flex w-full max-w-5xl items-center justify-between">
        <a href="{{ route('home') }}" class="inline-flex items-center transition hover:opacity-90">
            <x-brand-logo size="md" />
        </a>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/90 bg-white/85 px-4 py-1.5 text-xs font-semibold text-slate-600 shadow-2xs backdrop-blur-xs transition hover:border-slate-300 hover:bg-white hover:text-slate-900">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Beranda
        </a>
    </header>

    {{-- Centered Focused Login Card --}}
    <main class="relative z-10 flex flex-1 flex-col items-center justify-center py-8">
        <div class="w-full max-w-[430px] rounded-3xl border border-slate-200/80 bg-white/95 p-7 shadow-[0_24px_70px_-20px_rgba(15,23,42,0.14)] backdrop-blur-sm sm:p-9">
            <div class="text-center">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[28px]">
                    Masuk ke <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">CV Kita</span>
                </h1>
                <p class="mt-1.5 text-sm text-slate-500">
                    Lanjutkan menyusun CV lamaran kerjamu kapan saja.
                </p>
            </div>

            @if ($errors->any())
                <div class="mt-5 flex items-start gap-2.5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Google Sign-In Button --}}
            <div class="mt-6">
                <a
                    href="{{ route('auth.google') }}"
                    class="flex w-full items-center justify-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-800 shadow-2xs transition hover:-translate-y-0.5 hover:border-slate-300 hover:bg-slate-50 hover:shadow-sm"
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                    </svg>
                    <span>Lanjutkan dengan Google</span>
                </a>
                @unless ($googleEnabled)
                    <p class="mt-2 text-center text-[11px] font-medium text-slate-400">
                        Segera aktif — sementara bisa masuk dengan email atau Akun Demo.
                    </p>
                @endunless
            </div>

            {{-- Divider --}}
            <div class="my-5 flex items-center gap-3">
                <div class="h-px flex-1 bg-slate-200/80"></div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">atau dengan email</span>
                <div class="h-px flex-1 bg-slate-200/80"></div>
            </div>

            {{-- Email / Password Form --}}
            <form method="POST" action="{{ route('login.submit') }}" @submit="submitting = true" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-bold text-slate-700">Alamat Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            x-model="email"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-bold text-slate-700">Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input
                            id="password"
                            :type="showPass ? 'text' : 'password'"
                            name="password"
                            x-model="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3 pl-11 pr-12 text-sm font-medium text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                        >
                        <button
                            type="button"
                            @click="showPass = !showPass"
                            :aria-label="showPass ? 'Sembunyikan sandi' : 'Lihat sandi'"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-700"
                        >
                            <svg x-show="!showPass" class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="showPass" x-cloak class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600 select-none">
                        <input type="checkbox" name="remember" checked class="h-4 w-4 rounded-md border-slate-300 text-blue-600 focus:ring-blue-500">
                        Ingat saya
                    </label>
                    <button
                        type="button"
                        @click="fillDemo()"
                        class="rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700 ring-1 ring-emerald-200/80 transition hover:bg-emerald-100"
                        x-text="demoFilled ? 'Terisi ✓' : 'Isi Akun Demo'"
                    ></button>
                </div>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="group flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-600/30 disabled:cursor-wait disabled:opacity-75"
                >
                    <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span x-text="submitting ? 'Memasuki akun...' : 'Masuk ke Dashboard'"></span>
                    <svg x-show="!submitting" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-blue-600 transition hover:text-indigo-600 hover:underline">Daftar gratis</a>
            </p>
        </div>

        {{-- Subtle bottom helper links --}}
        <div class="mt-5 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-xs font-medium text-slate-500">
            <span>Demo: <strong class="text-slate-700">demo@cvkita.id</strong> / <strong class="text-slate-700">password123</strong></span>
            <span class="hidden text-slate-300 sm:inline">•</span>
            <a href="{{ route('resumes.quick-start') }}" class="font-semibold text-blue-600 hover:underline">Coba buat CV tanpa akun →</a>
        </div>
    </main>

    <footer class="relative z-10 text-center text-[11px] font-medium text-slate-400">
        &copy; {{ date('Y') }} CV Kita · Gratis & tanpa watermark
    </footer>
</div>
@endsection
