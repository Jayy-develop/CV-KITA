<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Services\PdfGeneratorService;
use App\Services\ResumeDefaultData;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicResumeController extends Controller
{
    public function show(string $slug): View
    {
        $resume = Resume::where('slug', $slug)
            ->where('is_public', true)
            ->firstOrFail();

        $resume->increment('views_count');

        return view('pages.public-resume', [
            'resume' => $resume,
            'fontStack' => ResumeDefaultData::fontOptions()[$resume->theme_config['fontFamily'] ?? 'Inter']
                ?? ResumeDefaultData::fontOptions()['Inter'],
        ]);
    }

    public function pdf(string $slug, PdfGeneratorService $pdfService): Response
    {
        $resume = Resume::where('slug', $slug)
            ->where('is_public', true)
            ->firstOrFail();

        $pdfBytes = $pdfService->generate($resume);
        $name = $resume->content['personal']['fullName'] ?? $resume->title ?: 'CV-Kita';
        $filename = Str::slug('CV-'.$name).'.pdf';

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
