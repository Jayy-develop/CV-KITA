<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\Template;
use App\Services\AiResumeGeneratorService;
use App\Services\PdfGeneratorService;
use App\Services\ResumeDefaultData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function quickStart(Request $request): RedirectResponse
    {
        $templateSlug = $request->query('template', 'ats-classic');
        if (! Template::where('slug', $templateSlug)->exists()) {
            $templateSlug = 'ats-classic';
        }

        $blank = $request->boolean('blank', false);
        $user = Auth::user();
        $guestToken = null;

        if (! $user) {
            $guestToken = $request->cookie('cvkita_guest_token') ?: Str::random(40);
            Cookie::queue('cvkita_guest_token', $guestToken, 60 * 24 * 30);
        }

        $theme = ResumeDefaultData::defaultTheme($templateSlug);
        $color = (string) $request->query('color', '');
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            $theme['accentColor'] = $color;
        }

        $preset = (string) $request->query('preset', 'engineer');
        $content = $blank
            ? ResumeDefaultData::emptyContent()
            : ResumeDefaultData::presetContent($preset);

        $presetTitles = [
            'designer' => 'CV Desainer Grafis & Konten',
            'freshgrad' => 'CV Lulusan Baru',
            'engineer' => 'CV Manajer Operasional',
        ];

        $resume = Resume::create([
            'user_id' => $user?->id,
            'guest_token' => $user ? null : $guestToken,
            'title' => $blank ? 'CV Baru Saya' : ($presetTitles[$preset] ?? 'CV Profesional Baru'),
            'slug' => Resume::generateUniqueSlug($user ? $user->name : 'cv-baru'),
            'template_slug' => $templateSlug,
            'language' => 'id',
            'theme_config' => $theme,
            'section_order' => ResumeDefaultData::defaultSectionOrder(),
            'content' => $content,
            'is_public' => false,
        ]);

        return redirect()->route('resumes.edit', $resume);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'template_slug' => ['nullable', 'string', 'exists:templates,slug'],
            'mode' => ['nullable', 'in:sample,blank'],
        ]);

        $templateSlug = $validated['template_slug'] ?? 'ats-classic';
        $title = trim($validated['title'] ?? '') ?: 'CV Baru '.now()->format('d M Y');
        $isBlank = ($validated['mode'] ?? 'sample') === 'blank';

        $user = Auth::user();
        $guestToken = null;
        if (! $user) {
            $guestToken = $request->cookie('cvkita_guest_token') ?: Str::random(40);
            Cookie::queue('cvkita_guest_token', $guestToken, 60 * 24 * 30);
        }

        $resume = Resume::create([
            'user_id' => $user?->id,
            'guest_token' => $user ? null : $guestToken,
            'title' => $title,
            'slug' => Resume::generateUniqueSlug($title),
            'template_slug' => $templateSlug,
            'language' => 'id',
            'theme_config' => ResumeDefaultData::defaultTheme($templateSlug),
            'section_order' => ResumeDefaultData::defaultSectionOrder(),
            'content' => $isBlank ? ResumeDefaultData::emptyContent() : ResumeDefaultData::sampleContent(),
            'is_public' => false,
        ]);

        return redirect()->route('resumes.edit', $resume);
    }

    public function edit(Request $request, Resume $resume, AiResumeGeneratorService $aiService): View
    {
        $this->authorizeResume($request, $resume);

        $templates = Template::active()->get();

        return view('pages.editor', [
            'resume' => $resume,
            'templates' => $templates,
            'fontOptions' => ResumeDefaultData::fontOptions(),
            'accentPresets' => ResumeDefaultData::accentPresets(),
            'sampleContent' => ResumeDefaultData::sampleContent(),
            'emptyContent' => ResumeDefaultData::emptyContent(),
            'defaultSectionOrder' => ResumeDefaultData::defaultSectionOrder(),
            'aiConfigured' => $aiService->isServerConfigured(),
        ]);
    }

    public function update(Request $request, Resume $resume): JsonResponse
    {
        $this->authorizeResume($request, $resume);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'template_slug' => ['required', 'string', 'in:ats-classic,modern-minimal,two-column'],
            'language' => ['required', 'string', 'in:id,en'],
            'theme_config' => ['required', 'array'],
            'section_order' => ['required', 'array'],
            'content' => ['required', 'array'],
            'is_public' => ['sometimes', 'boolean'],
            'slug' => ['sometimes', 'string', 'max:100'],
        ]);

        $slug = $resume->slug;
        if (isset($validated['slug']) && trim($validated['slug']) !== '') {
            $desiredSlug = Str::slug($validated['slug']);
            if ($desiredSlug !== '' && $desiredSlug !== $resume->slug) {
                $slug = Resume::generateUniqueSlug($desiredSlug, $resume->id);
            }
        }

        $resume->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'template_slug' => $validated['template_slug'],
            'language' => $validated['language'],
            'theme_config' => $validated['theme_config'],
            'section_order' => $validated['section_order'],
            'content' => $validated['content'],
            'is_public' => array_key_exists('is_public', $validated)
                ? (bool) $validated['is_public']
                : $resume->is_public,
        ]);

        return response()->json([
            'ok' => true,
            'saved_at' => now()->format('H:i:s'),
            'slug' => $resume->slug,
            'is_public' => $resume->is_public,
            'public_url' => route('public.resume.show', $resume->slug),
        ]);
    }

    public function uploadPhoto(Request $request, Resume $resume): JsonResponse
    {
        $this->authorizeResume($request, $resume);

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $dir = public_path('uploads/photos');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $file = $request->file('photo');
        $filename = $resume->uuid.'-'.time().'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);

        $url = '/uploads/photos/'.$filename;

        $content = $resume->content;
        $content['personal']['photoUrl'] = $url;
        $resume->update(['content' => $content]);

        return response()->json([
            'ok' => true,
            'photoUrl' => $url,
        ]);
    }

    public function duplicate(Request $request, Resume $resume): RedirectResponse
    {
        $this->authorizeResume($request, $resume);

        $copy = $resume->replicate(['uuid', 'slug', 'views_count', 'is_public']);
        $copy->uuid = (string) Str::uuid();
        $copy->title = Str::limit($resume->title.' (Salinan)', 120, '');
        $copy->slug = Resume::generateUniqueSlug($copy->title);
        $copy->is_public = false;
        $copy->views_count = 0;
        $copy->save();

        return redirect()->route('dashboard')->with('success', 'CV berhasil diduplikasi.');
    }

    public function destroy(Request $request, Resume $resume): RedirectResponse
    {
        $this->authorizeResume($request, $resume);

        $resume->delete();

        return redirect()->route('dashboard')->with('success', 'CV berhasil dihapus.');
    }

    public function exportJson(Request $request, Resume $resume): Response
    {
        $this->authorizeResume($request, $resume);

        $payload = [
            'app' => 'CV Kita',
            'version' => 1,
            'title' => $resume->title,
            'template_slug' => $resume->template_slug,
            'language' => $resume->language,
            'theme_config' => $resume->theme_config,
            'section_order' => $resume->section_order,
            'content' => $resume->content,
        ];

        $filename = Str::slug($resume->title ?: 'cv-kita').'.json';

        return response(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function exportPdf(Request $request, Resume $resume, PdfGeneratorService $pdfService): Response
    {
        $this->authorizeResume($request, $resume);

        $pdfBytes = $pdfService->generate($resume);
        $name = $resume->content['personal']['fullName'] ?? $resume->title ?: 'CV-Kita';
        $filename = Str::slug('CV-'.$name).'.pdf';

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    private function authorizeResume(Request $request, Resume $resume): void
    {
        $guestToken = $request->cookie('cvkita_guest_token');
        if (! $resume->isOwnedBy(Auth::user(), $guestToken)) {
            abort(403, 'Kamu tidak memiliki akses untuk mengubah CV ini.');
        }
    }
}
