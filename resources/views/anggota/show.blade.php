@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('anggota.index') }}">Anggota</a></li>
            <li class="breadcrumb-item active">{{ $anggota['nama'] }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Detail Anggota
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Kode Anggota</dt>
                <dd class="col-sm-8">{{ $anggota['kode'] }}</dd>

                <dt class="col-sm-4">Nama Lengkap</dt>
                <dd class="col-sm-8">{{ $anggota['nama'] }}</dd>

                <dt class="col-sm-4">Email</dt>
                <dd class="col-sm-8">{{ $anggota['email'] }}</dd>

                <dt class="col-sm-4">Telepon</dt>
                <dd class="col-sm-8">{{ $anggota['telepon'] }}</dd>

                <dt class="col-sm-4">Alamat</dt>
                <dd class="col-sm-8">{{ $anggota['alamat'] }}</dd>

                <dt class="col-sm-4">Status</dt>
                <dd class="col-sm-8">
                    <span class="badge {{ $anggota['status'] === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $anggota['status'] }}
                    </span>
                </dd>
            </dl>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
@endsection
