@extends('layouts.app')

@section('title', 'Masuk — CV Kita')

@section('content')
<div class="mx-auto flex min-h-[calc(100vh-14rem)] max-w-md flex-col justify-center px-4 py-12">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Masuk ke CV Kita</h1>
            <p class="mt-1.5 text-sm text-slate-500">Simpan banyak versi CV dan akses kapan saja.</p>
        </div>

        <div class="mb-5 rounded-xl border border-indigo-100 bg-indigo-50/70 p-3.5 text-xs text-indigo-900">
            <p class="font-semibold">Akun Demo Siap Pakai:</p>
            <p class="mt-0.5">Email: <code class="font-mono font-semibold">demo@cvkita.id</code> · Password: <code class="font-mono font-semibold">password123</code></p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email', 'demo@cvkita.id') }}" required autofocus
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Kata Sandi</label>
                <input type="password" name="password" value="password123" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" checked class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="w-full rounded-xl bg-slate-900 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-600">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Daftar gratis</a>
        </p>
    </div>
</div>
@endsection
