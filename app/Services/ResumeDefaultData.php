<?php

namespace App\Services;

class ResumeDefaultData
{
    public static function defaultTheme(string $templateSlug = 'ats-classic'): array
    {
        $accentByTemplate = [
            'ats-classic' => '#1e293b',
            'modern-minimal' => '#0047ff',
            'two-column' => '#0f766e',
        ];

        return [
            'accentColor' => $accentByTemplate[$templateSlug] ?? '#1e293b',
            'fontFamily' => 'Inter',
            'fontSize' => 'normal',
            'lineHeight' => 'normal',
            'pageMargin' => 'normal',
        ];
    }

    public static function defaultSectionOrder(): array
    {
        return [
            ['key' => 'summary', 'label_id' => 'Ringkasan Profil', 'label_en' => 'Professional Summary', 'visible' => true],
            ['key' => 'experiences', 'label_id' => 'Pengalaman Kerja', 'label_en' => 'Work Experience', 'visible' => true],
            ['key' => 'educations', 'label_id' => 'Pendidikan', 'label_en' => 'Education', 'visible' => true],
            ['key' => 'skills', 'label_id' => 'Keahlian', 'label_en' => 'Skills', 'visible' => true],
            ['key' => 'projects', 'label_id' => 'Proyek & Karya', 'label_en' => 'Selected Projects', 'visible' => true],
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
                'jobTitle' => 'Manajer Operasional & Pengembangan Bisnis',
                'email' => 'raka.pratama@email.id',
                'phone' => '+62 812-3456-7890',
                'location' => 'Jakarta Selatan, Indonesia',
                'website' => 'rakapratama.id',
                'linkedin' => 'linkedin.com/in/rakapratama',
                'github' => '',
                'photoUrl' => '',
            ],
            'summary' => 'Profesional berpengalaman 6+ tahun memimpin operasional harian, melayani mitra perusahaan, serta menyusun strategi peningkatan penjualan. Terbiasa memimpin tim lintas bagian, membuat laporan keuangan rapi, dan menjaga kepuasan pelanggan tetap tinggi.',
            'experiences' => [
                [
                    'id' => 'exp-1',
                    'company' => 'PT Nusantara Niaga Mandiri',
                    'role' => 'Manajer Operasional',
                    'location' => 'Jakarta Selatan',
                    'startDate' => 'Mar 2023',
                    'endDate' => 'Sekarang',
                    'isCurrent' => true,
                    'highlights' => [
                        'Mengelola layanan operasional untuk 450+ mitra bisnis setiap bulan dengan tingkat kepuasan pelanggan 98%.',
                        'Menyederhanakan alur pengiriman & pencatatan stok sehingga proses kerja 40% lebih cepat.',
                        'Memimpin dan membimbing tim beranggotakan 8 orang serta menyusun laporan kinerja bulanan untuk manajemen.',
                    ],
                ],
                [
                    'id' => 'exp-2',
                    'company' => 'CV Karya Bersama Sejahtera',
                    'role' => 'Koordinator Pemasaran & Klien',
                    'location' => 'Bandung',
                    'startDate' => 'Jul 2020',
                    'endDate' => 'Feb 2023',
                    'isCurrent' => false,
                    'highlights' => [
                        'Menangani kerja sama dengan 80+ klien perusahaan UKM di wilayah Jawa Barat.',
                        'Meningkatkan penjualan tahunan sebesar 28% melalui program penawaran berkala dan layanan purna jual yang responsif.',
                    ],
                ],
            ],
            'educations' => [
                [
                    'id' => 'edu-1',
                    'institution' => 'Universitas Indonesia (UI)',
                    'degree' => 'Sarjana Ekonomi (S.E.)',
                    'field' => 'Manajemen Bisnis',
                    'startDate' => '2016',
                    'endDate' => '2020',
                    'gpa' => '3.78 / 4.00',
                    'notes' => 'Aktif di Himpunan Mahasiswa Manajemen & panitia seminar kewirausahaan.',
                ],
            ],
            'skills' => [
                [
                    'id' => 'sk-1',
                    'category' => 'Manajemen & Bisnis',
                    'items' => 'Manajemen Tim, Perencanaan Operasional, Negosiasi Klien, Laporan Keuangan, Layanan Pelanggan',
                ],
                [
                    'id' => 'sk-2',
                    'category' => 'Aplikasi Kerja',
                    'items' => 'Microsoft Excel, Microsoft Word, PowerPoint, Google Workspace, Canva',
                ],
            ],
            'projects' => [
                [
                    'id' => 'proj-1',
                    'name' => 'Program Kemitraan UMKM Nusantara',
                    'role' => 'Ketua Pelaksana',
                    'url' => '',
                    'date' => '2024',
                    'description' => 'Mengelola pelatihan distribusi dan pencatatan usaha bagi 120 pemilik toko mitra di Jabodetabek.',
                ],
            ],
            'certifications' => [
                [
                    'id' => 'cert-1',
                    'name' => 'Sertifikasi Manajemen Operasional & Proyek',
                    'issuer' => 'BNSP Indonesia',
                    'date' => '2024',
                ],
            ],
            'languages' => [
                [
                    'id' => 'lang-1',
                    'name' => 'Bahasa Indonesia',
                    'level' => 'Penutur Asli',
                ],
                [
                    'id' => 'lang-2',
                    'name' => 'Bahasa Inggris',
                    'level' => 'Fasih (Lisan & Tulisan)',
                ],
            ],
            'customSections' => [
                [
                    'id' => 'cust-1',
                    'title' => 'Relawan Komunitas',
                    'subtitle' => 'Kelas Berbagi Karier Muda',
                    'date' => '2024',
                    'description' => 'Berbagi tips wawancara kerja dan persiapan karier untuk 150+ mahasiswa tingkat akhir.',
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
                    'jobTitle' => 'Desainer Grafis & Konten Media Sosial',
                    'email' => 'nadia.larasati@email.id',
                    'phone' => '+62 813-9988-7766',
                    'location' => 'Bandung, Indonesia',
                    'website' => 'nadialarasati.id',
                    'linkedin' => 'linkedin.com/in/nadialarasati',
                    'github' => 'instagram.com/nadiakarya',
                    'photoUrl' => '',
                ],
                'summary' => 'Desainer kreatif berpengalaman 5+ tahun membuat materi promosi, poster, katalog produk, serta konten media sosial yang menarik dan meningkatkan daya jual merek.',
                'experiences' => [
                    [
                        'id' => 'exp-d1',
                        'company' => 'Ruang Karya Kreatif',
                        'role' => 'Desainer Grafis Senior',
                        'location' => 'Bandung',
                        'startDate' => 'Jan 2023',
                        'endDate' => 'Sekarang',
                        'isCurrent' => true,
                        'highlights' => [
                            'Merancang materi promosi kampanye produk yang menaikkan interaksi audiens media sosial sebesar 34%.',
                            'Menyusun panduan warna dan tampilan merek agar seluruh konten perusahaan terlihat rapi dan seragam.',
                        ],
                    ],
                    [
                        'id' => 'exp-d2',
                        'company' => 'Studio Visual Nusantara',
                        'role' => 'Desainer Konten',
                        'location' => 'Bandung',
                        'startDate' => 'Agu 2020',
                        'endDate' => 'Des 2022',
                        'isCurrent' => false,
                        'highlights' => [
                            'Memproduksi lebih dari 200+ desain poster, brosur, dan katalog untuk klien UMKM & merek lokal.',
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
                        'notes' => 'Lulus dengan predikat pujian · Aktif di pameran desain kampus.',
                    ],
                ],
                'skills' => [
                    ['id' => 'sk-d1', 'category' => 'Desain & Visual', 'items' => 'Canva, Adobe Photoshop, Adobe Illustrator, Desain Poster, Tata Letak Katalog'],
                    ['id' => 'sk-d2', 'category' => 'Konten & Komunikasi', 'items' => 'Konten Media Sosial, Penulisan Iklan, Fotografi Produk, Kerja Tim'],
                ],
                'projects' => [
                    ['id' => 'proj-d1', 'name' => 'Kampanye Lebaran Merek Lokal', 'role' => 'Penanggung Jawab Visual', 'url' => '', 'date' => '2024', 'description' => 'Merancang kemasan edisi khusus dan seri konten media sosial yang menjangkau 150.000+ penonton.'],
                ],
                'certifications' => [
                    ['id' => 'cert-d1', 'name' => 'Sertifikasi Desain Grafis Profesional', 'issuer' => 'LSP Desain Indonesia', 'date' => '2023'],
                ],
                'languages' => [
                    ['id' => 'lang-d1', 'name' => 'Bahasa Indonesia', 'level' => 'Penutur Asli'],
                    ['id' => 'lang-d2', 'name' => 'Bahasa Inggris', 'level' => 'Fasih'],
                ],
                'customSections' => [],
            ],
            'freshgrad' => [
                'personal' => [
                    'fullName' => 'Bagas Mahendra',
                    'jobTitle' => 'Lulusan Baru · Manajemen Bisnis',
                    'email' => 'bagas.mahendra@email.id',
                    'phone' => '+62 857-2233-4455',
                    'location' => 'Yogyakarta, Indonesia',
                    'website' => '',
                    'linkedin' => 'linkedin.com/in/bagasmahendra',
                    'github' => '',
                    'photoUrl' => '',
                ],
                'summary' => 'Lulusan Manajemen Bisnis Universitas Gadjah Mada (IPK 3.86) dengan pengalaman magang di bidang operasional dan pemasaran. Teliti dalam membuat laporan penjualan, cepat belajar hal baru, dan siap berkontribusi penuh di dalam tim.',
                'experiences' => [
                    [
                        'id' => 'exp-f1',
                        'company' => 'PT Belanja Nusantara',
                        'role' => 'Staf Magang Operasional & Pemasaran',
                        'location' => 'Yogyakarta',
                        'startDate' => 'Jul 2025',
                        'endDate' => 'Des 2025',
                        'isCurrent' => false,
                        'highlights' => [
                            'Merapikan laporan stok dan penjualan harian menggunakan Microsoft Excel yang menghemat 8 jam kerja setiap minggu.',
                            'Membantu tim menyusun program promo bulanan yang meningkatkan penjualan sebesar 15%.',
                        ],
                    ],
                ],
                'educations' => [
                    [
                        'id' => 'edu-f1',
                        'institution' => 'Universitas Gadjah Mada (UGM)',
                        'degree' => 'Sarjana Ekonomi (S.E.)',
                        'field' => 'Manajemen Bisnis',
                        'startDate' => '2021',
                        'endDate' => '2025',
                        'gpa' => '3.86 / 4.00',
                        'notes' => 'Juara 1 Lomba Rencana Bisnis Mahasiswa 2024 · Sekretaris Organisasi Kampus.',
                    ],
                ],
                'skills' => [
                    ['id' => 'sk-f1', 'category' => 'Komputer & Administrasi', 'items' => 'Microsoft Excel, Microsoft Word, PowerPoint, Google Sheets, Canva'],
                    ['id' => 'sk-f2', 'category' => 'Kemampuan Kerja', 'items' => 'Komunikasi Efektif, Pelayanan Pelanggan, Manajemen Waktu, Kerja Tim'],
                ],
                'projects' => [
                    ['id' => 'proj-f1', 'name' => 'Riset Pasar Kopi Lokal Yogyakarta', 'role' => 'Koordinator Tim', 'url' => '', 'date' => '2025', 'description' => 'Menyurvei 250 pelanggan untuk menyusun strategi harga dan promosi kedai kopi UMKM.'],
                ],
                'certifications' => [
                    ['id' => 'cert-f1', 'name' => 'Pelatihan Administrasi Perkantoran & Excel', 'issuer' => 'Balai Pelatihan Kerja', 'date' => '2025'],
                ],
                'languages' => [
                    ['id' => 'lang-f1', 'name' => 'Bahasa Indonesia', 'level' => 'Penutur Asli'],
                    ['id' => 'lang-f2', 'name' => 'Bahasa Inggris', 'level' => 'Menengah Aktif'],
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
            ['name' => 'Biru Cerah', 'hex' => '#2563eb'],
            ['name' => 'Hijau Zamrud', 'hex' => '#059669'],
            ['name' => 'Hijau Toska', 'hex' => '#0f766e'],
            ['name' => 'Biru Tua', 'hex' => '#4f46e5'],
            ['name' => 'Merah Marun', 'hex' => '#9f1239'],
            ['name' => 'Cokelat Emas', 'hex' => '#b45309'],
            ['name' => 'Hitam Elegan', 'hex' => '#111827'],
        ];
    }
}
