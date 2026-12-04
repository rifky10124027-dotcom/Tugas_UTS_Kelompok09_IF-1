# Kegiatan Harian

Aplikasi web pengelolaan kegiatan harian berbasis Laravel. Dibuat sebagai Tugas Pengganti UTS mata kuliah Aplikasi Teknologi Online.

## Deskripsi
Kegiatan Harian membantu pengguna merencanakan dan memantau aktivitas sehari-hari. Pengguna dapat mengelompokkan kegiatan ke dalam kategori, mencatat jadwal dan statusnya, menyusun checklist langkah-langkah, serta menyimpan catatan pada setiap kegiatan.

Permasalahan yang diselesaikan: kegiatan yang tersebar dan mudah terlupa menjadi terkumpul dalam satu aplikasi, lengkap dengan status pengerjaan dan ringkasan kegiatan hari ini. Data setiap pengguna terpisah dan hanya dapat diakses oleh pemiliknya.

## Fitur Utama
- Login dan logout (authentication) dengan session. Bagian aplikasi hanya dapat diakses setelah login.
- Dashboard berisi ringkasan: jumlah kegiatan hari ini, kegiatan yang sedang diproses, yang selesai, jumlah kategori, dan daftar kegiatan hari ini.
- CRUD Kategori (nama dan warna).
- CRUD Kegiatan (judul, kategori, tanggal, jam mulai dan selesai, status, deskripsi).
- CRUD Checklist pada setiap kegiatan, termasuk menandai item selesai atau belum.
- CRUD Catatan pada setiap kegiatan.
- Validasi input pada semua form.
- Keamanan dasar: proteksi CSRF pada semua form dan pembatasan akses, sehingga pengguna hanya dapat melihat dan mengubah datanya sendiri.

## Teknologi
- PHP 8.3 atau lebih baru
- Laravel 13
- MySQL
- Blade Template
- Bootstrap 5 (dimuat lewat CDN, sehingga membutuhkan koneksi internet saat aplikasi dibuka)
- Eloquent ORM

## Cara Menjalankan
Prasyarat: PHP 8.3 atau lebih baru, Composer, dan MySQL (contoh: Laragon).

1. Clone repository:
   ```
   git clone https://github.com/rifky10124027-dotcom/Tugas_UTS_Kelompok09_IF-1.git
   cd Tugas_UTS_Kelompok09_IF-1
   ```
2. Pasang dependensi:
   ```
   composer install
   ```
3. Salin file konfigurasi, lalu buat application key:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
   (Di Linux atau macOS, gunakan `cp .env.example .env`.)
4. Buat database kosong bernama `kegiatan_harian` di MySQL.
5. Buka file `.env`, lalu pastikan pengaturan database sesuai:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kegiatan_harian
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan MySQL di komputer Anda.
6. Jalankan migration dan seeder:
   ```
   php artisan migrate --seed
   ```
7. Jalankan aplikasi:
   ```
   php artisan serve
   ```
   Lalu buka `http://127.0.0.1:8000` di browser.

Catatan: jalankan seeder hanya sekali pada database kosong. Untuk mengulang dari awal (semua data dihapus), gunakan:
```
php artisan migrate:fresh --seed
```

## Akun Demo
Aplikasi tidak memiliki halaman registrasi. Gunakan akun yang dibuat oleh seeder:

- Email: `test@example.com`
- Password: `password`

Seeder juga membuat 4 kategori dan 4 kegiatan contoh beserta checklist dan catatannya.

## Struktur Database
| Tabel | Keterangan |
|---|---|
| `users` | Akun pengguna |
| `kategoris` | Kategori kegiatan milik pengguna (nama unik per pengguna) |
| `kegiatans` | Kegiatan milik pengguna, terhubung ke kategori |
| `checklists` | Item checklist milik sebuah kegiatan |
| `catatans` | Catatan milik sebuah kegiatan |

Relasi:
- Satu pengguna memiliki banyak kategori dan banyak kegiatan.
- Satu kategori memiliki banyak kegiatan. Jika kategori dihapus, kegiatan tetap ada dan kategorinya dikosongkan.
- Satu kegiatan memiliki banyak checklist dan banyak catatan. Jika kegiatan dihapus, checklist dan catatannya ikut terhapus.

![ERD Kegiatan Harian](docs/erd.png)

## Anggota Kelompok
Kelompok 09 (IF-1)
- Muhammad Rifky Sandi Yudha (10124027)
- Fajar Nur Alam (10124039)