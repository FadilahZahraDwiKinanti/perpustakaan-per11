# Tugas Pertemuan 11 - Perpustakaan Laravel

Dokumentasi tugas pertemuan 11 untuk aplikasi perpustakaan berbasis Laravel.

## E. TUGAS

### Tugas 1: Membuat Halaman Dashboard (30%)
Instruksi: Buat halaman dashboard yang menampilkan ringkasan statistik perpustakaan.

Spesifikasi:
- Controller: Buat DashboardController dengan method index()
- Route: /dashboard
- Data yang ditampilkan:
	- Total buku, buku tersedia, buku habis
	- Total anggota, anggota aktif, anggota nonaktif
	- List 5 buku terbaru
	- List 5 anggota terbaru
	- Quick links ke menu utama

### Tugas 2: Blade Component untuk Card Buku (40%)
Instruksi: Buat Blade Component reusable untuk menampilkan card buku.

Spesifikasi:
- Generate Component: php artisan make:component BukuCard
- Component Properties:
	- $buku (object Buku)
	- $showActions (boolean, default true)
- Component Design:
	- Tampilkan: cover (icon), judul, pengarang, harga, stok
	- Badge kategori
	- Status ketersediaan
	- Button actions (Detail, Edit) jika $showActions = true

### Tugas 3: Search & Filter Buku Advanced (30%)
Instruksi: Tambahkan fitur pencarian dan filter advanced untuk buku.

Spesifikasi:
- Form Search:
	- Input keyword (search judul, pengarang, penerbit)
	- Filter kategori (dropdown)
	- Filter tahun (dropdown)
	- Filter ketersediaan (Semua/Tersedia/Habis)
- Controller Method di BukuController:

```php
public function search(Request $request)
{
		$query = Buku::query();

		// Filter implementation

		$bukus = $query->latest()->get();
		return view('buku.index', compact('bukus'));
}
```

- Route: /buku/search

### Submission
- Format: Link repository GitHub (sertakan screenshot di README)
- Deadline: Pertemuan 12
- Upload ke: Ngaji UIN Gusdur (submit link repository GitHub)

## Implementasi
- Dashboard: route /dashboard, controller DashboardController@index, view resources/views/dashboard/index.blade.php.
- Buku card component: BukuCard + view resources/views/components/buku-card.blade.php, dipakai di resources/views/buku/index.blade.php.
- Advanced search: route /buku/search, form di resources/views/buku/index.blade.php.


## Dokumentasi

### Screenshot Dashboard
![Dashboard](docs/screenshots/dashboard.png)

### Screenshot Search Buku
![Search Buku](docs/screenshots/buku-search.png)


