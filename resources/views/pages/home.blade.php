@extends('layouts.app')

@section('title', 'CV Kita — Buat CV Rapi & Siap Kirim dalam 5 Menit')

@section('content')
@php
    $presetsJson = [
        'freshgrad' => [
            'tag' => 'Baru Lulus / Mahasiswa',
            'name' => 'Bagas Mahendra',
            'role' => 'Lulusan Manajemen Bisnis · Universitas Gadjah Mada',
            'meta' => 'bagas@email.id · 0857-2233-4455 · Yogyakarta',
            'summary' => 'Lulusan Manajemen Bisnis (IPK 3.86) dengan pengalaman magang operasional & pemasaran. Terampil mengolah laporan penjualan, mengatur jadwal tim, dan berkomunikasi dengan pelanggan.',
            'company' => 'PT Belanja Nusantara',
            'position' => 'Staf Magang Operasional & Pemasaran',
            'period' => 'Jul – Des 2025',
            'bullets' => [
                'Merapikan laporan stok & penjualan harian yang menghemat 8 jam kerja tiap minggu.',
                'Membantu tim promosi menyusun promo bulanan hingga penjualan naik 15%.',
            ],
            'skills' => ['Microsoft Excel', 'Microsoft Word', 'Presentasi', 'Komunikasi', 'Kerja Tim'],
            'score' => 94,
        ],
        'engineer' => [
            'tag' => 'Karyawan / Profesional',
            'name' => 'Raka Pratama',
            'role' => 'Manajer Operasional & Pengembangan Bisnis',
            'meta' => 'raka@email.id · 0812-3456-7890 · Jakarta Selatan',
            'summary' => 'Profesional berpengalaman 6+ tahun memimpin tim operasional, melayani mitra perusahaan, dan meningkatkan efisiensi kerja harian hingga 40% lebih cepat.',
            'company' => 'PT Nusantara Niaga Mandiri',
            'position' => 'Manajer Operasional',
            'period' => '2023 – Sekarang',
            'bullets' => [
                'Mengelola layanan untuk 450+ mitra aktif setiap bulan dengan kepuasan 98%.',
                'Memimpin tim beranggotakan 8 orang dan menyusun laporan kinerja bulanan.',
            ],
            'skills' => ['Manajemen Tim', 'Laporan Keuangan', 'Microsoft Excel', 'Negosiasi', 'Pelayanan Klien'],
            'score' => 97,
        ],
        'designer' => [
            'tag' => 'Kreatif / Desain',
            'name' => 'Nadia Larasati',
            'role' => 'Desainer Grafis & Konten Media Sosial',
            'meta' => 'nadia@email.id · 0813-9988-7766 · Bandung',
            'summary' => 'Desainer kreatif berpengalaman 5+ tahun membuat materi promosi, poster, katalog produk, serta konten media sosial yang menarik dan mudah diingat.',
            'company' => 'Ruang Karya Kreatif',
            'position' => 'Desainer Grafis Senior',
            'period' => '2023 – Sekarang',
            'bullets' => [
                'Merancang materi promosi kampanye produk yang menaikkan interaksi audiens 34%.',
                'Menyusun panduan warna & tampilan merek agar semua konten tampil seragam.',
            ],
            'skills' => ['Canva', 'Adobe Photoshop', 'Desain Poster', 'Konten Sosial Media', 'Fotografi'],
            'score' => 95,
        ],
    ];
@endphp

{{-- ================= 1. HERO RAMAH + LIVE PREVIEW INTERAKTIF ================= --}}
<section class="border-b border-zinc-200 bg-white pt-10 pb-16 sm:pt-14 sm:pb-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <div class="inline-flex items-center gap-2 rounded-full border border-[#0047FF]/20 bg-[#0047FF]/5 px-4 py-1.5 text-xs font-bold text-[#0047FF]">
                <span class="h-2 w-2 rounded-full bg-[#0047FF]"></span>
                Gratis · Tanpa Watermark · Langsung Jadi PDF A4
            </div>

            <h1 class="font-display mt-5 text-4xl font-extrabold leading-[1.05] tracking-[-0.035em] text-[#09090B] sm:text-5xl lg:text-6xl">
                Buat CV rapi & siap kirim, <span class="text-[#0047FF]">dalam 5 menit.</span>
            </h1>

            <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-zinc-600">
                Cocok untuk pelajar, lulusan baru, hingga karyawan berpengalaman. Tinggal isi data diri, pilih warna favorit, dan unduh PDF yang langsung rapi dibaca HRD.
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('resumes.quick-start') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#0047FF] px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#0047FF]/25 transition hover:bg-[#09090B]">
                    Buat CV Sekarang
                    <span class="text-[#C8FF00]">→</span>
                </a>
                <a href="{{ route('templates.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-zinc-200 bg-white px-6 py-3.5 text-sm font-bold text-[#09090B] transition hover:bg-zinc-50">
                    Lihat Pilihan Template
                </a>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs font-semibold text-zinc-500">
                <span>✓ Langsung coba tanpa daftar</span>
                <span>✓ Mudah dipakai dari laptop & HP</span>
                <span>✓ Cocok untuk BUMN, bank & swasta</span>
            </div>
        </div>

        {{-- Interactive 3-Column Friendly Workbench --}}
        <div
            x-data="{
                presets: @js($presetsJson),
                persona: 'freshgrad',
                tpl: 'ats-classic',
                accent: '#0047FF',
                swatches: ['#09090B', '#0047FF', '#0F766E', '#6D28D9', '#B45309'],
                get active() { return this.presets[this.persona]; }
            }"
            class="mt-12"
        >
            <div class="grid overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-2xl shadow-zinc-200/70 lg:grid-cols-12">
                {{-- Left Friendly Controls --}}
                <div class="flex flex-col justify-between border-b border-zinc-200 bg-white p-5 lg:col-span-3 lg:border-b-0 lg:border-r">
                    <div class="space-y-5">
                        <div>
                            <div class="mb-2 text-xs font-bold text-zinc-400">1. Coba Contoh Profil</div>
                            <div class="space-y-1.5">
                                @foreach (['freshgrad' => 'Baru Lulus / Mahasiswa', 'engineer' => 'Karyawan / Profesional', 'designer' => 'Kreatif / Desain'] as $pKey => $pLabel)
                                    <button type="button" @click="persona = '{{ $pKey }}'"
                                        :class="persona === '{{ $pKey }}' ? 'bg-[#09090B] text-white' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200/70'"
                                        class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-xs font-bold transition">
                                        <span>{{ $pLabel }}</span>
                                        <span x-show="persona === '{{ $pKey }}'" class="h-2 w-2 rounded-full bg-[#C8FF00]"></span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 text-xs font-bold text-zinc-400">2. Pilih Gaya CV</div>
                            <div class="grid gap-1.5">
                                @foreach (['ats-classic' => 'Klasik Rapi (Standar HRD)', 'modern-minimal' => 'Modern Minimalis', 'two-column' => 'Elegan 2 Kolom'] as $tKey => $tLabel)
                                    <button type="button" @click="tpl = '{{ $tKey }}'"
                                        :class="tpl === '{{ $tKey }}' ? 'border-[#0047FF] bg-[#0047FF]/5 text-[#0047FF]' : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300'"
                                        class="rounded-xl border px-3.5 py-2 text-left text-xs font-bold transition">
                                        {{ $tLabel }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 text-xs font-bold text-zinc-400">3. Pilih Warna</div>
                            <div class="flex items-center gap-2.5">
                                <template x-for="hex in swatches" :key="hex">
                                    <button type="button" @click="accent = hex"
                                        :style="`background-color: ${hex}`"
                                        :class="accent === hex ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : 'opacity-80 hover:opacity-100'"
                                        class="h-7 w-7 rounded-full transition"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Center Live A4 Paper --}}
                <div class="swiss-drafting-bg flex flex-col justify-center p-5 sm:p-8 lg:col-span-6">
                    <div class="mx-auto w-full max-w-[490px] overflow-hidden rounded-lg bg-white shadow-xl shadow-black/10 ring-1 ring-black/10">
                        {{-- Klasik Rapi --}}
                        <div x-show="tpl === 'ats-classic'" class="p-6 text-[10.5px] leading-relaxed">
                            <div class="border-b-2 pb-2.5" :style="`border-color: ${accent}`">
                                <div class="text-lg font-extrabold tracking-tight" :style="`color: ${accent}`" x-text="active.name"></div>
                                <div class="text-xs font-semibold text-zinc-600" x-text="active.role"></div>
                                <div class="mt-1 text-[9.5px] text-zinc-400" x-text="active.meta"></div>
                            </div>
                            <div class="mt-3 space-y-2.5">
                                <p class="text-zinc-600" x-text="active.summary"></p>
                                <div>
                                    <div class="border-b border-zinc-200 pb-0.5 text-[9.5px] font-bold uppercase tracking-wider" :style="`color: ${accent}`">Pengalaman</div>
                                    <div class="mt-1 flex justify-between font-bold text-[#09090B]">
                                        <span x-text="active.position + ' · ' + active.company"></span>
                                        <span class="font-normal text-zinc-400" x-text="active.period"></span>
                                    </div>
                                    <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                                        <template x-for="(b, i) in active.bullets" :key="i"><li x-text="b"></li></template>
                                    </ul>
                                </div>
                                <div class="border-t border-zinc-100 pt-2 text-zinc-700" x-text="active.skills.join(' · ')"></div>
                            </div>
                        </div>

                        {{-- Modern Minimalis --}}
                        <div x-show="tpl === 'modern-minimal'" x-cloak class="text-[10.5px] leading-relaxed">
                            <div class="h-2 w-full" :style="`background-color: ${accent}`"></div>
                            <div class="p-6">
                                <div class="flex items-start justify-between border-b border-zinc-100 pb-2.5">
                                    <div>
                                        <div class="text-lg font-extrabold text-[#09090B]" x-text="active.name"></div>
                                        <div class="text-xs font-bold" :style="`color: ${accent}`" x-text="active.role"></div>
                                    </div>
                                    <div class="max-w-[140px] text-right text-[8.5px] text-zinc-400" x-text="active.meta"></div>
                                </div>
                                <div class="mt-3 space-y-2.5">
                                    <p class="text-zinc-600" x-text="active.summary"></p>
                                    <div class="border-l-2 border-zinc-200 pl-3">
                                        <div class="flex justify-between font-bold">
                                            <span x-text="active.position"></span>
                                            <span class="text-[9px] font-normal text-zinc-400" x-text="active.period"></span>
                                        </div>
                                        <div class="text-[9.5px] font-semibold" :style="`color: ${accent}`" x-text="active.company"></div>
                                        <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                                            <template x-for="(b, i) in active.bullets" :key="i"><li x-text="b"></li></template>
                                        </ul>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        <template x-for="(sk, i) in active.skills" :key="i">
                                            <span class="rounded-md bg-zinc-100 px-2 py-0.5 text-[9.5px] font-semibold text-zinc-700" x-text="sk"></span>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Elegan 2 Kolom --}}
                        <div x-show="tpl === 'two-column'" x-cloak class="grid min-h-[290px] grid-cols-12 text-[10px] leading-relaxed">
                            <div class="col-span-4 p-4 text-white" :style="`background-color: ${accent}`">
                                <div class="text-sm font-extrabold leading-tight" x-text="active.name"></div>
                                <div class="mt-0.5 text-[9.5px] text-white/80" x-text="active.role"></div>
                                <div class="mt-3 border-t border-white/20 pt-2 text-[8.5px] text-white/85 break-words" x-text="active.meta"></div>
                                <div class="mt-3 flex flex-wrap gap-1">
                                    <template x-for="(sk, i) in active.skills" :key="i">
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[8.5px]" x-text="sk"></span>
                                    </template>
                                </div>
                            </div>
                            <div class="col-span-8 p-5 space-y-2.5">
                                <p class="text-zinc-600" x-text="active.summary"></p>
                                <div>
                                    <div class="border-b-2 pb-0.5 text-[9.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                    <div class="mt-1 font-bold text-[#09090B]" x-text="active.position"></div>
                                    <div class="text-[9.5px] font-semibold" :style="`color: ${accent}`" x-text="active.company + ' · ' + active.period"></div>
                                    <ul class="mt-1 list-disc space-y-0.5 pl-4 text-zinc-600">
                                        <template x-for="(b, i) in active.bullets" :key="i"><li x-text="b"></li></template>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Friendly Readiness Card --}}
                <div class="flex flex-col justify-between border-t border-zinc-200 bg-[#09090B] p-5 text-white lg:col-span-3 lg:border-l lg:border-t-0">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-zinc-400">Kesiapan CV</span>
                            <span class="rounded-full bg-[#C8FF00] px-2.5 py-0.5 text-[10px] font-extrabold text-[#09090B]">Siap Kirim</span>
                        </div>

                        <div class="mt-3 flex items-baseline gap-1.5">
                            <span class="font-display text-5xl font-extrabold text-white" x-text="active.score"></span>
                            <span class="text-xs font-semibold text-zinc-400">/ 100</span>
                        </div>

                        <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-white/10">
                            <div class="h-full rounded-full bg-[#C8FF00] transition-all duration-300" :style="`width: ${active.score}%`"></div>
                        </div>

                        <ul class="mt-5 space-y-2.5 border-t border-white/10 pt-4 text-xs text-zinc-300">
                            <li class="flex items-center gap-2"><span class="text-[#C8FF00]">✓</span> Format rapi ukuran A4</li>
                            <li class="flex items-center gap-2"><span class="text-[#C8FF00]">✓</span> Mudah dibaca oleh HRD</li>
                            <li class="flex items-center gap-2"><span class="text-[#C8FF00]">✓</span> PDF tajam tanpa watermark</li>
                            <li class="flex items-center gap-2"><span class="text-[#C8FF00]">✓</span> Tersimpan otomatis</li>
                        </ul>
                    </div>

                    <div class="mt-6 space-y-2 border-t border-white/10 pt-4">
                        <a :href="`{{ route('resumes.quick-start') }}?template=${tpl}&color=${encodeURIComponent(accent)}&preset=${persona}`"
                           class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#0047FF] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#1e5bff]">
                            Pakai Contoh Ini →
                        </a>
                        <a href="{{ route('public.resume.pdf', 'raka-pratama') }}"
                           class="flex w-full items-center justify-center rounded-xl border border-white/15 px-4 py-2.5 text-xs font-semibold text-zinc-300 transition hover:bg-white/10 hover:text-white">
                            Lihat Contoh PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2. COCOK UNTUK SEMUA KALANGAN ================= --}}
<section class="border-b border-zinc-200 bg-[#F8F9FB] py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="font-display text-3xl font-extrabold tracking-tight text-[#09090B] sm:text-4xl">
                Dirancang ramah untuk semua kalangan
            </h2>
            <p class="mt-2.5 text-sm text-zinc-600 sm:text-base">
                Baik baru pertama kali melamar kerja maupun sudah berpengalaman, semua jadi terasa gampang.
            </p>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $audiences = [
                    ['icon' => '🎓', 'bg' => 'bg-blue-50', 'title' => 'Lulusan Baru & Mahasiswa', 'desc' => 'Ada contoh CV siap pakai untuk magang, beasiswa, dan kerja pertama.', 'preset' => 'freshgrad'],
                    ['icon' => '💼', 'bg' => 'bg-emerald-50', 'title' => 'Karyawan & Profesional', 'desc' => 'Tampilkan pengalaman kerja dan pencapaian secara tegas & terstruktur.', 'preset' => 'engineer'],
                    ['icon' => '🎨', 'bg' => 'bg-purple-50', 'title' => 'Kreatif & Freelancer', 'desc' => 'Desain bersih dengan warna pilihan serta tautan hasil karya online.', 'preset' => 'designer'],
                    ['icon' => '👨‍👩‍👧', 'bg' => 'bg-amber-50', 'title' => 'Pemula & Bantu Keluarga', 'desc' => 'Tidak perlu jago desain atau Word — cukup isi kolom, hasil otomatis rapi.', 'preset' => 'freshgrad'],
                ];
            @endphp

            @foreach ($audiences as $a)
                <a href="{{ route('resumes.quick-start', ['preset' => $a['preset']]) }}" class="group flex flex-col justify-between rounded-2xl border border-zinc-200 bg-white p-6 transition hover:-translate-y-1 hover:border-[#0047FF]/40 hover:shadow-lg">
                    <div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $a['bg'] }} text-2xl">
                            {{ $a['icon'] }}
                        </div>
                        <h3 class="font-display mt-4 text-lg font-extrabold text-[#09090B] group-hover:text-[#0047FF]">{{ $a['title'] }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-zinc-500">{{ $a['desc'] }}</p>
                    </div>
                    <span class="mt-5 inline-flex items-center gap-1 text-xs font-bold text-[#0047FF]">
                        Coba sekarang →
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 3. 3 LANGKAH SUPER MUDAH ================= --}}
<section id="cara-pakai" class="border-b border-zinc-200 bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-block rounded-full bg-zinc-100 px-3.5 py-1 text-xs font-bold text-zinc-600">Cara Pakai</span>
            <h2 class="font-display mt-3 text-3xl font-extrabold tracking-tight text-[#09090B] sm:text-4xl">
                Cuma 3 langkah sederhana
            </h2>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <div class="rounded-2xl border border-zinc-200 bg-[#F8F9FB] p-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#09090B] text-sm font-extrabold text-[#C8FF00]">1</div>
                <h3 class="font-display mt-4 text-xl font-extrabold text-[#09090B]">Pilih Template</h3>
                <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                    Pilih gaya CV yang kamu suka. Tenang, nanti bisa diganti kapan saja tanpa perlu mengetik ulang.
                </p>
            </div>

            <div class="rounded-2xl border border-zinc-200 bg-[#F8F9FB] p-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#0047FF] text-sm font-extrabold text-white">2</div>
                <h3 class="font-display mt-4 text-xl font-extrabold text-[#09090B]">Isi Data & Pengalaman</h3>
                <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                    Ketik nama, pendidikan, dan pengalaman di kolom kiri. Hasilnya langsung tampil rapi di kertas sebelah kanan.
                </p>
            </div>

            <div class="rounded-2xl border border-zinc-200 bg-[#F8F9FB] p-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#09090B] text-sm font-extrabold text-[#C8FF00]">3</div>
                <h3 class="font-display mt-4 text-xl font-extrabold text-[#09090B]">Unduh PDF & Kirim</h3>
                <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                    Klik Unduh PDF untuk file A4 tajam siap kirim lewat WhatsApp, email, atau situs lowongan kerja.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ================= 4. GALERI TEMPLATE A4 INTERAKTIF ================= --}}
<section class="carbon-grid-bg border-b border-white/10 py-16 text-white sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="inline-block rounded-full bg-white/10 px-3.5 py-1 text-xs font-bold text-[#C8FF00]">Pilihan Desain</span>
                <h2 class="font-display mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Template rapi yang disukai HRD
                </h2>
                <p class="mt-1.5 text-sm text-zinc-400">Klik titik warna di bawah kartu untuk melihat perubahan warnanya langsung.</p>
            </div>
            <a href="{{ route('templates.index') }}" class="text-sm font-bold text-[#C8FF00] hover:underline">Lihat semua template →</a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($templates as $tpl)
                <div
                    x-data="{ accent: '{{ $tpl->default_accent }}', swatches: ['#09090B', '#0047FF', '#0F766E', '#6D28D9', '#B45309'] }"
                    class="flex flex-col justify-between rounded-2xl border border-white/12 bg-white/[0.04] p-5 transition hover:border-white/25 hover:bg-white/[0.07]"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <h3 class="font-display text-xl font-extrabold text-white">{{ $tpl->name }}</h3>
                            <p class="text-xs text-zinc-400">{{ $tpl->category }}</p>
                        </div>
                        @if ($tpl->badge)
                            <span class="rounded-full bg-[#C8FF00] px-2.5 py-0.5 text-[10px] font-extrabold text-[#09090B]">{{ $tpl->badge }}</span>
                        @endif
                    </div>

                    <div class="flex aspect-[1/1.25] w-full overflow-hidden rounded-lg bg-white text-[#09090B] shadow-2xl">
                        @if ($tpl->slug === 'ats-classic')
                            <div class="w-full p-5 text-[9.5px] leading-relaxed">
                                <div class="border-b-2 pb-2" :style="`border-color: ${accent}`">
                                    <div class="text-sm font-extrabold" :style="`color: ${accent}`">Raka Pratama</div>
                                    <div class="text-[10px] font-semibold text-zinc-500">Manajer Operasional</div>
                                </div>
                                <div class="mt-3 space-y-2.5">
                                    <div>
                                        <div class="border-b border-zinc-200 pb-0.5 text-[8.5px] font-bold uppercase" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                        <div class="mt-1 font-bold">Manajer Operasional</div>
                                        <ul class="mt-1 list-disc space-y-0.5 pl-3.5 text-zinc-600">
                                            <li>Mengelola 450+ mitra aktif setiap bulan.</li>
                                            <li>Memimpin tim beranggotakan 8 orang.</li>
                                        </ul>
                                    </div>
                                    <div>
                                        <div class="border-b border-zinc-200 pb-0.5 text-[8.5px] font-bold uppercase" :style="`color: ${accent}`">Keahlian</div>
                                        <div class="mt-1 text-zinc-600">Manajemen Tim · Microsoft Excel · Negosiasi</div>
                                    </div>
                                </div>
                            </div>
                        @elseif ($tpl->slug === 'modern-minimal')
                            <div class="w-full text-[9.5px] leading-relaxed">
                                <div class="h-2 w-full" :style="`background-color: ${accent}`"></div>
                                <div class="p-5 space-y-3">
                                    <div class="border-b border-zinc-100 pb-2">
                                        <div class="text-sm font-extrabold">Nadia Larasati</div>
                                        <div class="text-[10px] font-bold" :style="`color: ${accent}`">Desainer Grafis & Konten</div>
                                    </div>
                                    <div class="border-l-2 border-zinc-200 pl-2.5">
                                        <div class="font-bold">Desainer Grafis Senior</div>
                                        <div class="text-[8.5px] font-semibold" :style="`color: ${accent}`">Ruang Karya Kreatif</div>
                                        <p class="mt-0.5 text-zinc-600">Materi promosi produk menaikkan interaksi 34%.</p>
                                    </div>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">Canva</span>
                                        <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">Photoshop</span>
                                        <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[8px] font-semibold">Konten</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="grid w-full grid-cols-12 text-[9px] leading-relaxed">
                                <div class="col-span-4 p-3.5 text-white" :style="`background-color: ${accent}`">
                                    <div class="mb-2 h-9 w-9 rounded-full bg-white/25"></div>
                                    <div class="text-xs font-extrabold leading-tight">Bagas Mahendra</div>
                                    <div class="mt-0.5 text-[8px] text-white/80">Lulusan Baru</div>
                                    <div class="mt-3 flex flex-wrap gap-1">
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7.5px]">Excel</span>
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7.5px]">Presentasi</span>
                                    </div>
                                </div>
                                <div class="col-span-8 p-4 space-y-2.5">
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                        <div class="mt-1 font-bold">Staf Magang Operasional</div>
                                        <p class="mt-0.5 text-zinc-600">Laporan stok harian hemat 8 jam/minggu.</p>
                                    </div>
                                    <div>
                                        <div class="border-b-2 pb-0.5 text-[8.5px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pendidikan</div>
                                        <div class="mt-1 font-bold">UGM — Manajemen (3.86)</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5">
                            <template x-for="hex in swatches" :key="hex">
                                <button type="button" @click="accent = hex"
                                    :style="`background-color: ${hex}`"
                                    :class="accent === hex ? 'ring-2 ring-[#C8FF00] scale-110' : 'opacity-70 hover:opacity-100'"
                                    class="h-5 w-5 rounded-full border border-white/25 transition"></button>
                            </template>
                        </div>
                        <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}`"
                           class="rounded-xl bg-[#0047FF] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#C8FF00] hover:text-[#09090B]">
                            Pakai Template
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 5. PERBANDINGAN SEDERHANA ================= --}}
<section class="border-b border-zinc-200 bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="font-display text-3xl font-extrabold tracking-tight text-[#09090B] sm:text-4xl">
                Lebih praktis dari bikin manual di Word
            </h2>
            <p class="mt-2 text-sm text-zinc-500">Fokus saja ke isi pengalamanmu, urusan kerapian biar CV Kita yang atur.</p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-zinc-200 bg-[#F8F9FB] p-7">
                <div class="inline-flex items-center gap-2 rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700">
                    ✕ Cara Lama (Manual)
                </div>
                <ul class="mt-5 space-y-3 text-sm text-zinc-600">
                    <li class="flex items-start gap-2.5"><span class="font-bold text-rose-500">✕</span> Tambah 1 baris, letak teks & garis langsung berantakan</li>
                    <li class="flex items-start gap-2.5"><span class="font-bold text-rose-500">✕</span> Desain terlalu ramai kadang susah dibaca sistem HRD</li>
                    <li class="flex items-start gap-2.5"><span class="font-bold text-rose-500">✕</span> Harus bikin ulang dari nol kalau mau ganti tampilan</li>
                    <li class="flex items-start gap-2.5"><span class="font-bold text-rose-500">✕</span> File sering hilang atau lupa mana versi terbaru</li>
                </ul>
            </div>

            <div class="rounded-2xl border-2 border-[#0047FF] bg-white p-7 shadow-xl shadow-[#0047FF]/10">
                <div class="inline-flex items-center gap-2 rounded-full bg-[#0047FF] px-3 py-1 text-xs font-bold text-white">
                    ✓ Pakai CV Kita
                </div>
                <ul class="mt-5 space-y-3 text-sm font-medium text-[#09090B]">
                    <li class="flex items-start gap-2.5"><span class="font-bold text-[#0047FF]">✓</span> Otomatis rapi ukuran kertas A4 setiap kali mengetik</li>
                    <li class="flex items-start gap-2.5"><span class="font-bold text-[#0047FF]">✓</span> Tulisan di PDF tajam & mudah dibaca oleh HRD</li>
                    <li class="flex items-start gap-2.5"><span class="font-bold text-[#0047FF]">✓</span> Ganti desain, warna, atau bahasa Indonesia/Inggris 1 klik</li>
                    <li class="flex items-start gap-2.5"><span class="font-bold text-[#0047FF]">✓</span> Semua versi CV tersimpan rapi di 1 akun + bisa kirim lewat link</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- ================= 6. CERITA PENGGUNA ================= --}}
<section class="border-b border-zinc-200 bg-[#F8F9FB] py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="font-display text-3xl font-extrabold tracking-tight text-[#09090B] sm:text-4xl">
                Disukai pencari kerja & keluarga
            </h2>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @php
                $stories = [
                    ['quote' => 'Gampang banget dipakainya! Saya bantu adik saya yang baru lulus kuliah bikin CV pertamanya, 10 menit langsung jadi PDF rapi.', 'name' => 'Rina Wulandari', 'role' => 'Kakak & Staf HR · Bekasi', 'init' => 'RW', 'color' => 'bg-blue-100 text-[#0047FF]'],
                    ['quote' => 'Suka banget sama skor kelengkapan CV-nya. Jadi tahu bagian mana yang masih kurang sebelum kirim lamaran ke BUMN.', 'name' => 'Bagas Mahendra', 'role' => 'Lulusan Baru · Yogyakarta', 'init' => 'BM', 'color' => 'bg-emerald-100 text-emerald-700'],
                    ['quote' => 'Bisa simpan 2 versi CV sekaligus (Bahasa Indonesia & Inggris) dan link CV-nya tinggal ditaruh di profil LinkedIn. Gratis pula!', 'name' => 'Dimas Nugroho', 'role' => 'Karyawan Swasta · Jakarta', 'init' => 'DN', 'color' => 'bg-amber-100 text-amber-800'],
                ];
            @endphp
            @foreach ($stories as $st)
                <div class="flex flex-col justify-between rounded-2xl border border-zinc-200 bg-white p-6">
                    <div>
                        <div class="text-sm text-amber-400">★★★★★</div>
                        <p class="mt-3 text-sm leading-relaxed text-zinc-700">“{{ $st['quote'] }}”</p>
                    </div>
                    <div class="mt-5 flex items-center gap-3 border-t border-zinc-100 pt-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full text-xs font-extrabold {{ $st['color'] }}">{{ $st['init'] }}</span>
                        <div>
                            <div class="text-sm font-bold text-[#09090B]">{{ $st['name'] }}</div>
                            <div class="text-xs text-zinc-500">{{ $st['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 7. FAQ RAMAH PEMULA ================= --}}
<section id="faq" class="border-b border-zinc-200 bg-white py-16 sm:py-20">
    <div x-data="{ openFaq: 0 }" class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="font-display text-3xl font-extrabold tracking-tight text-[#09090B]">Pertanyaan Umum</h2>
        </div>

        @php
            $faqs = [
                ['q' => 'Apakah CV Kita benar-benar gratis?', 'a' => 'Ya, gratis! Kamu bisa membuat CV, mengganti template & warna, sampai mengunduh file PDF ukuran A4 tanpa watermark.'],
                ['q' => 'Apakah harus daftar akun dulu sebelum mencoba?', 'a' => 'Tidak harus. Kamu bisa langsung klik "Buat CV Sekarang" dan mulai mengetik. Kalau nanti ingin menyimpan banyak CV agar tidak hilang, baru daftar akun secara gratis.'],
                ['q' => 'Apakah aman digunakan untuk melamar ke BUMN, bank, dan perusahaan swasta?', 'a' => 'Sangat aman. Format CV kami dibuat rapi mengikuti standar seleksi HRD sehingga tulisan di dalam PDF mudah dibaca oleh rekruter maupun sistem seleksi otomatis.'],
                ['q' => 'Bisakah dipakai dari HP?', 'a' => 'Bisa. Tampilan editor otomatis menyesuaikan layar HP dengan tombol pindah cepat antara kolom isian dan tampilan kertas A4.'],
            ];
        @endphp

        <div class="mt-8 divide-y divide-zinc-200 rounded-2xl border border-zinc-200 bg-[#F8F9FB] px-6">
            @foreach ($faqs as $idx => $faq)
                <div>
                    <button type="button" @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                        class="flex w-full items-center justify-between gap-4 py-4 text-left">
                        <span class="text-sm font-bold text-[#09090B] sm:text-base">{{ $faq['q'] }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-base font-bold text-[#09090B] shadow-xs"
                              x-text="openFaq === {{ $idx }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" x-cloak class="pb-4 pr-8 text-sm leading-relaxed text-zinc-600">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 8. CTA PENUTUP ================= --}}
<section class="bg-[#0047FF] text-white">
    <div class="mx-auto max-w-5xl px-4 py-16 text-center sm:px-6 lg:px-8">
        <h2 class="font-display text-3xl font-extrabold tracking-tight sm:text-5xl">
            Yuk, buat CV pertamamu sekarang!
        </h2>
        <p class="mx-auto mt-3 max-w-xl text-sm text-blue-100 sm:text-base">
            Tidak perlu ribet atur kertas. Mulai dari contoh siap edit dan unduh PDF rapi dalam hitungan menit.
        </p>
        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('resumes.quick-start') }}" class="rounded-xl bg-[#09090B] px-7 py-3.5 text-sm font-bold text-white shadow-xl transition hover:bg-[#C8FF00] hover:text-[#09090B]">
                Buat CV Gratis Sekarang →
            </a>
            <a href="{{ route('login') }}" class="rounded-xl border border-white/30 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                Masuk Akun
            </a>
        </div>
    </div>
</section>
@endsection
