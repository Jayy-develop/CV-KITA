<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $baseUrl = rtrim((string) config('app.url', 'https://cvkita.biz.id'), '/');
        $nowIso = now()->toAtomString();

        $urls = [
            [
                'loc' => $baseUrl.'/',
                'lastmod' => $nowIso,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => $baseUrl.'/buat-dengan-ai',
                'lastmod' => $nowIso,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => $baseUrl.'/templates',
                'lastmod' => $nowIso,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
        ];

        $publicResumes = Resume::query()
            ->where('is_public', true)
            ->orderByDesc('updated_at')
            ->limit(500)
            ->get(['slug', 'updated_at']);

        foreach ($publicResumes as $resume) {
            $urls[] = [
                'loc' => $baseUrl.'/cv/'.$resume->slug,
                'lastmod' => $resume->updated_at?->toAtomString() ?? $nowIso,
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        $xml = view('seo.sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
