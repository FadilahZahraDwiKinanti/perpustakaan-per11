<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    private function getKategoriList(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Programming',
                'deskripsi' => 'Buku pemrograman dan coding',
                'jumlah_buku' => 25,
            ],
            [
                'id' => 2,
                'nama' => 'Database',
                'deskripsi' => 'Konsep database, SQL, dan manajemen data',
                'jumlah_buku' => 18,
            ],
            [
                'id' => 3,
                'nama' => 'Web Design',
                'deskripsi' => 'UI/UX, HTML, CSS, dan desain web',
                'jumlah_buku' => 12,
            ],
            [
                'id' => 4,
                'nama' => 'Networking',
                'deskripsi' => 'Jaringan komputer dan keamanan',
                'jumlah_buku' => 9,
            ],
            [
                'id' => 5,
                'nama' => 'Data Science',
                'deskripsi' => 'Analisis data, statistik, dan machine learning',
                'jumlah_buku' => 14,
            ],
        ];
    }

    private function getBukuListByKategori(int $kategoriId): array
    {
        $buku_map = [
            1 => [
                [
                    'judul' => 'Pemrograman PHP',
                    'pengarang' => 'Budi Raharjo',
                    'tahun' => 2023,
                    'stok' => 10,
                ],
                [
                    'judul' => 'Laravel Framework',
                    'pengarang' => 'Andi Nugroho',
                    'tahun' => 2024,
                    'stok' => 6,
                ],
                [
                    'judul' => 'JavaScript Modern',
                    'pengarang' => 'Rina Wijaya',
                    'tahun' => 2022,
                    'stok' => 0,
                ],
            ],
            2 => [
                [
                    'judul' => 'MySQL Database',
                    'pengarang' => 'Siti Aminah',
                    'tahun' => 2021,
                    'stok' => 4,
                ],
                [
                    'judul' => 'PostgreSQL Lanjut',
                    'pengarang' => 'Dedi Santoso',
                    'tahun' => 2023,
                    'stok' => 7,
                ],
                [
                    'judul' => 'Desain Basis Data',
                    'pengarang' => 'Dian Lestari',
                    'tahun' => 2020,
                    'stok' => 2,
                ],
            ],
            3 => [
                [
                    'judul' => 'HTML dan CSS Dasar',
                    'pengarang' => 'Fajar Pratama',
                    'tahun' => 2022,
                    'stok' => 8,
                ],
                [
                    'judul' => 'UI/UX Praktis',
                    'pengarang' => 'Mira Aulia',
                    'tahun' => 2023,
                    'stok' => 5,
                ],
                [
                    'judul' => 'Responsive Web Design',
                    'pengarang' => 'Lita Sari',
                    'tahun' => 2021,
                    'stok' => 3,
                ],
            ],
            4 => [
                [
                    'judul' => 'Jaringan Komputer',
                    'pengarang' => 'Agus Setiawan',
                    'tahun' => 2020,
                    'stok' => 5,
                ],
                [
                    'judul' => 'Keamanan Jaringan',
                    'pengarang' => 'Rafi Akbar',
                    'tahun' => 2022,
                    'stok' => 1,
                ],
                [
                    'judul' => 'Administrasi Server',
                    'pengarang' => 'Nina Putri',
                    'tahun' => 2021,
                    'stok' => 0,
                ],
            ],
            5 => [
                [
                    'judul' => 'Statistika untuk Data',
                    'pengarang' => 'Arief Hadi',
                    'tahun' => 2021,
                    'stok' => 4,
                ],
                [
                    'judul' => 'Machine Learning Dasar',
                    'pengarang' => 'Citra Prameswari',
                    'tahun' => 2023,
                    'stok' => 6,
                ],
                [
                    'judul' => 'Python untuk Data',
                    'pengarang' => 'Yudi Prakoso',
                    'tahun' => 2022,
                    'stok' => 9,
                ],
            ],
        ];

        return $buku_map[$kategoriId] ?? [];
    }

    public function index()
    {
        $kategori_list = $this->getKategoriList();

        return view('kategori.index', compact('kategori_list'));
    }

    public function show($id)
    {
        $kategori_list = $this->getKategoriList();
        $kategori = null;

        foreach ($kategori_list as $item) {
            if ((int) $item['id'] === (int) $id) {
                $kategori = $item;
                break;
            }
        }

        if (!$kategori) {
            abort(404, 'Kategori tidak ditemukan');
        }

        $buku_list = $this->getBukuListByKategori((int) $kategori['id']);

        return view('kategori.show', compact('kategori', 'buku_list'));
    }

    public function search($keyword)
    {
        $keyword = trim($keyword);
        $kategori_list = $this->getKategoriList();

        if ($keyword !== '') {
            $kategori_list = array_filter($kategori_list, function ($kategori) use ($keyword) {
                return stripos($kategori['nama'], $keyword) !== false
                    || stripos($kategori['deskripsi'], $keyword) !== false;
            });
        }

        return view('kategori.search', [
            'kategori_list' => array_values($kategori_list),
            'keyword' => $keyword,
        ]);
    }
}
