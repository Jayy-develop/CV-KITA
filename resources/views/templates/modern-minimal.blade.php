{{-- Modern Minimal: Top accent strip, refined typography, soft skill pills & clean timeline --}}
<div class="space-y-4">
    <div class="-mx-2 -mt-2 mb-4 h-1.5 rounded-full" style="background-color: {{ $accent }};"></div>

    {{-- Header --}}
    <header class="flex items-start justify-between gap-6 pb-3 border-b border-slate-200">
        <div class="flex items-center gap-4">
            @if (!empty($photoSrc))
                <img src="{{ $photoSrc }}" alt="Foto" class="h-16 w-16 shrink-0 rounded-full object-cover ring-2 ring-offset-2" style="--tw-ring-color: {{ $accent }};">
            @endif
            <div>
                <h1 class="text-[24px] font-extrabold tracking-tight text-slate-900 leading-tight">
                    {{ $personal['fullName'] ?: 'Nama Lengkap Anda' }}
                </h1>
                @if (!empty($personal['jobTitle']))
                    <p class="mt-0.5 text-[13px] font-semibold" style="color: {{ $accent }};">{{ $personal['jobTitle'] }}</p>
                @endif
            </div>
        </div>
        @if (count($contacts))
            <div class="text-right text-[10px] leading-relaxed text-slate-600 space-y-0.5 max-w-[230px]">
                @foreach ($contacts as $item)
                    <div class="truncate">{{ $item }}</div>
                @endforeach
            </div>
        @endif
    </header>

    @foreach ($sections as $section)
        @php
            $key = $section['key'];
            $heading = $lang === 'en' ? ($section['label_en'] ?? $key) : ($section['label_id'] ?? $key);
        @endphp

        @if ($key === 'summary' && !empty(trim((string) ($content['summary'] ?? ''))))
            <section class="avoid-break">
                <div class="mb-1.5 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $accent }};"></span>
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" style="color: {{ $accent }};">{{ $heading }}</h2>
                </div>
                <p class="text-slate-700 whitespace-pre-line">{{ $content['summary'] }}</p>
            </section>
        @elseif ($key === 'experiences' && !empty($content['experiences']))
            <section>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $accent }};"></span>
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" style="color: {{ $accent }};">{{ $heading }}</h2>
                </div>
                <div class="space-y-3 border-l-2 border-slate-200 pl-3.5">
                    @foreach ($content['experiences'] as $exp)
                        <div class="avoid-break">
                            <div class="flex items-baseline justify-between gap-2">
                                <h3 class="font-bold text-slate-900 text-[12px]">{{ $exp['role'] ?? '' }}</h3>
                                <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-[9.5px] font-semibold text-slate-600">
                                    {{ $exp['startDate'] ?? '' }}{{ !empty($exp['startDate']) ? ' – ' : '' }}{{ !empty($exp['isCurrent']) ? ($lang === 'en' ? 'Present' : 'Sekarang') : ($exp['endDate'] ?? '') }}
                                </span>
                            </div>
                            <div class="text-[11px] font-medium" style="color: {{ $accent }};">
                                {{ $exp['company'] ?? '' }}@if(!empty($exp['location'])) <span class="text-slate-400">· {{ $exp['location'] }}</span>@endif
                            </div>
                            @if (!empty($exp['highlights']))
                                <ul class="mt-1 list-disc space-y-0.5 pl-4 text-slate-700">
                                    @foreach ($exp['highlights'] as $hl)
                                        @if (trim((string) $hl) !== '')
                                            <li>{{ $hl }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'educations' && !empty($content['educations']))
            <section>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $accent }};"></span>
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" style="color: {{ $accent }};">{{ $heading }}</h2>
                </div>
                <div class="space-y-2">
                    @foreach ($content['educations'] as $edu)
                        <div class="avoid-break flex items-start justify-between gap-3 rounded-lg bg-slate-50/80 p-2.5 border border-slate-100">
                            <div>
                                <div class="font-bold text-slate-900">{{ $edu['institution'] ?? '' }}</div>
                                <div class="text-slate-700">{{ trim(($edu['degree'] ?? '').(!empty($edu['field']) ? ' · '.$edu['field'] : '')) }}</div>
                                @if (!empty($edu['notes']))
                                    <div class="mt-0.5 text-[10px] text-slate-500">{{ $edu['notes'] }}</div>
                                @endif
                            </div>
                            <div class="shrink-0 text-right text-[10px] text-slate-500">
                                <div class="font-semibold text-slate-700">{{ $edu['startDate'] ?? '' }}{{ !empty($edu['endDate']) ? ' – '.$edu['endDate'] : '' }}</div>
                                @if (!empty($edu['gpa']))
                                    <div>GPA {{ $edu['gpa'] }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'skills' && !empty($content['skills']))
            <section class="avoid-break">
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $accent }};"></span>
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" style="color: {{ $accent }};">{{ $heading }}</h2>
                </div>
                <div class="space-y-2">
                    @foreach ($content['skills'] as $sk)
                        @php $pills = array_filter(array_map('trim', explode(',', $sk['items'] ?? ''))); @endphp
                        <div>
                            @if (!empty($sk['category']))
                                <div class="mb-1 text-[10.5px] font-bold text-slate-700">{{ $sk['category'] }}</div>
                            @endif
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($pills as $pill)
                                    <span class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-medium text-slate-700">{{ $pill }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'projects' && !empty($content['projects']))
            <section>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $accent }};"></span>
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" style="color: {{ $accent }};">{{ $heading }}</h2>
                </div>
                <div class="grid grid-cols-1 gap-2">
                    @foreach ($content['projects'] as $proj)
                        <div class="avoid-break rounded-lg border border-slate-200/80 p-2.5">
                            <div class="flex items-baseline justify-between gap-2">
                                <div class="font-bold text-slate-900">{{ $proj['name'] ?? '' }}</div>
                                <span class="text-[10px] text-slate-500">{{ $proj['date'] ?? '' }}</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 text-[10px]">
                                @if (!empty($proj['role']))<span class="font-semibold text-slate-600">{{ $proj['role'] }}</span>@endif
                                @if (!empty($proj['url']))<span style="color: {{ $accent }};">{{ $proj['url'] }}</span>@endif
                            </div>
                            @if (!empty($proj['description']))
                                <p class="mt-1 text-slate-700">{{ $proj['description'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'certifications' && !empty($content['certifications']))
            <section class="avoid-break">
                <div class="mb-1.5 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $accent }};"></span>
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" style="color: {{ $accent }};">{{ $heading }}</h2>
                </div>
                <div class="space-y-1">
                    @foreach ($content['certifications'] as $cert)
                        <div class="flex items-baseline justify-between gap-2">
                            <div><span class="font-semibold text-slate-900">{{ $cert['name'] ?? '' }}</span> <span class="text-slate-500">· {{ $cert['issuer'] ?? '' }}</span></div>
                            <span class="text-[10px] text-slate-500">{{ $cert['date'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'languages' && !empty($content['languages']))
            <section class="avoid-break">
                <div class="mb-1.5 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $accent }};"></span>
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" style="color: {{ $accent }};">{{ $heading }}</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($content['languages'] as $lg)
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10.5px] text-slate-700">
                            <strong class="text-slate-900">{{ $lg['name'] ?? '' }}</strong>{{ !empty($lg['level']) ? ' · '.$lg['level'] : '' }}
                        </span>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'customSections' && !empty($content['customSections']))
            <section>
                <div class="mb-1.5 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $accent }};"></span>
                    <h2 class="text-[11px] font-bold uppercase tracking-[0.14em]" style="color: {{ $accent }};">{{ $heading }}</h2>
                </div>
                <div class="space-y-2">
                    @foreach ($content['customSections'] as $cust)
                        <div class="avoid-break">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="font-bold text-slate-900">{{ $cust['title'] ?? '' }}@if(!empty($cust['subtitle'])) <span class="font-normal text-slate-600">— {{ $cust['subtitle'] }}</span>@endif</span>
                                <span class="text-[10px] text-slate-500">{{ $cust['date'] ?? '' }}</span>
                            </div>
                            @if (!empty($cust['description']))
                                <p class="mt-0.5 text-slate-700">{{ $cust['description'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
</div>
