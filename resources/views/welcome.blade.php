@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-6 fw-semibold mb-2">Sistem Perpustakaan</h1>
        <p class="text-muted mb-4">Kelola buku, anggota, dan kategori dari satu tempat.</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a class="btn btn-primary" href="{{ route('perpustakaan.index') }}">Daftar Buku</a>
            <a class="btn btn-outline-primary" href="{{ route('anggota.index') }}">Anggota</a>
            <a class="btn btn-outline-primary" href="{{ route('kategori.index') }}">Kategori</a>
        </div>
    </div>
@endsection
