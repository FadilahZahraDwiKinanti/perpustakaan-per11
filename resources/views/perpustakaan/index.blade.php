@extends('layouts.app')

@section('title', $nama_sistem)

@section('content')
    <div class="mb-3">
        <h1 class="h3 mb-1">{{ $nama_sistem }}</h1>
        <p class="text-muted mb-0">Selamat datang di sistem perpustakaan berbasis Laravel {{ $versi }}</p>
    </div>

    <div class="alert alert-info">
        <strong>Info:</strong> Total buku yang tersedia: {{ $total_buku }}
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buku_list as $index => $buku)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $buku['judul'] }}</td>
                            <td>{{ $buku['pengarang'] }}</td>
                            <td>Rp {{ number_format($buku['harga'], 0, ',', '.') }}</td>
                            <td>
                                @if ($buku['stok'] > 0)
                                    <span class="badge bg-success">{{ $buku['stok'] }}</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('perpustakaan.show', $buku['id']) }}" class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection