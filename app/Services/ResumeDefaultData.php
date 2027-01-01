<?php

namespace App\Services;

class ResumeDefaultData
{
    public static function defaultTheme(string $templateSlug = 'ats-classic'): array
    {
        $accentByTemplate = [
            'ats-classic' => '#1e293b',
            'modern-minimal' => '#2563eb',
            'two-column' => '#0f766e',
        ];

        return [
            'accentColor' => $accentByTemplate[$templateSlug] ?? '#1e293b',
            'fontFamily' => 'Inter',
            'fontSize' => 'normal', // small | normal | large
            'lineHeight' => 'normal', // compact | normal | relaxed
            'pageMargin' => 'normal', // compact | normal | wide
        ];
    }

    public static function defaultSectionOrder(): array
    {
        return [
            ['key' => 'summary', 'label_id' => 'Ringkasan Profil', 'label_en' => 'Professional Summary', 'visible' => true],
            ['key' => 'experiences', 'label_id' => 'Pengalaman Kerja', 'label_en' => 'Work Experience', 'visible' => true],
            ['key' => 'educations', 'label_id' => 'Pendidikan', 'label_en' => 'Education', 'visible' => true],
            ['key' => 'skills', 'label_id' => 'Keahlian', 'label_en' => 'Skills', 'visible' => true],
            ['key' => 'projects', 'label_id' => 'Proyek Pilihan', 'label_en' => 'Selected Projects', 'visible' => true],
            ['key' => 'certifications', 'label_id' => 'Sertifikasi & Penghargaan', 'label_en' => 'Certifications & Awards', 'visible' => true],
            ['key' => 'languages', 'label_id' => 'Bahasa', 'label_en' => 'Languages', 'visible' => true],
            ['key' => 'customSections', 'label_id' => 'Bagian Tambahan', 'label_en' => 'Additional Info', 'visible' => false],
        ];
    }

    public static function emptyContent(): array
    {
        return [
            'personal' => [
                'fullName' => '',
                'jobTitle' => '',
                'email' => '',
                'phone' => '',
                'location' => '',
                'website' => '',
                'linkedin' => '',
                'github' => '',
                'photoUrl' => '',
            ],
            'summary' => '',
            'experiences' => [],
            'educations' => [],
            'skills' => [],
            'projects' => [],
            'certifications' => [],
            'languages' => [],
            'customSections' => [],
        ];
    }

    public static function sampleContent(): array
    {
        return [
            'personal' => [
                'fullName' => 'Raka Pratama',
                'jobTitle' => 'Senior Full-Stack Laravel Engineer',
                'email' => 'raka.pratama@email.id',
                'phone' => '+62 812-3456-7890',
                'location' => 'Jakarta Selatan, Indonesia',
                'website' => 'rakapratama.dev',
                'linkedin' => 'linkedin.com/in/rakapratama',
                'github' => 'github.com/rakapratama',
                'photoUrl' => '',
            ],
            'summary' => 'Full-Stack Engineer berpengalaman 6+ tahun membangun aplikasi web skala produksi dengan Laravel, TypeScript, dan arsitektur cloud. Terbiasa memimpin tim lintas fungsi, mengoptimalkan performa query hingga 3x lebih cepat, serta merancang sistem pembayaran dan SaaS yang andal untuk ratusan ribu pengguna aktif.',
            'experiences' => [
                [
                    'id' => 'exp-1',
                    'company' => 'PT Nusantara FinTech Digital',
                    'role' => 'Senior Software Engineer',
                    'location' => 'Jakarta (Hybrid)',
                    'startDate' => 'Mar 2023',
                    'endDate' => 'Sekarang',
                    'isCurrent' => true,
                    'highlights' => [
                        'Merancang ulang layanan invoice & rekonsiliasi berbasis Laravel dan PostgreSQL yang memproses 450.000+ transaksi/bulan dengan uptime 99,96%.',
                        'Mengurangi waktu muat dashboard merchant sebesar 62% melalui optimasi indeks database, Redis caching, dan queue worker terdistribusi.',
                        'Membimbing 4 engineer junior melalui code review rutin, standar automated testing (PHPUnit/Pest), dan dokumentasi arsitektur.',
                    ],
                ],
                [
                    'id' => 'exp-2',
                    'company' => 'KaryaCloud Studio',
                    'role' => 'Full-Stack Web Developer',
                    'location' => 'Bandung',
                    'startDate' => 'Jul 2020',
                    'endDate' => 'Feb 2023',
                    'isCurrent' => false,
                    'highlights' => [
                        'Membangun platform HRIS & payroll SaaS untuk 80+ perusahaan UKM di Indonesia menggunakan Laravel, Tailwind CSS, dan Alpine.js.',
                        'Mengintegrasikan payment gateway Midtrans & Xendit serta sistem notifikasi otomatis via WhatsApp dan email.',
                        'Meningkatkan konversi onboarding pengguna sebesar 28% setelah mendesain ulang alur pendaftaran dan wizard pengaturan awal.',
                    ],
                ],
            ],
            'educations' => [
                [
                    'id' => 'edu-1',
                    'institution' => 'Institut Teknologi Bandung (ITB)',
                    'degree' => 'Sarjana Teknik (S.T.)',
                    'field' => 'Teknik Informatika',
                    'startDate' => '2016',
                    'endDate' => '2020',
                    'gpa' => '3.78 / 4.00',
                    'notes' => 'Asisten Laboratorium Basis Data & Pemrograman Web (2018–2020).',
                ],
            ],
            'skills' => [
                [
                    'id' => 'sk-1',
                    'category' => 'Backend & Database',
                    'items' => 'PHP 8, Laravel, REST API, PostgreSQL, MySQL, Redis, Queue & Worker',
                ],
                [
                    'id' => 'sk-2',
                    'category' => 'Frontend & UI',
                    'items' => 'Tailwind CSS, Alpine.js, Livewire, JavaScript, TypeScript, Vue.js',
                ],
                [
                    'id' => 'sk-3',
                    'category' => 'DevOps & Tools',
                    'items' => 'Docker, Linux, GitHub Actions, Nginx, AWS EC2/S3, Automated Testing',
                ],
            ],
            'projects' => [
                [
                    'id' => 'proj-1',
                    'name' => 'KirimCepat — SaaS Manajemen Logistik',
                    'role' => 'Lead Developer',
                    'url' => 'kirimcepat.id',
                    'date' => '2024',
                    'description' => 'Platform agregator pengiriman multi-ekspedisi dengan pelacakan resi real-time, cetak label massal PDF, dan analitik ongkir untuk 1.200+ toko online.',
                ],
                [
                    'id' => 'proj-2',
                    'name' => 'OpenInvoice ID',
                    'role' => 'Creator (Open Source)',
                    'url' => 'github.com/rakapratama/openinvoice',
                    'date' => '2023',
                    'description' => 'Paket Laravel open-source untuk generate faktur pajak & kuitansi PDF otomatis dengan dukungan multi-mata uang (600+ GitHub stars).',
                ],
            ],
            'certifications' => [
                [
                    'id' => 'cert-1',
                    'name' => 'AWS Certified Solutions Architect – Associate',
                    'issuer' => 'Amazon Web Services',
                    'date' => '2024',
                ],
                [
                    'id' => 'cert-2',
                    'name' => 'Laravel Certified Developer',
                    'issuer' => 'Certification for Laravel',
                    'date' => '2022',
                ],
            ],
            'languages' => [
                [
                    'id' => 'lang-1',
                    'name' => 'Bahasa Indonesia',
                    'level' => 'Penutur Asli (Native)',
                ],
                [
                    'id' => 'lang-2',
                    'name' => 'Bahasa Inggris',
                    'level' => 'Profesional (IELTS 7.5)',
                ],
            ],
            'customSections' => [
                [
                    'id' => 'cust-1',
                    'title' => 'Komunitas & Pembicara',
                    'subtitle' => 'Laravel Indonesia Meetup',
                    'date' => '2024',
                    'description' => 'Pembicara tamu dengan topik "Scaling Laravel Queues & Caching untuk Traffic Tinggi" (150+ peserta).',
                ],
            ],
        ];
    }

    public static function fontOptions(): array
    {
        return [
            'Inter' => "'Inter', ui-sans-serif, system-ui, sans-serif",
            'Plus Jakarta Sans' => "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
            'Roboto' => "'Roboto', ui-sans-serif, system-ui, sans-serif",
            'Merriweather' => "'Merriweather', Georgia, serif",
            'Lora' => "'Lora', Georgia, serif",
        ];
    }

    public static function accentPresets(): array
    {
        return [
            ['name' => 'Slate Klasik', 'hex' => '#1e293b'],
            ['name' => 'Royal Blue', 'hex' => '#2563eb'],
            ['name' => 'Emerald', 'hex' => '#059669'],
            ['name' => 'Deep Teal', 'hex' => '#0f766e'],
            ['name' => 'Indigo', 'hex' => '#4f46e5'],
            ['name' => 'Burgundy', 'hex' => '#9f1239'],
            ['name' => 'Warm Amber', 'hex' => '#b45309'],
            ['name' => 'Charcoal', 'hex' => '#111827'],
        ];
    }
}
