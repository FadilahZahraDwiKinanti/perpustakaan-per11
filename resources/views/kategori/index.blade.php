@extends('layouts.app')

@section('title', 'Daftar Kategori Buku')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Daftar Kategori Buku</h1>
            <p class="text-muted mb-0">Total kategori: {{ count($kategori_list) }}</p>
        </div>
    </div>

    <div class="row g-3">
        @foreach ($kategori_list as $kategori)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $kategori['nama'] }}</h5>
                        <p class="card-text text-muted">{{ $kategori['deskripsi'] }}</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center bg-white">
                        <span class="badge bg-info text-dark">{{ $kategori['jumlah_buku'] }} buku</span>
                        <a href="{{ route('kategori.show', $kategori['id']) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
