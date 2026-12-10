@extends('layouts.app')

@section('title', 'Dashboard Analitik - KursusKu')

@section('content')
<div class="course-page">
    <div class="container py-5">

        <div class="course-heading mb-4">
            <div>
                <span class="course-eyebrow">ANALYTICS</span>
                <h1 class="course-title mt-2">Dashboard Analitik</h1>
                <p class="course-description mb-0">
                    Membaca kondisi KursusKu berdasarkan data sebenarnya dari database.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
        </div>

        @include('analytics._panel')

    </div>
</div>
@endsection
