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
                'name' => 'Klasik Rapi',
                'category' => 'Standar HRD',
                'description' => 'Tata letak satu kolom super rapi, tegas, dan paling mudah dibaca oleh HRD perusahaan swasta, bank, maupun BUMN.',
                'badge' => 'Paling Populer',
                'default_accent' => '#1e293b',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'modern-minimal',
                'name' => 'Modern Minimalis',
                'category' => 'Minimalis',
                'description' => 'Desain bersih dengan garis warna di atas dan susunan keahlian rapi — cocok untuk berbagai bidang kerja dan kreatif.',
                'badge' => 'Elegan',
                'default_accent' => '#2563eb',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'two-column',
                'name' => 'Elegan 2 Kolom',
                'category' => 'Modern',
                'description' => 'Format dua kolom dengan panel kontak & keahlian di sisi kiri serta ruang pengalaman kerja yang lega di sebelah kanan.',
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
                'title' => 'CV Manajer Operasional (Klasik Rapi)',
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
                'title' => 'CV Lamaran Baru — 2 Kolom',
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
