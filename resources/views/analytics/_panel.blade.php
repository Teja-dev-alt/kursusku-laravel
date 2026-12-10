{{-- Panel analitik: 6 KPI + Grafik 1 (Enrollment per Course) + Grafik 2 (Trend Enrollment) --}}
@php
    $kpi = $analytics['kpi'];
    $fmt = fn ($n) => number_format($n, 1, ',', '.');
@endphp

{{-- KPI --}}
<div class="course-summary mb-4">
    <div class="summary-card">
        <div class="summary-icon">📝</div>
        <div>
            <span class="summary-label">Total Enrollment</span>
            <h3>{{ $kpi['total_enrollments'] }}</h3>
        </div>
    </div>

    <div class="summary-card">
        <div class="summary-icon">🏆</div>
        <div>
            <span class="summary-label">Course Paling Diminati</span>
            <h3 class="kpi-text">{{ $kpi['top_course'] }}</h3>
            <span class="trend trend-flat">{{ $kpi['top_course_count'] }} pendaftar</span>
        </div>
    </div>

    <div class="summary-card">
        <div class="summary-icon">📊</div>
        <div>
            <span class="summary-label">Rata-rata Enrollment / Course</span>
            <h3>{{ $fmt($kpi['avg_per_course']) }}</h3>
        </div>
    </div>

    <div class="summary-card">
        <div class="summary-icon">🎯</div>
        <div>
            <span class="summary-label">Pemakaian Total Kuota</span>
            <h3>{{ $fmt($kpi['quota_usage']) }}%</h3>
            <span class="trend trend-flat">enrollment ÷ total kuota</span>
        </div>
    </div>

    <div class="summary-card">
        <div class="summary-icon">🟢</div>
        <div>
            <span class="summary-label">Course Aktif</span>
            <h3>{{ $kpi['active_courses'] }}</h3>
            <span class="trend trend-flat">dari {{ $kpi['total_courses'] }} course</span>
        </div>
    </div>

    <div class="summary-card">
        <div class="summary-icon">📈</div>
        <div>
            <span class="summary-label">Enrollment Bulan Ini</span>
            <h3>{{ $kpi['enroll_this_month'] }}</h3>
            @if ($kpi['growth'] !== null)
                <span class="trend {{ $kpi['growth'] >= 0 ? 'trend-up' : 'trend-down' }}">
                    {{ $kpi['growth'] >= 0 ? '▲' : '▼' }} {{ abs($kpi['growth']) }}% vs bulan lalu
                </span>
            @else
                <span class="trend trend-flat">belum ada pembanding</span>
            @endif
        </div>
    </div>
</div>

{{-- GRAFIK (data dikirim ke Chart.js lewat atribut data-charts) --}}
<div id="analytics" data-charts="{{ json_encode($analytics['charts']) }}">

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="panel-card h-100">
                <h5>Grafik 1 — Enrollment per Course</h5>
                <p class="small mb-3" style="color: var(--muted)">
                    Course mana yang paling diminati (8 teratas, dari pendaftar terbanyak).
                </p>
                <div class="chart-box"><canvas id="chartPerCourse" aria-label="Grafik enrollment per course" role="img"></canvas></div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="panel-card h-100">
                <h5>Grafik 2 — Trend Enrollment</h5>
                <p class="small mb-3" style="color: var(--muted)">
                    Perkembangan jumlah pendaftaran 6 bulan terakhir (terlama ke terbaru).
                </p>
                <div class="chart-box"><canvas id="chartMonthly" aria-label="Grafik trend enrollment" role="img"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="panel-card h-100">
                <h5>Status Course</h5>
                <p class="small mb-3" style="color: var(--muted)">Komposisi course open, draft, dan closed.</p>
                <div class="chart-box"><canvas id="chartStatus" aria-label="Grafik status course" role="img"></canvas></div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="course-table-card h-100">
                <div class="course-table-heading">
                    <div>
                        <h5 class="mb-1">Keterisian Course</h5>
                        <p class="mb-0">Terdaftar, sisa kursi, dan persentase kuota.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table course-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Terdaftar</th>
                                <th>Sisa</th>
                                <th style="min-width: 140px">Keterisian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($analytics['table'] as $course)
                                @php
                                    $pct = $course->quota > 0 ? min(100, (int) round($course->enrollments_count / $course->quota * 100)) : 0;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="course-name">{{ $course->name }}</div>
                                        <small class="course-subtitle">{{ $course->code }}</small>
                                    </td>
                                    <td>{{ $course->enrollments_count }} / {{ $course->quota }}</td>
                                    <td>{{ max(0, $course->quota - $course->enrollments_count) }}</td>
                                    <td>
                                        <div class="d-flex justify-content-between small"><span>{{ $pct }}%</span></div>
                                        <div class="progress-track"><div class="progress-fill" style="width: {{ $pct }}%"></div></div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4" style="color: var(--muted)">Belum ada data course.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
