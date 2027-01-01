@extends('layouts.app')

@section('title', 'Template Index — CV KITA')

@section('content')
<div x-data="{ query: '', preset: 'engineer' }" class="min-h-[calc(100vh-8rem)] bg-[#F7F7F5] pb-20">
    {{-- Header Strip --}}
    <div class="border-b border-[#09090B]/12 bg-white">
        <div class="mx-auto max-w-[1440px] px-4 py-12 sm:px-6 lg:px-8">
            <div class="font-mono-tech text-[11px] font-bold uppercase tracking-widest text-[#0047FF]">TEMPLATE INDEX // A4 VECTOR</div>
            <h1 class="font-display mt-2 text-4xl font-extrabold tracking-[-0.04em] text-[#09090B] sm:text-5xl">
                Pilih arsitektur CV-mu.
            </h1>
            <p class="mt-2.5 max-w-2xl text-sm text-zinc-600">
                Uji warna aksen dan pilih persona contoh langsung sebelum masuk ke studio editor penuh.
            </p>

            {{-- Filter & Persona Controls --}}
            <div class="mt-7 flex flex-col justify-between gap-3 border-t border-[#09090B]/10 pt-5 lg:flex-row lg:items-center">
                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach ($categories as $cat)
                        <a href="{{ route('templates.index', $cat === 'Semua' ? [] : ['category' => $cat]) }}"
                            class="rounded-md px-3.5 py-2 font-mono-tech text-[11px] font-bold uppercase tracking-wider transition {{ $activeCategory === $cat ? 'bg-[#09090B] text-[#C8FF00]' : 'border border-[#09090B]/15 bg-[#F7F7F5] text-zinc-600 hover:border-[#09090B]' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="inline-flex items-center rounded-md border border-[#09090B]/15 bg-[#F7F7F5] p-1 font-mono-tech text-[10px] font-bold uppercase">
                        <span class="px-2 text-zinc-400">PRESET:</span>
                        <button type="button" @click="preset = 'engineer'" :class="preset === 'engineer' ? 'bg-[#09090B] text-white' : 'text-zinc-600'" class="rounded-sm px-2.5 py-1 transition">Engineer</button>
                        <button type="button" @click="preset = 'designer'" :class="preset === 'designer' ? 'bg-[#09090B] text-white' : 'text-zinc-600'" class="rounded-sm px-2.5 py-1 transition">Designer</button>
                        <button type="button" @click="preset = 'freshgrad'" :class="preset === 'freshgrad' ? 'bg-[#09090B] text-white' : 'text-zinc-600'" class="rounded-sm px-2.5 py-1 transition">Fresh Grad</button>
                    </div>

                    <div class="relative w-full sm:w-56">
                        <input type="text" x-model="query" placeholder="Filter template..."
                            class="w-full rounded-md border border-[#09090B]/15 bg-white py-2 pl-8 pr-3 text-xs font-medium text-[#09090B] outline-none focus:border-[#0047FF]">
                        <svg class="pointer-events-none absolute left-2.5 top-2.5 h-3.5 w-3.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Exposed Hairline Template Grid --}}
    <div class="mx-auto max-w-[1440px] px-4 pt-10 sm:px-6 lg:px-8">
        <div class="grid border-l border-t border-[#09090B]/15 bg-white md:grid-cols-3">
            @foreach ($templates as $idx => $tpl)
                <div
                    x-data="{
                        accent: '{{ $tpl->default_accent }}',
                        nameLower: '{{ strtolower($tpl->name.' '.$tpl->category.' '.$tpl->description) }}',
                        swatches: ['#09090B', '#0047FF', '#0F766E', '#6D28D9', '#B45309']
                    }"
                    x-show="!query.trim() || nameLower.includes(query.toLowerCase())"
                    class="flex flex-col justify-between border-b border-r border-[#09090B]/15 p-6 transition hover:bg-[#FAFAFA]"
                >
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="font-mono-tech text-[11px] font-bold text-zinc-400">TPL—0{{ $idx + 1 }}</span>
                            @if ($tpl->badge)
                                <span class="rounded-xs bg-[#C8FF00] px-2 py-0.5 font-mono-tech text-[10px] font-bold uppercase text-[#09090B]">{{ $tpl->badge }}</span>
                            @endif
                        </div>

                        <h2 class="font-display mt-2 text-2xl font-extrabold text-[#09090B]">{{ $tpl->name }}</h2>
                        <p class="mt-1 text-xs leading-relaxed text-zinc-500">{{ $tpl->description }}</p>

                        {{-- Preview Stage --}}
                        <div class="swiss-drafting-bg mt-5 flex aspect-[1/1.28] items-stretch overflow-hidden rounded-sm border border-[#09090B]/12 p-4">
                            <div class="flex w-full overflow-hidden rounded-[2px] bg-white shadow-xl ring-1 ring-[#09090B]/12">
                                @if ($tpl->slug === 'ats-classic')
                                    <div class="w-full p-4 text-[9px] leading-relaxed">
                                        <div class="border-b-2 pb-2" :style="`border-color: ${accent}`">
                                            <div class="text-xs font-extrabold" :style="`color: ${accent}`" x-text="preset === 'designer' ? 'Nadia Larasati' : (preset === 'freshgrad' ? 'Bagas Mahendra' : 'Raka Pratama')"></div>
                                            <div class="text-[9px] font-semibold text-zinc-500" x-text="preset === 'designer' ? 'Senior Product Designer' : (preset === 'freshgrad' ? 'Junior Data Analyst' : 'Senior Full-Stack Engineer')"></div>
                                            <div class="mt-0.5 font-mono-tech text-[7.5px] text-zinc-400">kontak@email.id | Indonesia</div>
                                        </div>
                                        <div class="mt-2.5 space-y-2">
                                            <div>
                                                <div class="border-b border-zinc-200 pb-0.5 text-[8px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Ringkasan</div>
                                                <p class="mt-1 text-zinc-600">Profesional dengan rekam jejak terukur di industri teknologi dan produk digital Indonesia.</p>
                                            </div>
                                            <div>
                                                <div class="border-b border-zinc-200 pb-0.5 text-[8px] font-bold uppercase tracking-widest" :style="`color: ${accent}`">Pengalaman Kerja</div>
                                                <div class="mt-1 font-bold">Lead / Senior Role</div>
                                                <ul class="mt-1 list-disc space-y-0.5 pl-3 text-zinc-600">
                                                    <li>Peningkatan performa & konversi produk yang terukur.</li>
                                                    <li>Kolaborasi lintas tim dengan standar dokumentasi rapi.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($tpl->slug === 'modern-minimal')
                                    <div class="w-full text-[9px] leading-relaxed">
                                        <div class="h-1.5 w-full" :style="`background-color: ${accent}`"></div>
                                        <div class="p-4">
                                            <div class="flex items-start justify-between border-b border-zinc-100 pb-2">
                                                <div>
                                                    <div class="text-xs font-extrabold text-[#09090B]" x-text="preset === 'designer' ? 'Nadia Larasati' : (preset === 'freshgrad' ? 'Bagas Mahendra' : 'Raka Pratama')"></div>
                                                    <div class="text-[9px] font-bold" :style="`color: ${accent}`" x-text="preset === 'designer' ? 'Senior Product Designer' : (preset === 'freshgrad' ? 'Junior Data Analyst' : 'Senior Full-Stack Engineer')"></div>
                                                </div>
                                                <div class="text-right text-[7.5px] text-zinc-400">ID</div>
                                            </div>
                                            <div class="mt-2.5 space-y-2.5">
                                                <div class="border-l-2 border-zinc-200 pl-2">
                                                    <div class="font-bold">Pengalaman Inti</div>
                                                    <p class="mt-0.5 text-zinc-600">Eksekusi produk berskala produksi dengan metrik terukur dan kualitas tinggi.</p>
                                                </div>
                                                <div class="flex flex-wrap gap-1">
                                                    <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[7.5px] font-semibold">Core Skill</span>
                                                    <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[7.5px] font-semibold">Tools</span>
                                                    <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[7.5px] font-semibold">Analytics</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="grid w-full grid-cols-12 text-[8.5px] leading-relaxed">
                                        <div class="col-span-4 p-3 text-white" :style="`background-color: ${accent}`">
                                            <div class="mx-auto mb-2 h-8 w-8 rounded-full bg-white/25"></div>
                                            <div class="text-[10.5px] font-extrabold leading-tight" x-text="preset === 'designer' ? 'Nadia Larasati' : (preset === 'freshgrad' ? 'Bagas Mahendra' : 'Raka Pratama')"></div>
                                            <div class="mt-3 flex flex-wrap gap-1">
                                                <span class="rounded bg-white/15 px-1 py-0.5 text-[7px]">Skill 1</span>
                                                <span class="rounded bg-white/15 px-1 py-0.5 text-[7px]">Skill 2</span>
                                            </div>
                                        </div>
                                        <div class="col-span-8 p-3.5 space-y-2">
                                            <div>
                                                <div class="border-b-2 pb-0.5 text-[8px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Ringkasan</div>
                                                <p class="mt-1 text-zinc-600">Struktur eksekutif 2 kolom untuk menonjolkan keahlian dan pengalaman inti.</p>
                                            </div>
                                            <div>
                                                <div class="border-b-2 pb-0.5 text-[8px] font-extrabold uppercase" :style="`color: ${accent}; border-color: ${accent}`">Pengalaman</div>
                                                <div class="mt-1 font-bold">Senior / Specialist</div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="font-mono-tech text-[10px] font-bold uppercase text-zinc-400">INK ACCENT</span>
                            <div class="flex items-center gap-1.5">
                                <template x-for="hex in swatches" :key="hex">
                                    <button type="button" @click="accent = hex"
                                        :style="`background-color: ${hex}`"
                                        :class="accent === hex ? 'ring-2 ring-offset-2 ring-[#0047FF] scale-110' : 'opacity-75 hover:opacity-100'"
                                        class="h-5 w-5 rounded-xs transition"></button>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}&preset=${preset}`"
                                class="inline-flex items-center justify-center rounded-md bg-[#09090B] px-3 py-2.5 font-mono-tech text-[11px] font-bold uppercase text-white transition hover:bg-[#0047FF]">
                                Pakai Preset ↗
                            </a>
                            <a :href="`{{ route('resumes.quick-start') }}?template={{ $tpl->slug }}&color=${encodeURIComponent(accent)}&blank=1`"
                                class="inline-flex items-center justify-center rounded-md border border-[#09090B]/15 bg-white px-3 py-2.5 font-mono-tech text-[11px] font-bold uppercase text-[#09090B] transition hover:border-[#09090B]">
                                Mulai Kosong
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
