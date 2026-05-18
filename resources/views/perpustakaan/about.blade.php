@extends('layouts.app')

@section('title', 'Tentang Sistem')

@section('content')
    <h1 class="h3 mb-3">Tentang Sistem</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Nama Sistem</dt>
                <dd class="col-sm-8">{{ $info['nama'] }}</dd>

                <dt class="col-sm-4">Versi</dt>
                <dd class="col-sm-8">{{ $info['versi'] }}</dd>

                <dt class="col-sm-4">Deskripsi</dt>
                <dd class="col-sm-8">{{ $info['deskripsi'] }}</dd>

                <dt class="col-sm-4">Developer</dt>
                <dd class="col-sm-8">{{ $info['developer'] }}</dd>

                <dt class="col-sm-4">Tahun</dt>
                <dd class="col-sm-8">{{ $info['tahun'] }}</dd>
            </dl>
        </div>
    </div>
@endsection
