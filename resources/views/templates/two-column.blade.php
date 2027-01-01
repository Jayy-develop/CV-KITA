{{-- Two-Column Pro: Executive left sidebar + spacious main column --}}
@php
    $sidebarKeys = ['skills', 'languages', 'certifications'];
    $sidebarSections = $sections->filter(fn ($s) => in_array($s['key'], $sidebarKeys));
    $mainSections = $sections->filter(fn ($s) => !in_array($s['key'], $sidebarKeys));
@endphp

<div class="grid min-h-[297mm] grid-cols-12">
    {{-- Left Sidebar --}}
    <aside class="col-span-4 px-5 py-7 text-white" style="background-color: {{ $accent }};">
        @if (!empty($photoSrc))
            <div class="mb-4 flex justify-center">
                <img src="{{ $photoSrc }}" alt="Foto" class="h-24 w-24 rounded-full border-4 border-white/25 object-cover shadow-md">
            </div>
        @endif

        <div class="mb-6">
            <h1 class="text-[20px] font-extrabold leading-tight tracking-tight text-white">
                {{ $personal['fullName'] ?: 'Nama Lengkap Anda' }}
            </h1>
            @if (!empty($personal['jobTitle']))
                <p class="mt-1 text-[11.5px] font-medium text-white/85">{{ $personal['jobTitle'] }}</p>
            @endif
        </div>

        {{-- Contact --}}
        @if (count($contacts))
            <div class="mb-5">
                <h2 class="mb-2 border-b border-white/25 pb-1 text-[10px] font-bold uppercase tracking-[0.15em] text-white/90">
                    {{ $lang === 'en' ? 'Contact' : 'Kontak' }}
                </h2>
                <ul class="space-y-1.5 text-[10px] text-white/90 break-words">
                    @foreach ($contacts as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Sidebar sections --}}
        @foreach ($sidebarSections as $section)
            @php
                $key = $section['key'];
                $heading = $lang === 'en' ? ($section['label_en'] ?? $key) : ($section['label_id'] ?? $key);
            @endphp

            @if ($key === 'skills' && !empty($content['skills']))
                <div class="mb-5 avoid-break">
                    <h2 class="mb-2 border-b border-white/25 pb-1 text-[10px] font-bold uppercase tracking-[0.15em] text-white/90">
                        {{ $heading }}
                    </h2>
                    <div class="space-y-2.5">
                        @foreach ($content['skills'] as $sk)
                            @php $pills = array_filter(array_map('trim', explode(',', $sk['items'] ?? ''))); @endphp
                            <div>
                                @if (!empty($sk['category']))
                                    <div class="mb-1 text-[10px] font-bold text-white">{{ $sk['category'] }}</div>
                                @endif
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($pills as $pill)
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[9.5px] text-white">{{ $pill }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @elseif ($key === 'languages' && !empty($content['languages']))
                <div class="mb-5 avoid-break">
                    <h2 class="mb-2 border-b border-white/25 pb-1 text-[10px] font-bold uppercase tracking-[0.15em] text-white/90">
                        {{ $heading }}
                    </h2>
                    <div class="space-y-1.5 text-[10px]">
                        @foreach ($content['languages'] as $lg)
                            <div>
                                <div class="font-semibold text-white">{{ $lg['name'] ?? '' }}</div>
                                @if (!empty($lg['level']))
                                    <div class="text-white/75">{{ $lg['level'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @elseif ($key === 'certifications' && !empty($content['certifications']))
                <div class="mb-5 avoid-break">
                    <h2 class="mb-2 border-b border-white/25 pb-1 text-[10px] font-bold uppercase tracking-[0.15em] text-white/90">
                        {{ $heading }}
                    </h2>
                    <div class="space-y-2 text-[10px]">
                        @foreach ($content['certifications'] as $cert)
                            <div>
                                <div class="font-semibold text-white">{{ $cert['name'] ?? '' }}</div>
                                <div class="text-white/75">{{ trim(($cert['issuer'] ?? '').(!empty($cert['date']) ? ' · '.$cert['date'] : '')) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </aside>

    {{-- Right Main Column --}}
    <div class="col-span-8 space-y-4 bg-white px-6 py-7">
        @foreach ($mainSections as $section)
            @php
                $key = $section['key'];
                $heading = $lang === 'en' ? ($section['label_en'] ?? $key) : ($section['label_id'] ?? $key);
            @endphp

            @if ($key === 'summary' && !empty(trim((string) ($content['summary'] ?? ''))))
                <section class="avoid-break">
                    <h2 class="mb-1.5 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]" style="color: {{ $accent }}; border-color: {{ $accent }};">
                        {{ $heading }}
                    </h2>
                    <p class="text-slate-700 whitespace-pre-line">{{ $content['summary'] }}</p>
                </section>
            @elseif ($key === 'experiences' && !empty($content['experiences']))
                <section>
                    <h2 class="mb-2 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]" style="color: {{ $accent }}; border-color: {{ $accent }};">
                        {{ $heading }}
                    </h2>
                    <div class="space-y-3">
                        @foreach ($content['experiences'] as $exp)
                            <div class="avoid-break">
                                <div class="flex items-baseline justify-between gap-2">
                                    <h3 class="font-bold text-slate-900 text-[12px]">{{ $exp['role'] ?? '' }}</h3>
                                    <span class="shrink-0 text-[10px] font-semibold text-slate-500">
                                        {{ $exp['startDate'] ?? '' }}{{ !empty($exp['startDate']) ? ' – ' : '' }}{{ !empty($exp['isCurrent']) ? ($lang === 'en' ? 'Present' : 'Sekarang') : ($exp['endDate'] ?? '') }}
                                    </span>
                                </div>
                                <div class="text-[10.5px] font-semibold" style="color: {{ $accent }};">
                                    {{ $exp['company'] ?? '' }}@if(!empty($exp['location'])) <span class="font-normal text-slate-500">· {{ $exp['location'] }}</span>@endif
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
                    <h2 class="mb-2 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]" style="color: {{ $accent }}; border-color: {{ $accent }};">
                        {{ $heading }}
                    </h2>
                    <div class="space-y-2">
                        @foreach ($content['educations'] as $edu)
                            <div class="avoid-break">
                                <div class="flex items-baseline justify-between gap-2">
                                    <div class="font-bold text-slate-900">{{ $edu['institution'] ?? '' }}</div>
                                    <span class="shrink-0 text-[10px] text-slate-500">{{ $edu['startDate'] ?? '' }}{{ !empty($edu['endDate']) ? ' – '.$edu['endDate'] : '' }}</span>
                                </div>
                                <div class="text-slate-700">
                                    {{ trim(($edu['degree'] ?? '').(!empty($edu['field']) ? ', '.$edu['field'] : '')) }}
                                    @if (!empty($edu['gpa']))
                                        <span class="text-slate-500">· GPA {{ $edu['gpa'] }}</span>
                                    @endif
                                </div>
                                @if (!empty($edu['notes']))
                                    <p class="mt-0.5 text-[10px] text-slate-500">{{ $edu['notes'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @elseif ($key === 'projects' && !empty($content['projects']))
                <section>
                    <h2 class="mb-2 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]" style="color: {{ $accent }}; border-color: {{ $accent }};">
                        {{ $heading }}
                    </h2>
                    <div class="space-y-2">
                        @foreach ($content['projects'] as $proj)
                            <div class="avoid-break">
                                <div class="flex items-baseline justify-between gap-2">
                                    <span class="font-bold text-slate-900">{{ $proj['name'] ?? '' }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $proj['date'] ?? '' }}</span>
                                </div>
                                @if (!empty($proj['url']) || !empty($proj['role']))
                                    <div class="text-[10px]" style="color: {{ $accent }};">
                                        {{ trim(($proj['role'] ?? '').(!empty($proj['url']) ? ' · '.$proj['url'] : '')) }}
                                    </div>
                                @endif
                                @if (!empty($proj['description']))
                                    <p class="mt-0.5 text-slate-700">{{ $proj['description'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @elseif ($key === 'customSections' && !empty($content['customSections']))
                <section>
                    <h2 class="mb-2 border-b-2 pb-1 text-[11px] font-extrabold uppercase tracking-[0.13em]" style="color: {{ $accent }}; border-color: {{ $accent }};">
                        {{ $heading }}
                    </h2>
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
</div>
