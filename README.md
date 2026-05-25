# Tugas Pertemuan 10 - Perpustakaan Laravel

Dokumentasi tugas pertemuan 10 untuk aplikasi perpustakaan berbasis Laravel.

## Ringkasan Materi

- Migration tabel kategori dan normalisasi data kategori buku.
- Model Kategori beserta seeder data kategori.
- Accessor dan scope pada Model Buku dan Anggota.
- Route pengujian `/test-accessor-scope`.

## Cara Menjalankan

1. `composer install`
2. `cp .env.example .env`
3. Atur koneksi database di `.env`.
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `php artisan serve`

## Dokumentasi

### Terminal Hasil

![Terminal Hasil](docs/screenshots/terminalhasil.png)

### Browser Hasil

![Browser Hasil](docs/screenshots/browserhasil.png)

## Repository

https://github.com/FadilahZahraDwiKinanti/tugas-pertemuan-10
