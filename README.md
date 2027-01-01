# CV Kita — Laravel CV Builder

Web pembuat CV profesional & ATS-friendly dibangun dengan **Laravel 13**, **Tailwind CSS v4**, **Alpine.js**, **SQLite**, dan **Headless Chromium PDF**.

## Fitur Utama
- **3 Template CV Siap Pakai** (`ATS Classic`, `Modern Minimal`, `Two-Column Pro`) dengan skema data seragam.
- **Split-Screen Live Editor** dengan preview A4 real-time, zoom (`45%–125%`), undo/redo, dan autosave otomatis.
- **Kustomisasi Penuh**: Warna aksen (preset & custom), 5 pilihan font, ukuran teks, spasi baris, margin kertas, bahasa label CV (`ID`/`EN`), serta drag-and-drop urutan & visibilitas section.
- **Export PDF Tajam (ATS-Friendly)**: Render server-side menggunakan Chromium headless sehingga tata letak identik dengan preview dan teks tetap bisa diseleksi.
- **Export / Import JSON**: Cadangkan atau pulihkan data CV kapan saja.
- **Autentikasi, Dashboard & Link Publik**: Kelola banyak versi CV di `/dashboard`, duplikasi 1 klik, serta bagikan secara publik di `/cv/{slug}`. Guest bisa langsung mencoba editor dan otomatis diklaim saat mendaftar/masuk.

## Instalasi Lokal
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm run build
php artisan serve
```

## Akun Demo (Hasil Seeder)
- **Email:** `demo@cvkita.id`
- **Password:** `password123`
