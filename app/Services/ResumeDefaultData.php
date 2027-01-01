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

    public static function presetContent(string $preset = 'engineer'): array
    {
        return match ($preset) {
            'designer' => [
                'personal' => [
                    'fullName' => 'Nadia Larasati',
                    'jobTitle' => 'Senior Product Designer (UI/UX)',
                    'email' => 'nadia.larasati@design.id',
                    'phone' => '+62 813-9988-7766',
                    'location' => 'Bandung, Indonesia',
                    'website' => 'nadialarasati.co',
                    'linkedin' => 'linkedin.com/in/nadialarasati',
                    'github' => 'dribbble.com/nadialarasati',
                    'photoUrl' => '',
                ],
                'summary' => 'Product Designer berpengalaman 5+ tahun merancang sistem desain dan alur produk fintech & SaaS lintas web dan mobile. Fokus pada riset pengguna kuantitatif, prototyping cepat di Figma, serta peningkatan konversi onboarding yang terukur.',
                'experiences' => [
                    [
                        'id' => 'exp-d1',
                        'company' => 'SakuDigital Pay',
                        'role' => 'Senior Product Designer',
                        'location' => 'Jakarta (Remote)',
                        'startDate' => 'Jan 2023',
                        'endDate' => 'Sekarang',
                        'isCurrent' => true,
                        'highlights' => [
                            'Mendesain ulang alur KYC & aktivasi dompet digital yang menaikkan tingkat penyelesaian onboarding sebesar 34%.',
                            'Membangun Design System 120+ komponen Figma dengan token variabel yang memangkas waktu handoff ke engineer 45%.',
                        ],
                    ],
                    [
                        'id' => 'exp-d2',
                        'company' => 'RuangKarya Studio',
                        'role' => 'UI/UX Designer',
                        'location' => 'Bandung',
                        'startDate' => 'Aug 2020',
                        'endDate' => 'Dec 2022',
                        'isCurrent' => false,
                        'highlights' => [
                            'Memimpin riset usability testing terhadap 60+ responden untuk aplikasi edukasi dengan rating Play Store 4,8.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'id' => 'edu-d1',
                        'institution' => 'Institut Teknologi Bandung (ITB)',
                        'degree' => 'Sarjana Desain (S.Ds.)',
                        'field' => 'Desain Komunikasi Visual',
                        'startDate' => '2016',
                        'endDate' => '2020',
                        'gpa' => '3.82 / 4.00',
                        'notes' => 'Cum Laude · Ketua Divisi Riset Produk Digital.',
                    ],
                ],
                'skills' => [
                    ['id' => 'sk-d1', 'category' => 'Design & Research', 'items' => 'Figma, Design Systems, Usability Testing, Wireframing, Prototyping, UX Writing'],
                    ['id' => 'sk-d2', 'category' => 'Collaboration & Web', 'items' => 'HTML/CSS, Tailwind CSS, Maze, Mixpanel, Jira, Agile Product Discovery'],
                ],
                'projects' => [
                    ['id' => 'proj-d1', 'name' => 'Katalis UI Kit', 'role' => 'Creator', 'url' => 'katalis.design', 'date' => '2024', 'description' => 'Sistem desain open-source untuk produk SaaS Indonesia (4.200+ duplikasi di Figma Community).'],
                ],
                'certifications' => [
                    ['id' => 'cert-d1', 'name' => 'Google UX Design Professional Certificate', 'issuer' => 'Coursera / Google', 'date' => '2023'],
                ],
                'languages' => [
                    ['id' => 'lang-d1', 'name' => 'Bahasa Indonesia', 'level' => 'Penutur Asli'],
                    ['id' => 'lang-d2', 'name' => 'Bahasa Inggris', 'level' => 'Fasih (TOEFL iBT 104)'],
                ],
                'customSections' => [],
            ],
            'freshgrad' => [
                'personal' => [
                    'fullName' => 'Bagas Mahendra',
                    'jobTitle' => 'Junior Data Analyst · Fresh Graduate',
                    'email' => 'bagas.mahendra@mail.id',
                    'phone' => '+62 857-2233-4455',
                    'location' => 'Yogyakarta, Indonesia',
                    'website' => 'bagasdata.id',
                    'linkedin' => 'linkedin.com/in/bagasmahendra',
                    'github' => 'github.com/bagasmahendra',
                    'photoUrl' => '',
                ],
                'summary' => 'Lulusan Statistika (IPK 3.86) dengan pengalaman magang analitik bisnis di e-commerce nasional. Terampil mengolah data besar menggunakan SQL, Python, dan Looker Studio untuk menyusun rekomendasi pertumbuhan penjualan dan retensi pelanggan.',
                'experiences' => [
                    [
                        'id' => 'exp-f1',
                        'company' => 'BelanjaNusa Commerce',
                        'role' => 'Business Intelligence Intern',
                        'location' => 'Jakarta (Hybrid)',
                        'startDate' => 'Jul 2025',
                        'endDate' => 'Dec 2025',
                        'isCurrent' => false,
                        'highlights' => [
                            'Membangun dashboard otomatis pemantauan stok & promo harian di Looker Studio yang menghemat 8 jam kerja manual/minggu.',
                            'Menganalisis 120.000+ baris transaksi cohort yang membantu tim CRM menaikkan repeat order sebesar 11%.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'id' => 'edu-f1',
                        'institution' => 'Universitas Gadjah Mada (UGM)',
                        'degree' => 'Sarjana Sains (S.Si.)',
                        'field' => 'Statistika',
                        'startDate' => '2021',
                        'endDate' => '2025',
                        'gpa' => '3.86 / 4.00',
                        'notes' => 'Juara 1 Kompetisi Data Science Nasional 2024 · Asisten Praktikum SQL & Python.',
                    ],
                ],
                'skills' => [
                    ['id' => 'sk-f1', 'category' => 'Data & Analytics', 'items' => 'SQL (BigQuery/PostgreSQL), Python (Pandas, Scikit-Learn), Excel, Looker Studio, Tableau'],
                    ['id' => 'sk-f2', 'category' => 'Statistika & Bisnis', 'items' => 'A/B Testing, Cohort Analysis, Forecasting, Data Storytelling'],
                ],
                'projects' => [
                    ['id' => 'proj-f1', 'name' => 'Prediksi Churn Pelanggan Telco', 'role' => 'Lead Analyst', 'url' => 'github.com/bagasmahendra/telco-churn', 'date' => '2025', 'description' => 'Model klasifikasi XGBoost dengan akurasi 89% dan dashboard simulasi retensi interaktif.'],
                ],
                'certifications' => [
                    ['id' => 'cert-f1', 'name' => 'Google Data Analytics Certificate', 'issuer' => 'Google', 'date' => '2025'],
                ],
                'languages' => [
                    ['id' => 'lang-f1', 'name' => 'Bahasa Indonesia', 'level' => 'Penutur Asli'],
                    ['id' => 'lang-f2', 'name' => 'Bahasa Inggris', 'level' => 'Profesional (IELTS 7.0)'],
                ],
                'customSections' => [],
            ],
            default => self::sampleContent(),
        };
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
