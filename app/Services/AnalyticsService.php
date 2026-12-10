<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Data dashboard analitik. SEMUA angka berasal dari query database
 * (COUNT, SUM, GROUP BY, ORDER BY), tidak ada angka yang ditulis manual.
 */
class AnalyticsService
{
    public function data(): array
    {
        $now       = now();
        $thisMonth = $now->copy()->startOfMonth();
        $lastMonth = $now->copy()->subMonthNoOverflow()->startOfMonth();

        /* ---------- Query dasar ---------- */
        $totalEnrollments = Enrollment::count();                          // COUNT
        $totalCourses     = Course::count();                              // COUNT
        $activeCourses    = Course::where('status', 'open')->count();     // COUNT + WHERE
        $totalQuota       = (int) Course::sum('quota');                   // SUM

        // Enrollment per course: GROUP BY (withCount) + ORDER BY terbesar + LIMIT
        $perCourse = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->limit(8)
            ->get();

        $top = $perCourse->first();

        $enrollThis = Enrollment::where('created_at', '>=', $thisMonth)->count();
        $enrollLast = Enrollment::whereBetween('created_at', [$lastMonth, $thisMonth])->count();

        /* ---------- 6 KPI ---------- */
        $kpi = [
            'total_enrollments' => $totalEnrollments,
            'top_course'        => ($top && $top->enrollments_count > 0) ? $top->name : '-',
            'top_course_count'  => $top?->enrollments_count ?? 0,
            'avg_per_course'    => $totalCourses > 0 ? round($totalEnrollments / $totalCourses, 1) : 0.0,
            'quota_usage'       => $totalQuota > 0 ? round($totalEnrollments / $totalQuota * 100, 1) : 0.0,
            'active_courses'    => $activeCourses,
            'total_courses'     => $totalCourses,
            'enroll_this_month' => $enrollThis,
            'growth'            => $enrollLast > 0 ? (int) round(($enrollThis - $enrollLast) / $enrollLast * 100) : null,
        ];

        /* ---------- Grafik 1: Enrollment per Course ---------- */
        $chartCourses = [
            'labels' => $perCourse->map(fn ($c) => Str::limit($c->name, 24))->all(),
            'data'   => $perCourse->pluck('enrollments_count')->map(fn ($n) => (int) $n)->all(),
        ];

        /* ---------- Grafik 2: Trend Enrollment 6 bulan (kronologis) ---------- */
        $months = collect(range(5, 0))->map(
            fn (int $i) => $now->copy()->startOfMonth()->subMonthsNoOverflow($i)
        );

        // GROUP BY bulan-tahun langsung di database
        $monthExpr = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $perMonth = Enrollment::query()
            ->where('created_at', '>=', $months->first())
            ->selectRaw("{$monthExpr} as ym, COUNT(*) as total")
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym');

        $chartMonthly = [
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M Y'))->all(),
            'data'   => $months->map(fn ($m) => (int) ($perMonth[$m->format('Y-m')] ?? 0))->all(),
        ];

        /* ---------- Grafik tambahan: status course ---------- */
        $statusCounts = Course::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $chartStatus = [
            'labels' => ['Open', 'Draft', 'Closed'],
            'data'   => [
                (int) ($statusCounts['open'] ?? 0),
                (int) ($statusCounts['draft'] ?? 0),
                (int) ($statusCounts['closed'] ?? 0),
            ],
        ];

        return [
            'kpi'    => $kpi,
            'charts' => [
                'perCourse' => $chartCourses,
                'monthly'   => $chartMonthly,
                'status'    => $chartStatus,
            ],
            'table'  => $perCourse,
        ];
    }
}
