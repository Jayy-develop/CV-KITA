<?php

namespace Database\Seeders;

use App\Models\Resume;
use App\Models\Template;
use App\Models\User;
use App\Services\ResumeDefaultData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'slug' => 'ats-classic',
                'name' => 'ATS Classic',
                'category' => 'ATS-Friendly',
                'description' => 'Tata letak satu kolom super rapi, hierarki tegas, dan optimal dibaca sistem ATS serta HRD perusahaan korporat maupun startup.',
                'badge' => 'Paling Populer',
                'default_accent' => '#1e293b',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'modern-minimal',
                'name' => 'Modern Minimal',
                'category' => 'Minimalis',
                'description' => 'Desain kontemporer dengan aksen garis atas, tipografi bersih, dan badge keahlian elegan untuk peran produk, teknologi, dan kreatif.',
                'badge' => 'Elegan',
                'default_accent' => '#2563eb',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'two-column',
                'name' => 'Two-Column Pro',
                'category' => 'Modern',
                'description' => 'Format dua kolom eksekutif dengan sidebar kontak & keahlian yang ringkas serta area utama lega untuk pengalaman kerja dan proyek.',
                'badge' => 'Eksekutif',
                'default_accent' => '#0f766e',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($templates as $tpl) {
            Template::updateOrCreate(['slug' => $tpl['slug']], $tpl);
        }

        $demoUser = User::firstOrCreate(
            ['email' => 'demo@cvkita.id'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password123'),
            ]
        );

        if ($demoUser->resumes()->count() === 0) {
            Resume::create([
                'user_id' => $demoUser->id,
                'title' => 'CV Senior Full-Stack Engineer (ATS)',
                'slug' => 'raka-pratama',
                'template_slug' => 'ats-classic',
                'language' => 'id',
                'theme_config' => ResumeDefaultData::defaultTheme('ats-classic'),
                'section_order' => ResumeDefaultData::defaultSectionOrder(),
                'content' => ResumeDefaultData::sampleContent(),
                'is_public' => true,
            ]);

            Resume::create([
                'user_id' => $demoUser->id,
                'title' => 'CV Tech Lead — Modern 2 Kolom',
                'slug' => 'raka-pratama-pro',
                'template_slug' => 'two-column',
                'language' => 'id',
                'theme_config' => ResumeDefaultData::defaultTheme('two-column'),
                'section_order' => ResumeDefaultData::defaultSectionOrder(),
                'content' => ResumeDefaultData::sampleContent(),
                'is_public' => false,
            ]);
        }
    }
}
