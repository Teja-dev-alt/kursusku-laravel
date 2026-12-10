<nav class="navbar navbar-expand-lg navbar-dark kursusku-navbar">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <span class="brand-symbol">K</span>
            KursusKu UIN
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Buka navigasi"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#katalog">
                        Katalog
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#cara-daftar">
                        Cara Daftar
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('registration.create') }}">
                        Pendaftaran
                    </a>
                </li>

                {{-- MENU KELOLA: hanya untuk admin & operator --}}
                @auth
                    @if (auth()->user()->isStaff())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                Kelola
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end user-dropdown">
                                <li><a class="dropdown-item" href="{{ route('courses.index') }}">Kursus</a></li>
                                <li><a class="dropdown-item" href="{{ route('participants.index') }}">Participant</a></li>
                                <li><a class="dropdown-item" href="{{ route('enrollments.index') }}">Laporan Pendaftaran</a></li>
                                @if (auth()->user()->isAdmin())
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('users.index') }}">Kelola Pengguna</a></li>
                                    <li><a class="dropdown-item" href="{{ route('audit-logs.index') }}">Audit Log</a></li>
                                @endif
                            </ul>
                        </li>
                    @endif
                @endauth

                <li class="nav-item theme-item">
                    <label for="themeSwitcher" class="theme-label">
                        🎨 Tema
                    </label>

                    <select
                        id="themeSwitcher"
                        class="form-select theme-switcher"
                        aria-label="Pilih tema warna"
                    >
                        <option value="blue">🔵 Biru</option>
                        <option value="green">🟢 Hijau</option>
                        <option value="purple">🟣 Ungu</option>
                        <option value="orange">🟠 Oranye</option>
                        <option value="dark">🌙 Gelap</option>
                    </select>
                </li>

                {{-- BELUM LOGIN : tombol Masuk --}}
                @guest
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-nav-login" href="{{ route('login') }}">Masuk</a>
                    </li>
                @endguest

                {{-- SUDAH LOGIN : menu akun + tombol Keluar --}}
                @auth
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle user-menu" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar">{{ auth()->user()->initials }}</span>
                            <span class="user-name">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end user-dropdown">
                            <li class="dropdown-header">
                                <strong>{{ auth()->user()->name }}</strong><br>
                                <small>{{ auth()->user()->email }}</small><br>
                                <small>Role: {{ auth()->user()->role_label }}</small>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item dropdown-logout">Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const themeSwitcher = document.getElementById('themeSwitcher');

    const availableThemes = [
        'blue',
        'green',
        'purple',
        'orange',
        'dark'
    ];

    function applyTheme(theme) {

        if (!availableThemes.includes(theme)) {
            theme = 'blue';
        }

        document.documentElement.setAttribute('data-theme', theme);

        localStorage.setItem('kursusku-theme', theme);

        if (themeSwitcher) {
            themeSwitcher.value = theme;
        }
    }

    const savedTheme = localStorage.getItem('kursusku-theme') || 'blue';

    applyTheme(savedTheme);

    if (themeSwitcher) {
        themeSwitcher.addEventListener('change', function () {
            applyTheme(this.value);
        });
    }

});
</script>
@endpush
