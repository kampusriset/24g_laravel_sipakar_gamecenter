# Sistem Pakar Game Center

**Kelompok Baik**

| No | Nama | NIM |
|----|------|-----|
| 1 | Muhammad Hanif Hakam | 2413010697 |
| 2 | Naufal Arya Pradana | 2413010689 |
| 3 | Ahnaf Fauzaan | 2413010691 |
## 

## Deskripsi

Sistem Pakar Game Center merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel. Website ini bertujuan untuk membantu pengguna dalam menentukan game center yang sesuai dengan kebutuhan dan preferensi mereka berdasarkan kriteria tertentu.

Melalui sistem ini, pengguna dapat memperoleh rekomendasi game center secara lebih cepat, mudah, dan objektif dengan memanfaatkan metode pengambilan keputusan yang diterapkan pada sistem.

## Fitur Utama

- Login dan autentikasi pengguna.
- Dashboard administrator.
- Pengelolaan data game center.
- Pengelolaan data kriteria.
- Pengelolaan data alternatif.
- Proses perhitungan dan rekomendasi.
- Menampilkan hasil rekomendasi.
- Laporan data.

## Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- Bootstrap / Tailwind CSS
- JavaScript
- HTML & CSS

## Cara Menjalankan Project

1. Clone repository

```bash
git clone https://github.com/kampusriset/24g_laravel_sipakar_gamecenter.git
```

2. Masuk ke folder project

```bash
cd 24g_laravel_sipakar_gamecenter
```

3. Install dependency

```bash
composer install
```

4. Install dependency frontend

```bash
npm install
```

5. Salin file environment

```bash
cp .env.example .env
```

6. Generate application key

```bash
php artisan key:generate
```

7. Atur konfigurasi database pada file `.env`.

8. Jalankan migrasi database

```bash
php artisan migrate
```

9. Jalankan server

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```
http://127.0.0.1:8000
```

## Pengembang

Project ini dikembangkan sebagai tugas mata kuliah menggunakan Framework Laravel.
