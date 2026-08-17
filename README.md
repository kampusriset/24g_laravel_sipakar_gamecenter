# Gaming Center - Sistem Pakar Rekomendasi Komputer Gaming

## Kelompok

**Kelompok Baik**

| No | Nama | NIM |
|----|-------------------------|------------|
| 1 | Muhammad Hanif Hakam | 2413010697 |
| 2 | Naufal Arya Pradana | 2413010689 |
| 3 | Ahnaf Fauzaan | 2413010691 |

---

## Deskripsi

Gaming Center merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel untuk membantu pengguna memperoleh rekomendasi komputer gaming yang sesuai dengan kebutuhan. Sistem ini menerapkan metode **Forward Chaining** dan **Certainty Factor** dalam menganalisis kebutuhan pengguna berdasarkan aktivitas yang dipilih, tingkat anggaran, serta preferensi penggunaan komputer. Hasil analisis disajikan dalam bentuk rekomendasi spesifikasi komputer beserta tingkat kecocokannya sehingga dapat membantu pengguna dalam menentukan pilihan yang tepat.

Selain menyediakan fitur rekomendasi, aplikasi juga dilengkapi dengan sistem autentikasi pengguna, dashboard pelanggan, riwayat pembayaran, serta dashboard administrator untuk mengelola data komputer, pelanggan, karyawan, pembayaran, dan pengajuan rekomendasi.

---

## Fitur Utama

### Pengguna

- Landing Page
- Login dan Registrasi (Google Authentication)
- Dashboard Pelanggan
- AI Rekomendasi Komputer
- Hasil Rekomendasi Komputer
- Pengajuan Rekomendasi
- Profil Pengguna
- Riwayat Pembayaran

### Administrator

- Dashboard Admin
- Manajemen Data PC
- Manajemen Pelanggan
- Manajemen Karyawan
- Manajemen Pembayaran
- Manajemen Rekomendasi AI
- Reporting

---

## Metode Sistem Pakar

- Forward Chaining
- Certainty Factor

---

## Teknologi yang Digunakan

- Laravel
- PHP
- MySQL
- Tailwind CSS
- Livewire
- JavaScript

---

## Cara Menjalankan Project

```bash
git clone https://github.com/kampusriset/24g_laravel_sipakar_gamecenter.git

cd 24g_laravel_sipakar_gamecenter

composer install

npm install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan serve
```

Buka aplikasi melalui browser:

```
http://127.0.0.1:8000
```

---

## Mata Kuliah

Pemrograman Web

STMIK AMIKOM Surakarta
