<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpustakaanController;
use App\Http\Controllers\KategoriController;
 
Route::get('/', function () {
    return view('welcome');
})->name('home');
 
// Route menggunakan Controller
Route::get('/perpustakaan', [PerpustakaanController::class, 'index'])->name('perpustakaan.index');
Route::get('/buku/{id}', [PerpustakaanController::class, 'show'])->name('perpustakaan.show');
Route::get('/about', [PerpustakaanController::class, 'about'])->name('perpustakaan.about');

// Anggota
Route::get('/anggota', function () {
    $anggota_list = [
        [
            'id' => 1,
            'kode' => 'AGT-001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'telepon' => '081234567890',
            'alamat' => 'Jakarta',
            'status' => 'Aktif',
        ],
        [
            'id' => 2,
            'kode' => 'AGT-002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@email.com',
            'telepon' => '081298765432',
            'alamat' => 'Bandung',
            'status' => 'Aktif',
        ],
        [
            'id' => 3,
            'kode' => 'AGT-003',
            'nama' => 'Ahmad Ridwan',
            'email' => 'ahmad@email.com',
            'telepon' => '081377712345',
            'alamat' => 'Surabaya',
            'status' => 'Nonaktif',
        ],
        [
            'id' => 4,
            'kode' => 'AGT-004',
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@email.com',
            'telepon' => '081322233344',
            'alamat' => 'Yogyakarta',
            'status' => 'Aktif',
        ],
        [
            'id' => 5,
            'kode' => 'AGT-005',
            'nama' => 'Rudi Hartono',
            'email' => 'rudi@email.com',
            'telepon' => '081366677788',
            'alamat' => 'Semarang',
            'status' => 'Aktif',
        ],
    ];

    return view('anggota.index', compact('anggota_list'));
})->name('anggota.index');

Route::get('/anggota/{id}', function ($id) {
    $anggota_list = [
        [
            'id' => 1,
            'kode' => 'AGT-001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'telepon' => '081234567890',
            'alamat' => 'Jakarta',
            'status' => 'Aktif',
        ],
        [
            'id' => 2,
            'kode' => 'AGT-002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@email.com',
            'telepon' => '081298765432',
            'alamat' => 'Bandung',
            'status' => 'Aktif',
        ],
        [
            'id' => 3,
            'kode' => 'AGT-003',
            'nama' => 'Ahmad Ridwan',
            'email' => 'ahmad@email.com',
            'telepon' => '081377712345',
            'alamat' => 'Surabaya',
            'status' => 'Nonaktif',
        ],
        [
            'id' => 4,
            'kode' => 'AGT-004',
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@email.com',
            'telepon' => '081322233344',
            'alamat' => 'Yogyakarta',
            'status' => 'Aktif',
        ],
        [
            'id' => 5,
            'kode' => 'AGT-005',
            'nama' => 'Rudi Hartono',
            'email' => 'rudi@email.com',
            'telepon' => '081366677788',
            'alamat' => 'Semarang',
            'status' => 'Aktif',
        ],
    ];

    $anggota = null;

    foreach ($anggota_list as $item) {
        if ((int) $item['id'] === (int) $id) {
            $anggota = $item;
            break;
        }
    }

    if (!$anggota) {
        abort(404, 'Anggota tidak ditemukan');
    }

    return view('anggota.show', compact('anggota'));
})->name('anggota.show');

// Kategori
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/kategori/search/{keyword}', [KategoriController::class, 'search'])->name('kategori.search');
Route::get('/kategori/{id}', [KategoriController::class, 'show'])->name('kategori.show');