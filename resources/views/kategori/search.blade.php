@extends('layouts.app')

@section('title', 'Pencarian Kategori')

@section('content')
    <h1 class="h3 mb-1">Hasil Pencarian Kategori</h1>
    <p class="text-muted">Keyword: <span class="badge bg-warning text-dark">{{ $keyword }}</span></p>

    @php
        $highlight = function ($text) use ($keyword) {
            if ($keyword === '') {
                return e($text);
            }

            $escaped = e($text);
            $pattern = '/' . preg_quote($keyword, '/') . '/i';

            return preg_replace($pattern, '<mark>$0</mark>', $escaped);
        };
    @endphp

    @if (count($kategori_list) > 0)
        <div class="row g-3">
            @foreach ($kategori_list as $kategori)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{!! $highlight($kategori['nama']) !!}</h5>
                            <p class="card-text text-muted">{!! $highlight($kategori['deskripsi']) !!}</p>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center bg-white">
                            <span class="badge bg-info text-dark">{{ $kategori['jumlah_buku'] }} buku</span>
                            <a href="{{ route('kategori.show', $kategori['id']) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">Kategori tidak ditemukan.</div>
    @endif
@endsection
