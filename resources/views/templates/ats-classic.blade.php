{{-- ATS Classic: Clean single-column layout optimized for ATS & recruiters --}}
<div class="space-y-4">
    {{-- Header --}}
    <header class="border-b-2 pb-3.5" style="border-color: {{ $accent }};">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1">
                <h1 class="text-[22px] font-bold tracking-tight leading-tight" style="color: {{ $accent }};">
                    {{ $personal['fullName'] ?: 'Nama Lengkap Anda' }}
                </h1>
                @if (!empty($personal['jobTitle']))
                    <p class="mt-0.5 text-[13px] font-semibold text-slate-600">{{ $personal['jobTitle'] }}</p>
                @endif
                @if (count($contacts))
                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[10.5px] text-slate-600">
                        @foreach ($contacts as $i => $item)
                            <span>{{ $item }}</span>
                            @if ($i < count($contacts) - 1)
                                <span class="text-slate-300">|</span>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
            @if (!empty($photoSrc))
                <img src="{{ $photoSrc }}" alt="Foto" class="h-16 w-16 shrink-0 rounded-lg border border-slate-200 object-cover">
            @endif
        </div>
    </header>

    {{-- Ordered sections --}}
    @foreach ($sections as $section)
        @php
            $key = $section['key'];
            $heading = $lang === 'en' ? ($section['label_en'] ?? $key) : ($section['label_id'] ?? $key);
        @endphp

        @if ($key === 'summary' && !empty(trim((string) ($content['summary'] ?? ''))))
            <section class="avoid-break">
                <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" style="color: {{ $accent }};">
                    {{ $heading }}
                </h2>
                <p class="text-slate-700 whitespace-pre-line">{{ $content['summary'] }}</p>
            </section>
        @elseif ($key === 'experiences' && !empty($content['experiences']))
            <section>
                <h2 class="mb-2 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" style="color: {{ $accent }};">
                    {{ $heading }}
                </h2>
                <div class="space-y-3">
                    @foreach ($content['experiences'] as $exp)
                        <div class="avoid-break">
                            <div class="flex items-baseline justify-between gap-2">
                                <h3 class="font-bold text-slate-900 text-[12px]">{{ $exp['role'] ?? '' }}</h3>
                                <span class="shrink-0 text-[10.5px] font-medium text-slate-500">
                                    {{ $exp['startDate'] ?? '' }}{{ !empty($exp['startDate']) ? ' – ' : '' }}{{ !empty($exp['isCurrent']) ? ($lang === 'en' ? 'Present' : 'Sekarang') : ($exp['endDate'] ?? '') }}
                                </span>
                            </div>
                            <div class="flex items-baseline justify-between gap-2 text-[11px] font-semibold text-slate-600">
                                <span>{{ $exp['company'] ?? '' }}</span>
                                @if (!empty($exp['location']))
                                    <span class="font-normal text-slate-500">{{ $exp['location'] }}</span>
                                @endif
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
                <h2 class="mb-2 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" style="color: {{ $accent }};">
                    {{ $heading }}
                </h2>
                <div class="space-y-2.5">
                    @foreach ($content['educations'] as $edu)
                        <div class="avoid-break">
                            <div class="flex items-baseline justify-between gap-2">
                                <h3 class="font-bold text-slate-900">{{ $edu['institution'] ?? '' }}</h3>
                                <span class="shrink-0 text-[10.5px] text-slate-500">
                                    {{ $edu['startDate'] ?? '' }}{{ !empty($edu['endDate']) ? ' – '.$edu['endDate'] : '' }}
                                </span>
                            </div>
                            <div class="flex items-baseline justify-between gap-2 text-slate-700">
                                <span>{{ trim(($edu['degree'] ?? '').(!empty($edu['field']) ? ', '.$edu['field'] : '')) }}</span>
                                @if (!empty($edu['gpa']))
                                    <span class="text-[10.5px] font-medium text-slate-600">IPK/GPA: {{ $edu['gpa'] }}</span>
                                @endif
                            </div>
                            @if (!empty($edu['notes']))
                                <p class="mt-0.5 text-[10.5px] text-slate-600">{{ $edu['notes'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'skills' && !empty($content['skills']))
            <section class="avoid-break">
                <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" style="color: {{ $accent }};">
                    {{ $heading }}
                </h2>
                <div class="space-y-1">
                    @foreach ($content['skills'] as $sk)
                        <div class="text-slate-700">
                            @if (!empty($sk['category']))
                                <span class="font-bold text-slate-900">{{ $sk['category'] }}:</span>
                            @endif
                            <span>{{ $sk['items'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'projects' && !empty($content['projects']))
            <section>
                <h2 class="mb-2 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" style="color: {{ $accent }};">
                    {{ $heading }}
                </h2>
                <div class="space-y-2.5">
                    @foreach ($content['projects'] as $proj)
                        <div class="avoid-break">
                            <div class="flex items-baseline justify-between gap-2">
                                <div class="font-bold text-slate-900">
                                    {{ $proj['name'] ?? '' }}
                                    @if (!empty($proj['role']))
                                        <span class="font-normal text-slate-600">— {{ $proj['role'] }}</span>
                                    @endif
                                </div>
                                <span class="shrink-0 text-[10.5px] text-slate-500">{{ $proj['date'] ?? '' }}</span>
                            </div>
                            @if (!empty($proj['url']))
                                <div class="text-[10.5px]" style="color: {{ $accent }};">{{ $proj['url'] }}</div>
                            @endif
                            @if (!empty($proj['description']))
                                <p class="mt-0.5 text-slate-700">{{ $proj['description'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'certifications' && !empty($content['certifications']))
            <section class="avoid-break">
                <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" style="color: {{ $accent }};">
                    {{ $heading }}
                </h2>
                <div class="space-y-1">
                    @foreach ($content['certifications'] as $cert)
                        <div class="flex items-baseline justify-between gap-2">
                            <div>
                                <span class="font-semibold text-slate-900">{{ $cert['name'] ?? '' }}</span>
                                @if (!empty($cert['issuer']))
                                    <span class="text-slate-600"> — {{ $cert['issuer'] }}</span>
                                @endif
                            </div>
                            <span class="shrink-0 text-[10.5px] text-slate-500">{{ $cert['date'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'languages' && !empty($content['languages']))
            <section class="avoid-break">
                <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" style="color: {{ $accent }};">
                    {{ $heading }}
                </h2>
                <div class="flex flex-wrap gap-x-6 gap-y-1 text-slate-700">
                    @foreach ($content['languages'] as $lg)
                        <div>
                            <span class="font-semibold text-slate-900">{{ $lg['name'] ?? '' }}</span>
                            @if (!empty($lg['level']))
                                <span class="text-slate-600"> ({{ $lg['level'] }})</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @elseif ($key === 'customSections' && !empty($content['customSections']))
            <section>
                <h2 class="mb-1.5 border-b border-slate-300 pb-0.5 text-[11px] font-bold uppercase tracking-[0.12em]" style="color: {{ $accent }};">
                    {{ $heading }}
                </h2>
                <div class="space-y-2">
                    @foreach ($content['customSections'] as $cust)
                        <div class="avoid-break">
                            <div class="flex items-baseline justify-between gap-2">
                                <div>
                                    <span class="font-bold text-slate-900">{{ $cust['title'] ?? '' }}</span>
                                    @if (!empty($cust['subtitle']))
                                        <span class="text-slate-600"> — {{ $cust['subtitle'] }}</span>
                                    @endif
                                </div>
                                <span class="shrink-0 text-[10.5px] text-slate-500">{{ $cust['date'] ?? '' }}</span>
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
