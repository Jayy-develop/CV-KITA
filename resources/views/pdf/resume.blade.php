<!DOCTYPE html>
<html lang="{{ $resume->language ?? 'id' }}">
<head>
    <meta charset="utf-8">
    <title>{{ $resume->title }}</title>
    <style>
        {!! $inlineCss !!}
        html, body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        @page {
            size: A4 portrait;
            margin: 0;
        }
    </style>
</head>
<body>
    @include('templates.render', [
        'resume' => $resume,
        'fontStack' => $fontStack,
        'photoDataUri' => $photoDataUri,
    ])
</body>
</html>
