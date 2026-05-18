@extends('layouts.app')

@section('title', 'Daftar Anggota Perpustakaan')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Daftar Anggota Perpustakaan</h1>
            <p class="text-muted mb-0">Total anggota: {{ count($anggota_list) }}</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Kode Anggota</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($anggota_list as $index => $anggota)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $anggota['kode'] }}</td>
                            <td>{{ $anggota['nama'] }}</td>
                            <td>{{ $anggota['email'] }}</td>
                            <td>
                                <span class="badge {{ $anggota['status'] === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $anggota['status'] }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('anggota.show', $anggota['id']) }}" class="btn btn-sm btn-outline-primary">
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
