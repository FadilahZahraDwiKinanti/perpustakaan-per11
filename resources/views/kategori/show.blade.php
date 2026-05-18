@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $kategori['nama'] }}</li>
        </ol>
    </nav>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $kategori['nama'] }}</h5>
                    <p class="card-text text-muted">{{ $kategori['deskripsi'] }}</p>
                    <span class="badge bg-info text-dark">{{ $kategori['jumlah_buku'] }} buku</span>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-semibold">Daftar Buku</div>
                @if (count($buku_list) > 0)
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Judul</th>
                                    <th>Pengarang</th>
                                    <th>Tahun</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($buku_list as $index => $buku)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $buku['judul'] }}</td>
                                        <td>{{ $buku['pengarang'] }}</td>
                                        <td>{{ $buku['tahun'] }}</td>
                                        <td>
                                            @if ($buku['stok'] > 0)
                                                <span class="badge bg-success">{{ $buku['stok'] }}</span>
                                            @else
                                                <span class="badge bg-danger">Habis</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="card-body">
                        <div class="alert alert-warning mb-0">Belum ada buku untuk kategori ini.</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali ke Kategori</a>
    </div>
@endsection
