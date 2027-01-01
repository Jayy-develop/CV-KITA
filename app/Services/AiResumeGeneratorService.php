<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class AiResumeGeneratorService
{
    public function isServerConfigured(): bool
    {
        return trim((string) config('services.ai.api_key', '')) !== '';
    }

    public function activeProviderLabel(?string $overrideKey = null, ?string $overrideProvider = null): string
    {
        $resolved = $this->resolveConnection($overrideKey, $overrideProvider);

        return match ($resolved['provider']) {
            'groq' => 'Groq',
            'openrouter' => 'OpenRouter',
            default => 'OpenAI',
        };
    }

    /**
     * Generate a complete CV Kita resume payload from a short user story.
     *
     * @param  array{
     *   story: string,
     *   full_name?: ?string,
     *   target_role?: ?string,
     *   language?: string,
     *   api_key?: ?string,
     *   provider?: ?string
     * }  $input
     * @return array{title: string, content: array}
     */
    public function generateFromStory(array $input): array
    {
        $connection = $this->resolveConnection(
            $input['api_key'] ?? null,
            $input['provider'] ?? null,
        );

        if ($connection['api_key'] === '') {
            throw new RuntimeException('Kunci AI belum dipasang. Isi AI_API_KEY di server atau masukkan kunci OpenAI / Groq / OpenRouter untuk mencoba.');
        }

        $language = ($input['language'] ?? 'id') === 'en' ? 'en' : 'id';
        $story = trim((string) ($input['story'] ?? ''));
        $fullName = trim((string) ($input['full_name'] ?? ''));
        $targetRole = trim((string) ($input['target_role'] ?? ''));

        $systemPrompt = $this->buildSystemPrompt($language);
        $userPrompt = $this->buildUserPrompt($story, $fullName, $targetRole, $language);

        $headers = [
            'Authorization' => 'Bearer '.$connection['api_key'],
            'Content-Type' => 'application/json',
        ];

        if ($connection['provider'] === 'openrouter') {
            $headers['HTTP-Referer'] = config('app.url', 'https://cvkita.biz.id');
            $headers['X-Title'] = 'CV Kita';
        }

        $payload = [
            'model' => $connection['model'],
            'temperature' => 0.45,
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
        ];

        try {
            $response = Http::timeout(45)
                ->withHeaders($headers)
                ->post(rtrim($connection['base_url'], '/').'/chat/completions', $payload);
        } catch (\Throwable $e) {
            throw new RuntimeException('Koneksi ke layanan AI sedang lambat atau terputus. Coba ulangi beberapa detik lagi.');
        }

        // Some OpenRouter models reject response_format=json_object; retry cleanly without it if 400.
        if ($response->status() === 400 && isset($payload['response_format'])) {
            unset($payload['response_format']);
            try {
                $response = Http::timeout(45)
                    ->withHeaders($headers)
                    ->post(rtrim($connection['base_url'], '/').'/chat/completions', $payload);
            } catch (\Throwable $e) {
                throw new RuntimeException('Koneksi ke layanan AI sedang lambat. Silakan coba lagi.');
            }
        }

        if ($response->status() === 401 || $response->status() === 403) {
            throw new RuntimeException('Kunci AI tidak valid atau belum memiliki izin. Periksa kembali API key yang dipakai.');
        }

        if ($response->status() === 429) {
            throw new RuntimeException('Batas pemakaian AI sementara penuh. Tunggu sebentar lalu coba lagi.');
        }

        if (! $response->successful()) {
            $apiMessage = data_get($response->json(), 'error.message');
            throw new RuntimeException(
                $apiMessage
                    ? 'Layanan AI mengembalikan pesan: '.Str::limit((string) $apiMessage, 140)
                    : 'Gagal menghubungi layanan AI (kode '.$response->status().'). Coba lagi sebentar.'
            );
        }

        $rawContent = (string) data_get($response->json(), 'choices.0.message.content', '');
        $decoded = $this->extractJson($rawContent);

        if (! is_array($decoded)) {
            throw new RuntimeException('Hasil AI belum lengkap. Coba tambahkan sedikit detail pada ceritamu lalu klik ulang.');
        }

        return $this->normalizePayload($decoded, $fullName, $targetRole, $language);
    }

    /**
     * @return array{provider: string, api_key: string, base_url: string, model: string}
     */
    private function resolveConnection(?string $overrideKey = null, ?string $overrideProvider = null): array
    {
        $apiKey = trim((string) ($overrideKey ?: config('services.ai.api_key', '')));
        $configuredProvider = strtolower(trim((string) ($overrideProvider ?: config('services.ai.provider', 'auto'))));

        $provider = $configuredProvider;
        if ($provider === '' || $provider === 'auto') {
            if (str_starts_with($apiKey, 'gsk_')) {
                $provider = 'groq';
            } elseif (str_starts_with($apiKey, 'sk-or-')) {
                $provider = 'openrouter';
            } else {
                $provider = 'openai';
            }
        }

        $defaults = match ($provider) {
            'groq' => [
                'base_url' => 'https://api.groq.com/openai/v1',
                'model' => 'llama-3.3-70b-versatile',
            ],
            'openrouter' => [
                'base_url' => 'https://openrouter.ai/api/v1',
                'model' => 'openai/gpt-4o-mini',
            ],
            default => [
                'base_url' => 'https://api.openai.com/v1',
                'model' => 'gpt-4o-mini',
            ],
        };

        $usingOverride = trim((string) $overrideKey) !== '';
        $baseUrl = $usingOverride
            ? $defaults['base_url']
            : (trim((string) config('services.ai.base_url', '')) ?: $defaults['base_url']);

        $model = $usingOverride
            ? $defaults['model']
            : (trim((string) config('services.ai.model', '')) ?: $defaults['model']);

        return [
            'provider' => $provider,
            'api_key' => $apiKey,
            'base_url' => $baseUrl,
            'model' => $model,
        ];
    }

    private function buildSystemPrompt(string $language): string
    {
        $langInstruction = $language === 'en'
            ? 'Write all CV fields in natural, clear, professional English.'
            : 'Tulis seluruh isi CV dalam Bahasa Indonesia yang sopan, rapi, natural, dan mudah dibaca HRD Indonesia.';

        return <<<PROMPT
Kamu adalah konsultan karier profesional di Indonesia yang membantu membuat CV rapi dan siap melamar kerja.
{$langInstruction}

Aturan penting:
1. Kembalikan HANYA JSON valid (tanpa teks tambahan, tanpa markdown fence).
2. Jangan mengarang fakta penting yang bertentangan dengan cerita pengguna (seperti nama kampus, nama perusahaan, email, atau nomor HP). Jika tidak disebutkan, biarkan string kosong "" kecuali untuk contoh tanggung jawab kerja yang wajar dan realistis sesuai peran yang disebutkan pengguna.
3. Buat ringkasan profil 2–3 kalimat yang hangat, percaya diri, dan fokus pada kekuatan pengguna.
4. Untuk setiap pengalaman kerja/magang/organisasi, tulis 2–3 poin pencapaian dengan kata kerja aktif yang rapi.
5. Kelompokkan keahlian ke dalam 1–2 kategori yang rapi dan relevan dengan posisi tujuan.
6. Sertakan minimal 1 bahasa (misalnya Bahasa Indonesia: Penutur Asli) dan tambahkan bahasa lain jika disebut.

Struktur JSON WAJIB persis seperti ini:
{
  "title": "Judul CV singkat, contoh: CV Admin Keuangan - Siti Rahma",
  "personal": {
    "fullName": "",
    "jobTitle": "",
    "email": "",
    "phone": "",
    "location": "",
    "website": "",
    "linkedin": "",
    "github": ""
  },
  "summary": "",
  "experiences": [
    {
      "company": "",
      "role": "",
      "location": "",
      "startDate": "",
      "endDate": "",
      "isCurrent": false,
      "highlights": ["", ""]
    }
  ],
  "educations": [
    {
      "institution": "",
      "degree": "",
      "field": "",
      "startDate": "",
      "endDate": "",
      "gpa": "",
      "notes": ""
    }
  ],
  "skills": [
    {
      "category": "",
      "items": "Skill 1, Skill 2, Skill 3"
    }
  ],
  "projects": [
    {
      "name": "",
      "role": "",
      "url": "",
      "date": "",
      "description": ""
    }
  ],
  "certifications": [
    {
      "name": "",
      "issuer": "",
      "date": ""
    }
  ],
  "languages": [
    {
      "name": "",
      "level": ""
    }
  ]
}
PROMPT;
    }

    private function buildUserPrompt(string $story, string $fullName, string $targetRole, string $language): string
    {
        $parts = [];
        if ($fullName !== '') {
            $parts[] = "Nama Lengkap: {$fullName}";
        }
        if ($targetRole !== '') {
            $parts[] = "Posisi yang Dilamar: {$targetRole}";
        }
        $parts[] = "Bahasa CV: ".($language === 'en' ? 'English' : 'Bahasa Indonesia');
        $parts[] = "Cerita Pengguna:\n{$story}";

        return implode("\n", $parts);
    }

    private function extractJson(string $raw): ?array
    {
        $trimmed = trim($raw);
        if ($trimmed === '') {
            return null;
        }

        // Strip markdown code fences if present
        if (preg_match('/```(?:json)?\s*(\{.*\})\s*```/s', $trimmed, $m)) {
            $trimmed = $m[1];
        } else {
            $firstBrace = strpos($trimmed, '{');
            $lastBrace = strrpos($trimmed, '}');
            if ($firstBrace !== false && $lastBrace !== false && $lastBrace > $firstBrace) {
                $trimmed = substr($trimmed, $firstBrace, $lastBrace - $firstBrace + 1);
            }
        }

        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * @return array{title: string, content: array}
     */
    private function normalizePayload(array $raw, string $fallbackName, string $fallbackRole, string $language): array
    {
        $base = ResumeDefaultData::emptyContent();
        $p = is_array($raw['personal'] ?? null) ? $raw['personal'] : [];

        $fullName = $this->cleanString($p['fullName'] ?? '') ?: $fallbackName;
        $jobTitle = $this->cleanString($p['jobTitle'] ?? '') ?: $fallbackRole;

        $base['personal'] = [
            'fullName' => $fullName,
            'jobTitle' => $jobTitle,
            'email' => $this->cleanString($p['email'] ?? ''),
            'phone' => $this->cleanString($p['phone'] ?? ''),
            'location' => $this->cleanString($p['location'] ?? ''),
            'website' => $this->cleanString($p['website'] ?? ''),
            'linkedin' => $this->cleanString($p['linkedin'] ?? ''),
            'github' => $this->cleanString($p['github'] ?? ''),
            'photoUrl' => '',
        ];

        $base['summary'] = $this->cleanString($raw['summary'] ?? '');

        $experiences = is_array($raw['experiences'] ?? null) ? $raw['experiences'] : [];
        foreach (array_values($experiences) as $i => $exp) {
            if (! is_array($exp)) {
                continue;
            }
            $company = $this->cleanString($exp['company'] ?? '');
            $role = $this->cleanString($exp['role'] ?? '');
            if ($company === '' && $role === '') {
                continue;
            }
            $highlights = [];
            if (is_array($exp['highlights'] ?? null)) {
                foreach ($exp['highlights'] as $h) {
                    $cleaned = $this->cleanString($h);
                    if ($cleaned !== '') {
                        $highlights[] = $cleaned;
                    }
                }
            }
            $base['experiences'][] = [
                'id' => 'exp-ai-'.($i + 1).'-'.Str::lower(Str::random(4)),
                'company' => $company,
                'role' => $role,
                'location' => $this->cleanString($exp['location'] ?? ''),
                'startDate' => $this->cleanString($exp['startDate'] ?? ''),
                'endDate' => $this->cleanString($exp['endDate'] ?? ''),
                'isCurrent' => (bool) ($exp['isCurrent'] ?? false),
                'highlights' => count($highlights) > 0 ? $highlights : [''],
            ];
        }

        $educations = is_array($raw['educations'] ?? null) ? $raw['educations'] : [];
        foreach (array_values($educations) as $i => $edu) {
            if (! is_array($edu)) {
                continue;
            }
            $institution = $this->cleanString($edu['institution'] ?? '');
            $degree = $this->cleanString($edu['degree'] ?? '');
            $field = $this->cleanString($edu['field'] ?? '');
            if ($institution === '' && $degree === '' && $field === '') {
                continue;
            }
            $base['educations'][] = [
                'id' => 'edu-ai-'.($i + 1).'-'.Str::lower(Str::random(4)),
                'institution' => $institution,
                'degree' => $degree,
                'field' => $field,
                'startDate' => $this->cleanString($edu['startDate'] ?? ''),
                'endDate' => $this->cleanString($edu['endDate'] ?? ''),
                'gpa' => $this->cleanString($edu['gpa'] ?? ''),
                'notes' => $this->cleanString($edu['notes'] ?? ''),
            ];
        }

        $skills = is_array($raw['skills'] ?? null) ? $raw['skills'] : [];
        foreach (array_values($skills) as $i => $sk) {
            if (is_string($sk) && trim($sk) !== '') {
                $base['skills'][] = [
                    'id' => 'sk-ai-'.($i + 1).'-'.Str::lower(Str::random(4)),
                    'category' => $language === 'en' ? 'Core Skills' : 'Keahlian Utama',
                    'items' => trim($sk),
                ];
                continue;
            }
            if (! is_array($sk)) {
                continue;
            }
            $itemsVal = $sk['items'] ?? '';
            if (is_array($itemsVal)) {
                $itemsVal = implode(', ', array_filter(array_map(fn ($v) => $this->cleanString($v), $itemsVal)));
            }
            $items = $this->cleanString($itemsVal);
            if ($items === '') {
                continue;
            }
            $base['skills'][] = [
                'id' => 'sk-ai-'.($i + 1).'-'.Str::lower(Str::random(4)),
                'category' => $this->cleanString($sk['category'] ?? '') ?: ($language === 'en' ? 'Skills' : 'Keahlian'),
                'items' => $items,
            ];
        }

        $projects = is_array($raw['projects'] ?? null) ? $raw['projects'] : [];
        foreach (array_values($projects) as $i => $proj) {
            if (! is_array($proj)) {
                continue;
            }
            $name = $this->cleanString($proj['name'] ?? '');
            if ($name === '') {
                continue;
            }
            $base['projects'][] = [
                'id' => 'proj-ai-'.($i + 1).'-'.Str::lower(Str::random(4)),
                'name' => $name,
                'role' => $this->cleanString($proj['role'] ?? ''),
                'url' => $this->cleanString($proj['url'] ?? ''),
                'date' => $this->cleanString($proj['date'] ?? ''),
                'description' => $this->cleanString($proj['description'] ?? ''),
            ];
        }

        $certifications = is_array($raw['certifications'] ?? null) ? $raw['certifications'] : [];
        foreach (array_values($certifications) as $i => $cert) {
            if (! is_array($cert)) {
                continue;
            }
            $name = $this->cleanString($cert['name'] ?? '');
            if ($name === '') {
                continue;
            }
            $base['certifications'][] = [
                'id' => 'cert-ai-'.($i + 1).'-'.Str::lower(Str::random(4)),
                'name' => $name,
                'issuer' => $this->cleanString($cert['issuer'] ?? ''),
                'date' => $this->cleanString($cert['date'] ?? ''),
            ];
        }

        $languages = is_array($raw['languages'] ?? null) ? $raw['languages'] : [];
        foreach (array_values($languages) as $i => $lang) {
            if (! is_array($lang)) {
                continue;
            }
            $name = $this->cleanString($lang['name'] ?? '');
            if ($name === '') {
                continue;
            }
            $base['languages'][] = [
                'id' => 'lang-ai-'.($i + 1).'-'.Str::lower(Str::random(4)),
                'name' => $name,
                'level' => $this->cleanString($lang['level'] ?? ''),
            ];
        }

        if (count($base['languages']) === 0) {
            $base['languages'][] = [
                'id' => 'lang-ai-1',
                'name' => $language === 'en' ? 'Indonesian' : 'Bahasa Indonesia',
                'level' => $language === 'en' ? 'Native' : 'Penutur Asli',
            ];
        }

        $title = $this->cleanString($raw['title'] ?? '');
        if ($title === '') {
            $title = trim('CV '.($jobTitle ?: ($fullName ?: 'Baru dengan AI')));
        }

        return [
            'title' => Str::limit($title, 120, ''),
            'content' => $base,
        ];
    }

    private function cleanString(mixed $value): string
    {
        if (! is_scalar($value)) {
            return '';
        }

        return trim(preg_replace('/\s+/', ' ', (string) $value) ?? '');
    }
}
