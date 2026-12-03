@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@php
    // Matriks hak akses (sumber: routes/web.php)
    $matrix = [
        ['Lihat daftar & detail Kursus',   true,  true],
        ['Tambah / ubah Kursus',            true,  true],
        ['Hapus Kursus',                    true,  false],
        ['Lihat & cari Participant',        true,  true],
        ['Tambah / ubah Participant + foto', true, true],
        ['Hapus Participant',               true,  false],
        ['Lihat laporan Pendaftaran',       true,  true],
        ['Tambah Pendaftaran (staff)',      true,  true],
        ['Hapus Pendaftaran',               true,  false],
        ['Kelola akun & role pengguna',     true,  false],
    ];
@endphp

@section('content')
<div class="course-page">
    <div class="container py-5">

        {{-- HERO SAMBUTAN --}}
        <div class="dash-hero mb-4">
            <div class="d-flex align-items-center gap-3">
                <span class="user-avatar lg">{{ $user->initials }}</span>
                <div>
                    <span class="dash-tag">DASHBOARD {{ strtoupper($user->role_label) }}</span>
                    <h1>Halo, {{ \Illuminate\Support\Str::before($user->name, ' ') }}! 👋</h1>
                    <p>Anda masuk sebagai <strong>{{ $user->role_label }}</strong>.
                        @if ($user->isAdmin())
                            Anda memiliki akses penuh ke seluruh data.
                        @elseif ($user->isOperator())
                            Anda dapat melihat, menambah, dan mengubah data, tetapi tidak dapat menghapus.
                        @else
                            Selamat belajar dan berkarya.
                        @endif
                    </p>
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
                <div><span class="summary-label">Participant</span><h3>{{ $stats['participants'] }}</h3></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon">📝</div>
                <div><span class="summary-label">Pendaftaran</span><h3>{{ $stats['enrollments'] }}</h3></div>
            </div>
        </div>

        <div class="row g-4">

            {{-- AKSES CEPAT (berbeda per role) --}}
            <div class="col-lg-8">
                <div class="panel-card h-100">
                    <h5>Akses Cepat</h5>
                    <p class="mb-3">Menu di bawah menyesuaikan role Anda.</p>

                    <div class="quick-grid">
                        <a class="quick-card" href="{{ route('home') }}#katalog">
                            <span class="quick-icon">🗂️</span>
                            <span><strong>Katalog Kursus</strong><small>Lihat kursus tersedia</small></span>
                        </a>

                        <a class="quick-card" href="{{ route('registration.create') }}">
                            <span class="quick-icon">✍️</span>
                            <span><strong>Form Pendaftaran</strong><small>Halaman publik</small></span>
                        </a>

                        @if ($user->isStaff())
                            <a class="quick-card" href="{{ route('courses.index') }}">
                                <span class="quick-icon">📚</span>
                                <span><strong>Data Kursus</strong>
                                    <small>{{ $user->isAdmin() ? 'Tambah, ubah, hapus' : 'Tambah & ubah (tanpa hapus)' }}</small></span>
                            </a>

                            <a class="quick-card" href="{{ route('participants.index') }}">
                                <span class="quick-icon">👥</span>
                                <span><strong>Data Participant</strong>
                                    <small>{{ $user->isAdmin() ? 'Kelola + hapus' : 'Kelola tanpa hapus' }}</small></span>
                            </a>

                            <a class="quick-card" href="{{ route('enrollments.index') }}">
                                <span class="quick-icon">📋</span>
                                <span><strong>Laporan Pendaftaran</strong><small>Pantau peserta</small></span>
                            </a>
                        @endif

                        @if ($user->isAdmin())
                            <a class="quick-card" href="{{ route('users.index') }}">
                                <span class="quick-icon">🔐</span>
                                <span><strong>Kelola Pengguna</strong><small>Akun &amp; role (khusus admin)</small></span>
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
                        <li><span>Role</span><span class="role-pill role-{{ $user->role }}">{{ $user->role_label }}</span></li>
                        <li><span>Status</span><strong>{{ ucfirst($user->status) }}</strong></li>
                        <li><span>Login terakhir</span><strong>{{ $user->last_login_at?->format('d/m/Y H:i') ?? '-' }}</strong></li>
                    </ul>

                    @if ($userStats)
                        <hr>
                        <h6 class="mb-2">Jumlah Akun</h6>
                        <ul class="info-list">
                            <li><span>Administrator</span><strong>{{ $userStats['admin'] }}</strong></li>
                            <li><span>Operator</span><strong>{{ $userStats['operator'] }}</strong></li>
                            <li><span>Peserta</span><strong>{{ $userStats['user'] }}</strong></li>
                        </ul>
                    @endif
                </div>
            </div>

            {{-- PENDAFTARAN TERBARU (staff) --}}
            @if ($user->isStaff())
                <div class="col-12">
                    <div class="course-table-card">
                        <div class="course-table-heading">
                            <div>
                                <h5 class="mb-1">Pendaftaran Terbaru</h5>
                                <p class="mb-0">5 pendaftaran terakhir beserta foto participant.</p>
                            </div>
                            <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table course-table align-middle mb-0">
                                <thead>
                                    <tr><th>Participant</th><th>Kursus</th><th>Waktu</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($recent as $enrollment)
                                        <tr>
                                            <td>
                                                <div class="person-cell">
                                                    <x-avatar :participant="$enrollment->participant" :size="40" />
                                                    <div>
                                                        <div class="person-name">{{ $enrollment->participant->name }}</div>
                                                        <div class="person-email">{{ $enrollment->participant->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $enrollment->course->code }} — {{ $enrollment->course->name }}</td>
                                            <td>{{ $enrollment->created_at?->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center py-4" style="color: var(--muted)">Belum ada pendaftaran.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- MATRIKS HAK AKSES --}}
                <div class="col-12">
                    <div class="panel-card">
                        <h5>Matriks Hak Akses</h5>
                        <p class="mb-3">Perbedaan hak akses nyata antara Admin dan Operator (diterapkan di route dan tombol aksi).</p>

                        <div class="table-responsive">
                            <table class="perm-table">
                                <thead>
                                    <tr>
                                        <th>Aksi</th>
                                        <th class="center">Admin</th>
                                        <th class="center">Operator</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($matrix as [$label, $admin, $operator])
                                        <tr>
                                            <td>{{ $label }}</td>
                                            <td class="center">{!! $admin ? '<span class="perm-yes">✓</span>' : '<span class="perm-no">✗</span>' !!}</td>
                                            <td class="center">{!! $operator ? '<span class="perm-yes">✓</span>' : '<span class="perm-no">✗</span>' !!}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
