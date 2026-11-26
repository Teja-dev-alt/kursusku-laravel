<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') - KursusKu UIN</title>

    {{-- Terapkan tema tersimpan sebelum halaman tampil (anti kedip) --}}
    <script>
        (function () {
            try {
                document.documentElement.setAttribute(
                    'data-theme',
                    localStorage.getItem('kursusku-theme') || 'blue'
                );
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-body">

<div class="auth-shell">

    {{-- PANEL KIRI : BRANDING --}}
    <aside class="auth-brand">
        <a href="{{ route('home') }}" class="auth-logo">
            <span class="brand-symbol">K</span>
            KursusKu UIN
        </a>

        <div class="auth-brand-body">
            <span class="auth-badge">Platform Pembelajaran Kursus</span>

            <h1>@yield('brand_title', 'Belajar lebih terarah, kapan saja.')</h1>
            <p>@yield('brand_text', 'Masuk untuk mengelola kursus, pendaftaran, dan profil Anda dalam satu tempat yang rapi.')</p>

            <ul class="auth-points">
                <li><span class="tick"><x-icon name="check" :size="14" /></span> Katalog kursus lengkap dan terstruktur</li>
                <li><span class="tick"><x-icon name="check" :size="14" /></span> Pendaftaran peserta cepat dan mudah</li>
                <li><span class="tick"><x-icon name="check" :size="14" /></span> Akun aman dengan password terenkripsi</li>
            </ul>
        </div>

        <div class="auth-float">
            <small>Sedang populer</small>
            <strong>Laravel Fundamental</strong>
            <div class="bar"><span></span></div>
            <small>72% kursi terisi &middot; mulai 28 September</small>
        </div>

        <small class="auth-copy">
            &copy; {{ date('Y') }} KursusKu UIN &middot; Praktikum Pemrograman Web III
        </small>
    </aside>

    {{-- PANEL KANAN : FORM --}}
    <main class="auth-panel">

        <div class="auth-topbar">
            <a href="{{ route('home') }}" class="auth-back">
                <x-icon name="arrow-left" :size="16" /> Kembali ke beranda
            </a>

            <div class="auth-themes" role="group" aria-label="Pilih tema warna">
                <small>Tema</small>
                @foreach (['blue' => 'Biru', 'green' => 'Hijau', 'purple' => 'Ungu', 'orange' => 'Oranye', 'dark' => 'Gelap'] as $key => $label)
                    <button type="button"
                            class="theme-dot dot-{{ $key }}"
                            data-theme-choice="{{ $key }}"
                            title="Tema {{ $label }}"
                            aria-label="Tema {{ $label }}"></button>
                @endforeach
            </div>
        </div>

        <div class="auth-center">
            <div class="auth-card">
                @yield('content')
            </div>
        </div>

        {{-- Navigasi tetap bisa diakses dari halaman login --}}
        <nav class="auth-links" aria-label="Navigasi cepat">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#katalog">Katalog</a>
            <a href="{{ route('enrollments.create') }}">Pendaftaran</a>
            <a href="{{ route('courses.index') }}">Kursus</a>
        </nav>

    </main>
</div>

@stack('scripts')
</body>
</html>
