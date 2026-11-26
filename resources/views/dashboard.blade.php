@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
<div class="course-page">
    <div class="container py-5">

        {{-- HERO SAMBUTAN --}}
        <div class="dash-hero mb-4">
            <div class="d-flex align-items-center gap-3">
                <span class="user-avatar lg">{{ $user->initials }}</span>
                <div>
                    <span class="dash-tag">DASHBOARD</span>
                    <h1>Halo, {{ \Illuminate\Support\Str::before($user->name, ' ') }}! 👋</h1>
                    <p>Anda masuk sebagai <strong>{{ $user->role_label }}</strong>. Selamat belajar dan berkarya.</p>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('profile.edit') }}" class="btn btn-light fw-semibold">Profil Saya</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light fw-semibold">Keluar</button>
                </form>
            </div>
        </div>

        {{-- RINGKASAN DATA --}}
        <div class="course-summary mb-4">
            <div class="summary-card">
                <div class="summary-icon">📚</div>
                <div><span class="summary-label">Total Kursus</span><h3>{{ $stats['courses'] }}</h3></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon">🟢</div>
                <div><span class="summary-label">Kursus Open</span><h3>{{ $stats['open'] }}</h3></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon">👥</div>
                <div><span class="summary-label">Peserta</span><h3>{{ $stats['participants'] }}</h3></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon">📝</div>
                <div><span class="summary-label">Pendaftaran</span><h3>{{ $stats['enrollments'] }}</h3></div>
            </div>
        </div>

        <div class="row g-4">

            {{-- AKSES CEPAT --}}
            <div class="col-lg-8">
                <div class="panel-card h-100">
                    <h5>Akses Cepat</h5>
                    <p class="mb-3">Semua fitur KursusKu tetap bisa Anda buka dari sini.</p>

                    <div class="quick-grid">
                        <a class="quick-card" href="{{ route('home') }}#katalog">
                            <span class="quick-icon">🗂️</span>
                            <span><strong>Katalog Kursus</strong><small>Lihat kursus tersedia</small></span>
                        </a>

                        <a class="quick-card" href="{{ route('enrollments.create') }}">
                            <span class="quick-icon">✍️</span>
                            <span><strong>Daftar Kursus</strong><small>Isi form pendaftaran</small></span>
                        </a>

                        <a class="quick-card" href="{{ route('enrollments.index') }}">
                            <span class="quick-icon">📋</span>
                            <span><strong>Data Pendaftaran</strong><small>Pantau peserta</small></span>
                        </a>

                        @if ($user->isAdmin())
                            <a class="quick-card" href="{{ route('courses.index') }}">
                                <span class="quick-icon">⚙️</span>
                                <span><strong>Kelola Kursus</strong><small>Tambah, ubah, hapus</small></span>
                            </a>
                        @endif

                        <a class="quick-card" href="{{ route('profile.edit') }}">
                            <span class="quick-icon">👤</span>
                            <span><strong>Profil Saya</strong><small>Ubah data &amp; password</small></span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- RINGKASAN AKUN --}}
            <div class="col-lg-4">
                <div class="panel-card h-100">
                    <h5>Ringkasan Akun</h5>

                    <ul class="info-list mt-3">
                        <li><span>Username</span><strong>{{ $user->username ?? '-' }}</strong></li>
                        <li><span>Email</span><strong>{{ $user->email }}</strong></li>
                        <li><span>Role</span><span class="role-badge">{{ $user->role_label }}</span></li>
                        <li><span>Status</span><strong>{{ ucfirst($user->status) }}</strong></li>
                        <li><span>Login terakhir</span><strong>{{ $user->last_login_at?->format('d/m/Y H:i') ?? '-' }}</strong></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
