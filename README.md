# nippondrill

**Nihongo Drill** — Platform latihan bahasa Jepang interaktif dari pemula hingga persiapan kerja SSW (Tokutei Ginou) dan JLPT N5–N1, dibangun dengan Laravel 12, Tailwind CSS v4, dan Vite 7.

## Fitur Utama

- **Hiragana & Katakana**: Daftar lengkap huruf dasar & lanjutan beserta animasi urutan goresan (*kakijun*), **Modul Mengingat** acak per baris, dan **Modul Baca Kata Dasar**.
- **Modul Kanji (N5–N1)**: Bank 2.387 Kanji lengkap dengan Onyomi, Kunyomi, arti Indonesia, filter tingkat kesulitan goresan, **Hafalan Kanji**, dan **Latihan Menulis Kanji** interaktif dengan penilaian arah goresan.
- **Modul Kotoba SSW**: 30.000+ kosakata kerja Jepang untuk 9 bidang SSW (*Harian, Kaigo, Restoran, Konstruksi, Pabrik, Pertanian, Perhotelan, Kebersihan, Perikanan*) dengan suara penutur Neural Jepang (`ja-JP-NanamiNeural`), **Latihan Hafalan Kotoba**, dan **Latihan Menyusun Kata & Kalimat**.
- **Admin Panel Developer**: Manajemen bank soal (*Baca Kata Dasar, Kanji, Kotoba*), toggle status modul (*Aktif / Maintenance*), serta ekspor template & *bulk import* Excel (`.xlsx`).

## Instalasi Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```
