@extends('layouts.app')

@section('title', 'Akses Ditolak - KursusKu')

@section('content')
<div class="container">
    <div class="error-page">
        <div class="error-code">403</div>
        <h1>Akses Ditolak</h1>
        <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk halaman ini.' }}</p>

        <div class="d-flex justify-content-center gap-2 flex-wrap">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
            @endauth
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Beranda</a>
        </div>
    </div>
</div>
@endsection
