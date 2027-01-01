<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\Template;
use App\Services\AiResumeGeneratorService;
use App\Services\ResumeDefaultData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class AiResumeController extends Controller
{
    public function show(AiResumeGeneratorService $aiService): View
    {
        return view('pages.ai-builder', [
            'templates' => Template::active()->get(),
            'aiConfigured' => $aiService->isServerConfigured(),
            'providerLabel' => $aiService->isServerConfigured() ? $aiService->activeProviderLabel() : null,
        ]);
    }

    public function generateAndCreate(Request $request, AiResumeGeneratorService $aiService): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'story' => ['required', 'string', 'min:20', 'max:2500'],
            'full_name' => ['nullable', 'string', 'max:120'],
            'target_role' => ['nullable', 'string', 'max:120'],
            'template_slug' => ['nullable', 'string', 'in:ats-classic,modern-minimal,two-column'],
            'language' => ['nullable', 'string', 'in:id,en'],
            'api_key' => ['nullable', 'string', 'max:300'],
            'provider' => ['nullable', 'string', 'in:auto,openai,groq,openrouter'],
        ], [
            'story.required' => 'Tulis cerita singkat tentang pengalaman, pendidikan, atau keahlianmu dulu ya.',
            'story.min' => 'Ceritanya terlalu singkat (minimal 20 karakter) supaya AI bisa menyusun CV yang rapi.',
        ]);

        try {
            $generated = $aiService->generateFromStory($validated);
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
            }

            return back()
                ->withInput($request->except('api_key'))
                ->withErrors(['ai' => $e->getMessage()]);
        }

        $templateSlug = $validated['template_slug'] ?? 'ats-classic';
        $language = $validated['language'] ?? 'id';

        $user = Auth::user();
        $guestToken = null;
        if (! $user) {
            $guestToken = $request->cookie('cvkita_guest_token') ?: Str::random(40);
            Cookie::queue('cvkita_guest_token', $guestToken, 60 * 24 * 30);
        }

        $slugSource = $generated['content']['personal']['fullName'] ?: $generated['title'];

        $resume = Resume::create([
            'user_id' => $user?->id,
            'guest_token' => $user ? null : $guestToken,
            'title' => $generated['title'],
            'slug' => Resume::generateUniqueSlug($slugSource ?: 'cv-ai'),
            'template_slug' => $templateSlug,
            'language' => $language,
            'theme_config' => ResumeDefaultData::defaultTheme($templateSlug),
            'section_order' => ResumeDefaultData::defaultSectionOrder(),
            'content' => $generated['content'],
            'is_public' => false,
        ]);

        $editUrl = route('resumes.edit', $resume);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'redirect_url' => $editUrl,
            ]);
        }

        return redirect($editUrl)->with('success', 'CV berhasil disusun oleh AI! Kamu bisa langsung edit atau unduh PDF.');
    }

    public function fillExisting(Request $request, Resume $resume, AiResumeGeneratorService $aiService): JsonResponse
    {
        $guestToken = $request->cookie('cvkita_guest_token');
        if (! $resume->isOwnedBy(Auth::user(), $guestToken)) {
            abort(403, 'Kamu tidak memiliki akses untuk mengubah CV ini.');
        }

        $validated = $request->validate([
            'story' => ['required', 'string', 'min:20', 'max:2500'],
            'full_name' => ['nullable', 'string', 'max:120'],
            'target_role' => ['nullable', 'string', 'max:120'],
            'language' => ['nullable', 'string', 'in:id,en'],
            'api_key' => ['nullable', 'string', 'max:300'],
            'provider' => ['nullable', 'string', 'in:auto,openai,groq,openrouter'],
        ], [
            'story.required' => 'Tulis cerita singkat tentang dirimu dulu ya.',
            'story.min' => 'Ceritanya minimal 20 karakter agar AI bisa menyusun isi CV yang lengkap.',
        ]);

        try {
            $generated = $aiService->generateFromStory($validated);
        } catch (RuntimeException $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        // Preserve existing uploaded photo if the user already had one
        $existingPhoto = data_get($resume->content, 'personal.photoUrl', '');
        if ($existingPhoto !== '') {
            $generated['content']['personal']['photoUrl'] = $existingPhoto;
        }

        $resume->update([
            'title' => $generated['title'],
            'language' => $validated['language'] ?? $resume->language,
            'content' => $generated['content'],
        ]);

        return response()->json([
            'ok' => true,
            'title' => $generated['title'],
            'content' => $generated['content'],
            'saved_at' => now()->format('H:i:s'),
        ]);
    }
}
