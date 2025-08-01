# Portofolio Pribadi dengan Laravel & Tailwind CSS

Ini adalah proyek portofolio pribadi yang dibangun menggunakan [Laravel](https://laravel.com/) dan [Tailwind CSS](https://tailwindcss.com/). Proyek ini menampilkan informasi profesional, pengalaman kerja, proyek, dan keahlian dalam antarmuka yang bersih dan modern.

## Fitur Utama

- **Desain Modern & Responsif**: Dibangun dengan Tailwind CSS untuk tampilan yang menarik di semua perangkat.
- **Animasi Halus**: Efek animasi yang menarik pada scroll dan interaksi pengguna untuk meningkatkan pengalaman.
- **Komponen Blade Modular**: Kode yang terorganisir dengan baik menggunakan komponen Blade Laravel.
- **Data Terpusat**: Semua data (pengalaman, proyek, dll.) dikelola melalui file konfigurasi PHP, sehingga mudah untuk diperbarui.
- **Setup Pengembangan Modern**: Menggunakan Vite untuk kompilasi aset frontend yang cepat.

## Pratinjau

*(Disarankan untuk menambahkan screenshot atau GIF dari portofolio Anda di sini)*

## Teknologi yang Digunakan

- **Backend**: Laravel 9
- **Frontend**: Tailwind CSS 3, JavaScript (ES6+)
- **Build Tool**: Vite

## Instalasi & Setup

Ikuti langkah-langkah ini untuk menjalankan proyek ini secara lokal:

**1. Clone Repositori**

```bash
git clone https://github.com/username/repo-name.git
cd repo-name
```

**2. Instal Dependensi PHP**

Pastikan Anda memiliki [Composer](https://getcomposer.org/) terinstal.

```bash
composer install
```

**3. Instal Dependensi Node.js**

Pastikan Anda memiliki [Node.js](https://nodejs.org/) dan npm terinstal.

```bash
npm install
```

**4. Setup File Environment**

Salin file `.env.example` menjadi `.env` dan hasilkan kunci aplikasi.

```bash
cp .env.example .env
php artisan key:generate
```

**5. Jalankan Build & Server Pengembangan**

Buka dua terminal:

- Di terminal pertama, jalankan Vite dev server:
  ```bash
  npm run dev
  ```

- Di terminal kedua, jalankan server Laravel:
  ```bash
  php artisan serve
  ```

Sekarang, buka browser Anda dan kunjungi `http://127.0.0.1:8000`.

## Struktur Proyek

- `app/Services/DataService.php`: Service class untuk memuat semua data portofolio.
- `config/data/`: Direktori yang berisi semua data untuk portofolio (pengalaman, proyek, dll.).
- `resources/views/`: Berisi semua file Blade view.
  - `components/`: Komponen Blade yang dapat digunakan kembali (misalnya, `experience.blade.php`).
  - `layouts/`: Layout dasar untuk halaman.
- `resources/css/`: File CSS utama.
- `resources/js/`: File JavaScript utama.
- `tailwind.config.js` & `vite.config.js`: Konfigurasi untuk Tailwind dan Vite.

## Kustomisasi

Untuk mengubah konten portofolio, cukup edit file-file di dalam direktori `config/data/`. Tidak perlu menyentuh file Blade kecuali Anda ingin mengubah strukturnya.

- **Data Pribadi**: `config/data/personal.php`
- **Pengalaman Kerja**: `config/data/experiences.php`
- **Proyek**: `config/data/projects.php`
- **Keahlian**: `config/data/skills.php`
- **Sertifikasi**: `config/data/certifications.php`
- **Pendidikan**: `config/data/education.php`

## Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).