@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-primary h-100">
            <div class="card-body">
                <div class="text-muted small">Total Buku</div>
                <div class="h3 mb-0">{{ $totalBuku }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success h-100">
            <div class="card-body">
                <div class="text-muted small">Buku Tersedia</div>
                <div class="h3 mb-0">{{ $bukuTersedia }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger h-100">
            <div class="card-body">
                <div class="text-muted small">Buku Habis</div>
                <div class="h3 mb-0">{{ $bukuHabis }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-4">
        <div class="card border-primary h-100">
            <div class="card-body">
                <div class="text-muted small">Total Anggota</div>
                <div class="h3 mb-0">{{ $totalAnggota }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success h-100">
            <div class="card-body">
                <div class="text-muted small">Anggota Aktif</div>
                <div class="h3 mb-0">{{ $anggotaAktif }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-secondary h-100">
            <div class="card-body">
                <div class="text-muted small">Anggota Nonaktif</div>
                <div class="h3 mb-0">{{ $anggotaNonaktif }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-book"></i> Buku Terbaru
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($bukuTerbaru as $buku)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $buku->judul }}</div>
                            <div class="text-muted small">{{ $buku->kategori }} | Stok: {{ $buku->stok }}</div>
                        </div>
                        <span class="text-muted small">{{ $buku->created_at->format('d M Y') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada data buku.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <i class="bi bi-people"></i> Anggota Terbaru
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($anggotaTerbaru as $anggota)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $anggota->nama }}</div>
                            <div class="text-muted small">{{ $anggota->status }}</div>
                        </div>
                        <span class="text-muted small">{{ $anggota->created_at->format('d M Y') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada data anggota.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-secondary text-white">
        <i class="bi bi-link-45deg"></i> Quick Links
    </div>
    <div class="card-body d-flex flex-wrap gap-2">
        <a href="{{ route('home') }}" class="btn btn-outline-primary">
            <i class="bi bi-house-door"></i> Home
        </a>
        <a href="{{ route('buku.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-book"></i> Buku
        </a>
        <a href="{{ route('anggota.index') }}" class="btn btn-outline-success">
            <i class="bi bi-people"></i> Anggota
        </a>
        <a href="#" class="btn btn-outline-info">
            <i class="bi bi-arrow-left-right"></i> Transaksi
        </a>
    </div>
</div>
@endsection
