<?php

namespace App\Services;

use App\Models\Resume;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

class PdfGeneratorService
{
    public function generate(Resume $resume): string
    {
        $inlineCss = $this->loadBuiltCss();
        $photoDataUri = $this->resolvePhotoDataUri($resume->content['personal']['photoUrl'] ?? '');

        $html = view('pdf.resume', [
            'resume' => $resume,
            'inlineCss' => $inlineCss,
            'photoDataUri' => $photoDataUri,
            'fontStack' => ResumeDefaultData::fontOptions()[$resume->theme_config['fontFamily'] ?? 'Inter']
                ?? ResumeDefaultData::fontOptions()['Inter'],
        ])->render();

        $tmpDir = storage_path('app/private/pdf-tmp');
        if (! File::isDirectory($tmpDir)) {
            File::makeDirectory($tmpDir, 0755, true);
        }

        $token = Str::uuid()->toString();
        $htmlPath = $tmpDir.'/'.$token.'.html';
        $pdfPath = $tmpDir.'/'.$token.'.pdf';

        File::put($htmlPath, $html);

        try {
            $chromium = $this->findChromiumBinary();

            $process = new Process([
                $chromium,
                '--headless=new',
                '--no-sandbox',
                '--disable-gpu',
                '--disable-dev-shm-usage',
                '--disable-software-rasterizer',
                '--no-pdf-header-footer',
                '--print-to-pdf='.$pdfPath,
                'file://'.$htmlPath,
            ], null, [
                'INSTABOX_HEADLESS' => '1',
                'HOME' => '/tmp',
            ]);

            $process->setTimeout(45);
            $process->run();

            if (! File::exists($pdfPath) || File::size($pdfPath) === 0) {
                throw new RuntimeException('Gagal membuat PDF: '.trim($process->getErrorOutput() ?: $process->getOutput()));
            }

            return File::get($pdfPath);
        } finally {
            File::delete([$htmlPath, $pdfPath]);
        }
    }

    private function loadBuiltCss(): string
    {
        $manifestPath = public_path('build/manifest.json');
        if (File::exists($manifestPath)) {
            $manifest = json_decode(File::get($manifestPath), true);
            $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
            if ($cssFile && File::exists(public_path('build/'.$cssFile))) {
                return File::get(public_path('build/'.$cssFile));
            }
        }

        $cssFiles = glob(public_path('build/assets/*.css')) ?: [];
        if (! empty($cssFiles)) {
            return File::get($cssFiles[0]);
        }

        return '';
    }

    private function resolvePhotoDataUri(?string $photoUrl): string
    {
        if (empty($photoUrl)) {
            return '';
        }

        if (str_starts_with($photoUrl, 'data:image/')) {
            return $photoUrl;
        }

        if (str_starts_with($photoUrl, '/uploads/')) {
            $path = public_path(ltrim($photoUrl, '/'));
            if (File::exists($path)) {
                $mime = File::mimeType($path) ?: 'image/jpeg';

                return 'data:'.$mime.';base64,'.base64_encode(File::get($path));
            }
        }

        return $photoUrl;
    }

    private function findChromiumBinary(): string
    {
        foreach (['/usr/bin/chromium', '/usr/bin/chromium-browser', '/usr/bin/google-chrome'] as $bin) {
            if (is_executable($bin)) {
                return $bin;
            }
        }

        throw new RuntimeException('Chromium tidak ditemukan di server.');
    }
}
