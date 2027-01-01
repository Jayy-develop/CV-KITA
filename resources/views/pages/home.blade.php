@extends('layouts.app')

@section('title', 'CV Kita — Pembuat CV Profesional & ATS-Friendly Gratis')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden border-b border-slate-200 bg-white">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,#e0e7ff_0%,transparent_45%),radial-gradient(circle_at_bottom_left,#f1f5f9_0%,transparent_45%)]"></div>
    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-24">
        <div class="lg:col-span-6">
            <div class="inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-3.5 py-1 text-xs font-semibold text-indigo-700">
                <span class="h-2 w-2 rounded-full bg-indigo-600"></span>
                Live Preview A4 · Export PDF ATS-Friendly
            </div>

            <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-[3.25rem] lg:leading-[1.1]">
                Buat CV profesional yang <span class="text-indigo-600">lolos ATS</span> dalam hitungan menit.
            </h1>

            <p class="mt-5 text-base leading-relaxed text-slate-600 sm:text-lg">
                Isi data pengalamanmu sekali, ganti template sesuka hati secara instan, atur urutan bagian dengan drag-and-drop, lalu unduh PDF tajam berukuran A4 atau bagikan lewat tautan publik.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3.5">
                <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-indigo-600">
                    Mulai Buat CV Sekarang
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                    Lihat Semua Template
                </a>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-medium text-slate-500">
                <span class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Langsung coba tanpa login
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    PDF teks bisa diseleksi (ATS)
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Autosave & Export JSON
                </span>
            </div>
        </div>

        {{-- Visual Mockup Card --}}
        <div class="lg:col-span-6">
            <div class="relative mx-auto max-w-lg">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl shadow-slate-200/80 ring-1 ring-slate-900/5">
                    <div class="flex items-center justify-between border-b-2 border-slate-900 pb-3.5">
                        <div>
                            <div class="text-xl font-extrabold tracking-tight text-slate-900">{{ $sampleContent['personal']['fullName'] }}</div>
                            <div class="text-xs font-semibold text-indigo-600">{{ $sampleContent['personal']['jobTitle'] }}</div>
                            <div class="mt-1.5 flex flex-wrap gap-2 text-[10px] text-slate-500">
                                <span>{{ $sampleContent['personal']['email'] }}</span>
                                <span>·</span>
                                <span>{{ $sampleContent['personal']['location'] }}</span>
                            </div>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700 ring-1 ring-emerald-200">ATS Ready</span>
                    </div>

                    <div class="mt-4 space-y-3.5 text-[11px] leading-relaxed">
                        <div>
                            <div class="border-b border-slate-200 pb-0.5 text-[10px] font-bold uppercase tracking-widest text-slate-800">Ringkasan Profil</div>
                            <p class="mt-1.5 text-slate-600">{{ $sampleContent['summary'] }}</p>
                        </div>

                        <div>
                            <div class="border-b border-slate-200 pb-0.5 text-[10px] font-bold uppercase tracking-widest text-slate-800">Pengalaman Kerja</div>
                            @foreach (array_slice($sampleContent['experiences'], 0, 1) as $exp)
                                <div class="mt-1.5">
                                    <div class="flex justify-between font-bold text-slate-900">
                                        <span>{{ $exp['role'] }}</span>
                                        <span class="font-normal text-slate-500">{{ $exp['startDate'] }} – {{ $exp['endDate'] }}</span>
                                    </div>
                                    <div class="text-[10.5px] font-semibold text-slate-600">{{ $exp['company'] }}</div>
                                    <ul class="mt-1 list-disc space-y-0.5 pl-4 text-slate-600">
                                        @foreach (array_slice($exp['highlights'], 0, 2) as $hl)
                                            <li>{{ $hl }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>

                        <div>
                            <div class="border-b border-slate-200 pb-0.5 text-[10px] font-bold uppercase tracking-widest text-slate-800">Keahlian</div>
                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                @foreach (['PHP 8', 'Laravel', 'PostgreSQL', 'Tailwind CSS', 'Alpine.js', 'Docker', 'Redis'] as $tag)
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Floating badge --}}
                <div class="mt-4 flex items-center justify-between rounded-xl border border-slate-200 bg-white/95 px-4 py-2.5 text-xs shadow-md">
                    <span class="font-medium text-slate-600">Lihat contoh CV publik interaktif:</span>
                    <a href="{{ route('public.resume.show', 'raka-pratama') }}" class="font-bold text-indigo-600 hover:text-indigo-700">
                        /cv/raka-pratama &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Dirancang untuk kecepatan dan kerapian</h2>
        <p class="mt-2.5 text-sm text-slate-600 sm:text-base">Semua fitur penting CV builder modern, langsung siap pakai.</p>
    </div>

    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @php
            $features = [
                ['title' => 'Live Preview Real-Time', 'desc' => 'Setiap huruf yang kamu ketik langsung terlihat di kertas A4 sebelah kanan tanpa perlu refresh halaman.'],
                ['title' => 'Ganti Template Tanpa Ketik Ulang', 'desc' => 'Satu struktur data CV kompatibel dengan seluruh template: ATS Classic, Modern Minimal, dan Two-Column Pro.'],
                ['title' => 'Export PDF Tajam via Chromium', 'desc' => 'Render server-side dengan tata letak persis seperti preview, warna akurat, dan teks 100% terbaca mesin ATS.'],
                ['title' => 'Atur Urutan & Visibilitas Bagian', 'desc' => 'Drag-and-drop urutan bagian CV, tampilkan atau sembunyikan section, serta ganti label Bahasa Indonesia / Inggris.'],
                ['title' => 'Simpan Banyak Versi CV', 'desc' => 'Kelola beberapa versi CV di dashboard (misalnya khusus Backend, Full-Stack, atau Lead) plus duplikasi 1 klik.'],
                ['title' => 'Link Publik & Backup JSON', 'desc' => 'Bagikan CV online lewat tautan /cv/nama-kamu atau ekspor/impor file JSON sebagai cadangan data pribadimu.'],
            ];
        @endphp

        @foreach ($features as $idx => $feat)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:border-indigo-200 hover:shadow-md">
                <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-sm font-extrabold text-indigo-600">
                    0{{ $idx + 1 }}
                </div>
                <h3 class="text-base font-bold text-slate-900">{{ $feat['title'] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $feat['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Template Showcase --}}
<section class="border-t border-slate-200 bg-white py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Pilih Template Favoritmu</h2>
                <p class="mt-1.5 text-sm text-slate-600">Semua template mendukung kustomisasi warna aksen, jenis font, dan margin A4.</p>
            </div>
            <a href="{{ route('templates.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-700">Lihat galeri template &rarr;</a>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach ($templates as $tpl)
                <div class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 transition hover:border-indigo-300 hover:shadow-lg">
                    {{-- Mini wireframe thumbnail --}}
                    <div class="relative flex h-56 items-center justify-center bg-slate-100 p-5">
                        @if ($tpl->badge)
                            <span class="absolute right-3 top-3 rounded-full bg-white px-2.5 py-1 text-[10px] font-bold text-slate-700 shadow-xs ring-1 ring-slate-200">{{ $tpl->badge }}</span>
                        @endif

                        @if ($tpl->slug === 'ats-classic')
                            <div class="h-full w-36 rounded bg-white p-3 shadow-md ring-1 ring-slate-200 space-y-2">
                                <div class="border-b-2 pb-1.5" style="border-color: {{ $tpl->default_accent }}">
                                    <div class="h-2.5 w-20 rounded bg-slate-800"></div>
                                    <div class="mt-1 h-1.5 w-14 rounded bg-slate-300"></div>
                                </div>
                                <div class="space-y-1">
                                    <div class="h-1.5 w-12 rounded bg-slate-700"></div>
                                    <div class="h-1 w-full rounded bg-slate-200"></div>
                                    <div class="h-1 w-5/6 rounded bg-slate-200"></div>
                                </div>
                                <div class="space-y-1 pt-1">
                                    <div class="h-1.5 w-16 rounded bg-slate-700"></div>
                                    <div class="h-1 w-full rounded bg-slate-200"></div>
                                    <div class="h-1 w-11/12 rounded bg-slate-200"></div>
                                    <div class="h-1 w-4/5 rounded bg-slate-200"></div>
                                </div>
                            </div>
                        @elseif ($tpl->slug === 'modern-minimal')
                            <div class="h-full w-36 overflow-hidden rounded bg-white shadow-md ring-1 ring-slate-200">
                                <div class="h-1.5 w-full" style="background-color: {{ $tpl->default_accent }}"></div>
                                <div class="p-3 space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="h-2.5 w-16 rounded bg-slate-900"></div>
                                            <div class="mt-1 h-1.5 w-12 rounded" style="background-color: {{ $tpl->default_accent }}"></div>
                                        </div>
                                        <div class="h-5 w-5 rounded-full bg-slate-200"></div>
                                    </div>
                                    <div class="border-l-2 border-slate-200 pl-2 space-y-1">
                                        <div class="h-1.5 w-14 rounded bg-slate-700"></div>
                                        <div class="h-1 w-full rounded bg-slate-200"></div>
                                        <div class="h-1 w-4/5 rounded bg-slate-200"></div>
                                    </div>
                                    <div class="flex flex-wrap gap-1 pt-1">
                                        <span class="h-2.5 w-7 rounded bg-slate-100"></span>
                                        <span class="h-2.5 w-8 rounded bg-slate-100"></span>
                                        <span class="h-2.5 w-6 rounded bg-slate-100"></span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="grid h-full w-36 grid-cols-12 overflow-hidden rounded bg-white shadow-md ring-1 ring-slate-200">
                                <div class="col-span-4 p-2 space-y-2" style="background-color: {{ $tpl->default_accent }}">
                                    <div class="mx-auto h-6 w-6 rounded-full bg-white/30"></div>
                                    <div class="h-1.5 w-full rounded bg-white/80"></div>
                                    <div class="h-1 w-3/4 rounded bg-white/50"></div>
                                    <div class="pt-2 space-y-1">
                                        <div class="h-1 w-full rounded bg-white/40"></div>
                                        <div class="h-1 w-5/6 rounded bg-white/40"></div>
                                    </div>
                                </div>
                                <div class="col-span-8 p-2.5 space-y-2">
                                    <div class="h-1.5 w-12 rounded" style="background-color: {{ $tpl->default_accent }}"></div>
                                    <div class="h-1 w-full rounded bg-slate-200"></div>
                                    <div class="h-1 w-5/6 rounded bg-slate-200"></div>
                                    <div class="pt-1 h-1.5 w-14 rounded" style="background-color: {{ $tpl->default_accent }}"></div>
                                    <div class="h-1 w-full rounded bg-slate-200"></div>
                                    <div class="h-1 w-4/5 rounded bg-slate-200"></div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col bg-white p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-bold text-slate-900">{{ $tpl->name }}</h3>
                            <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">{{ $tpl->category }}</span>
                        </div>
                        <p class="mt-2 flex-1 text-xs leading-relaxed text-slate-600">{{ $tpl->description }}</p>
                        <a href="{{ route('resumes.quick-start', ['template' => $tpl->slug]) }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-bold text-white transition group-hover:bg-indigo-600">
                            Gunakan Template Ini
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
