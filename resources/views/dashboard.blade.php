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
        ['Lihat Audit Log aktivitas staff', true,  false],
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

        {{-- ============ ADVANCED ANALYTICS (staff) ============ --}}
        @if ($analytics)
            @php
                $kpi = $analytics['kpi'];

                // --- Grafik 1: batang horizontal ---
                $maxCourse = max(1, (int) $analytics['perCourse']->max('enrollments_count'));

                // --- Grafik 2: garis (SVG) ---
                $trend = $analytics['trend'];
                $W = 560; $H = 250; $padL = 36; $padR = 36; $padT = 34; $padB = 44;
                $plotW = $W - $padL - $padR;
                $plotH = $H - $padT - $padB;
                $maxTrend = max(1, max(array_column($trend, 'total')));
                $points = [];
                foreach ($trend as $i => $t) {
                    $points[] = [
                        'x' => round($padL + ($plotW / (count($trend) - 1)) * $i, 1),
                        'y' => round($padT + $plotH - ($t['total'] / $maxTrend) * $plotH, 1),
                        'v' => $t['total'],
                        'l' => $t['label'],
                    ];
                }
                $polyline = implode(' ', array_map(fn ($p) => $p['x'].','.$p['y'], $points));
                $baseY    = $padT + $plotH;
                $area     = $padL.','.$baseY.' '.$polyline.' '.($padL + $plotW).','.$baseY;

                // --- Grafik 3: donut status course ---
                $st      = $analytics['statuses'];
                $stTotal = array_sum($st);
                if ($stTotal > 0) {
                    $a = round($st['open'] / $stTotal * 100, 2);
                    $b = round($a + $st['draft'] / $stTotal * 100, 2);
                    $donutBg = "conic-gradient(#16a34a 0 {$a}%, #f59e0b {$a}% {$b}%, #6b7280 {$b}% 100%)";
                } else {
                    $donutBg = 'var(--soft-bg)';
                }
            @endphp

            <div class="mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                    <div>
                        <span class="an-eyebrow">ADVANCED ANALYTICS</span>
                        <h2 class="an-title">Ringkasan Analitik</h2>
                        <p class="mb-0" style="color: var(--muted)">Seluruh angka dan grafik dihitung langsung dari database.</p>
                    </div>
                    @if ($user->isAdmin())
                        <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary btn-sm">Buka Audit Log</a>
                    @endif
                </div>

                {{-- 4 KPI tambahan --}}
                <div class="an-kpi-row mb-4">
                    <div class="an-kpi">
                        <div class="an-kpi-label">Enrollment Bulan Ini</div>
                        <div class="an-kpi-value" id="kpiMonth">{{ $kpi['this_month'] }}</div>
                    </div>
                    <div class="an-kpi">
                        <div class="an-kpi-label">Course Paling Diminati</div>
                        <div class="an-kpi-value is-text">{{ $kpi['top_course'] }}</div>
                        <div class="an-kpi-note">{{ $kpi['top_total'] }} pendaftar</div>
                    </div>
                    <div class="an-kpi">
                        <div class="an-kpi-label">Rata-rata Enrollment / Course</div>
                        <div class="an-kpi-value">{{ number_format($kpi['average'], 1, ',', '.') }}</div>
                    </div>
                    <div class="an-kpi">
                        <div class="an-kpi-label">Pemakaian Total Kuota</div>
                        <div class="an-kpi-value">{{ number_format($kpi['quota_usage'], 1, ',', '.') }}%</div>
                        <div class="an-kpi-note">dari {{ number_format($kpi['total_quota'], 0, ',', '.') }} kursi</div>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    {{-- Grafik 1 --}}
                    <div class="col-lg-6">
                        <div class="an-card">
                            <h5>Enrollment per Course</h5>
                            <div class="an-sub">Membandingkan jumlah enrollment pada maksimal delapan Course teratas.</div>

                            @forelse ($analytics['perCourse'] as $c)
                                <div class="bar-row">
                                    <div class="bar-meta">
                                        <span>{{ $c->name }}</span>
                                        <strong>{{ $c->enrollments_count }}</strong>
                                    </div>
                                    <div class="bar-track">
                                        <div class="bar-fill" style="width: {{ $c->enrollments_count > 0 ? round($c->enrollments_count / $maxCourse * 100) : 0 }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="an-empty">Belum ada kursus.</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Grafik 2 --}}
                    <div class="col-lg-6">
                        <div class="an-card">
                            <h5>Trend Enrollment 6 Bulan</h5>
                            <div class="an-sub">Perkembangan jumlah pendaftaran berdasarkan waktu.</div>

                            <svg class="line-chart" viewBox="0 0 {{ $W }} {{ $H }}" role="img"
                                 aria-label="Grafik garis trend enrollment 6 bulan terakhir">
                                @for ($g = 0; $g <= 3; $g++)
                                    @php $gy = round($padT + $plotH - ($plotH / 3) * $g, 1); @endphp
                                    <line class="lc-grid" x1="{{ $padL }}" x2="{{ $padL + $plotW }}" y1="{{ $gy }}" y2="{{ $gy }}"></line>
                                @endfor

                                <polygon class="lc-area" points="{{ $area }}"></polygon>
                                <polyline class="lc-line" points="{{ $polyline }}"></polyline>

                                @foreach ($points as $p)
                                    <circle class="lc-dot" cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="5"></circle>
                                    <text class="lc-val" x="{{ $p['x'] }}" y="{{ $p['y'] - 12 }}">{{ $p['v'] }}</text>
                                    <text class="lc-label" x="{{ $p['x'] }}" y="{{ $H - 16 }}">{{ $p['l'] }}</text>
                                @endforeach
                            </svg>
                        </div>
                    </div>

                    {{-- Grafik 3 --}}
                    <div class="col-lg-5">
                        <div class="an-card">
                            <h5>Komposisi Status Course</h5>
                            <div class="an-sub">Perbandingan kursus Open, Draft, dan Closed.</div>

                            <div class="donut-wrap">
                                <div class="donut" style="background: {{ $donutBg }}">
                                    <div class="donut-center">{{ $stTotal }}<small>Course</small></div>
                                </div>
                                <ul class="donut-legend">
                                    <li><span class="dot dot-open"></span> Open <strong>{{ $st['open'] }}</strong></li>
                                    <li><span class="dot dot-draft"></span> Draft <strong>{{ $st['draft'] }}</strong></li>
                                    <li><span class="dot dot-closed"></span> Closed <strong>{{ $st['closed'] }}</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Course hampir penuh --}}
                    <div class="col-lg-7">
                        <div class="an-card">
                            <h5>Course Hampir Penuh</h5>
                            <div class="an-sub">Course open dengan keterisian minimal 80%.</div>

                            @if ($analytics['almostFull']->isEmpty())
                                <div class="an-empty">Belum ada course open yang terisi 80% atau lebih.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table course-table align-middle mb-0">
                                        <thead>
                                            <tr><th>Course</th><th>Terisi</th><th>Keterisian</th></tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($analytics['almostFull'] as $c)
                                                @php $pct = min(100, round($c->enrollments_count / $c->quota * 100)); @endphp
                                                <tr>
                                                    <td>{{ $c->code }} — {{ $c->name }}</td>
                                                    <td>{{ $c->enrollments_count }} / {{ $c->quota }}</td>
                                                    <td>
                                                        <div class="progress-mini {{ $pct < 100 ? 'is-warn' : '' }}"><span style="width: {{ $pct }}%"></span></div>
                                                        <small style="color: var(--muted)">{{ $pct }}%</small>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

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
                            <a class="quick-card" href="{{ route('audit-logs.index') }}">
                                <span class="quick-icon">🧾</span>
                                <span><strong>Audit Log</strong><small>Jejak aktivitas staff (khusus admin)</small></span>
                            </a>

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
