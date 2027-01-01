@php
    $theme = $resume->theme_config ?? [];
    $content = $resume->content ?? [];
    $personal = $content['personal'] ?? [];
    $lang = $resume->language ?? 'id';
    $sections = collect($resume->section_order ?? [])->filter(fn ($s) => !empty($s['visible']))->values();
    $accent = $theme['accentColor'] ?? '#1e293b';

    $fontSizes = ['small' => '10.5px', 'normal' => '11.5px', 'large' => '12.5px'];
    $lineHeights = ['compact' => '1.38', 'normal' => '1.52', 'relaxed' => '1.68'];
    $paddings = ['compact' => '12mm 14mm', 'normal' => '16mm 18mm', 'wide' => '20mm 22mm'];

    $fontSize = $fontSizes[$theme['fontSize'] ?? 'normal'] ?? '11.5px';
    $lineHeight = $lineHeights[$theme['lineHeight'] ?? 'normal'] ?? '1.52';
    $padding = ($resume->template_slug === 'two-column')
        ? '0'
        : ($paddings[$theme['pageMargin'] ?? 'normal'] ?? '16mm 18mm');

    $photoSrc = $photoDataUri ?? ($personal['photoUrl'] ?? '');
    $contacts = array_values(array_filter([
        $personal['email'] ?? '',
        $personal['phone'] ?? '',
        $personal['location'] ?? '',
        $personal['website'] ?? '',
        $personal['linkedin'] ?? '',
        $personal['github'] ?? '',
    ], fn ($v) => trim((string) $v) !== ''));

    $templateView = match ($resume->template_slug) {
        'modern-minimal' => 'templates.modern-minimal',
        'two-column' => 'templates.two-column',
        default => 'templates.ats-classic',
    };
@endphp

<div
    class="cv-sheet text-slate-900 overflow-hidden"
    style="font-family: {{ $fontStack }}; font-size: {{ $fontSize }}; line-height: {{ $lineHeight }}; padding: {{ $padding }}; --cv-accent: {{ $accent }};"
>
    @include($templateView, [
        'resume' => $resume,
        'theme' => $theme,
        'content' => $content,
        'personal' => $personal,
        'lang' => $lang,
        'sections' => $sections,
        'accent' => $accent,
        'photoSrc' => $photoSrc,
        'contacts' => $contacts,
    ])
</div>
