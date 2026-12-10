<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'courses'      => Course::count(),
            'open'         => Course::where('status', 'open')->count(),
            'participants' => Participant::count(),
            'enrollments'  => Enrollment::count(),
        ];

        // Pendaftaran terbaru (dengan foto peserta) hanya untuk staff
        $recent = $user->isStaff()
            ? Enrollment::with(['participant', 'course'])->latest()->take(5)->get()
            : collect();

        // Ringkasan akun hanya untuk admin
        $userStats = $user->isAdmin()
            ? [
                'admin'    => User::where('role', 'admin')->count(),
                'operator' => User::where('role', 'operator')->count(),
                'user'     => User::where('role', 'user')->count(),
            ]
            : null;

        // Analitik hanya untuk staff (admin & operator)
        $analytics = $user->isStaff() ? $this->analytics($stats) : null;

        return view('dashboard', compact('user', 'stats', 'recent', 'userStats', 'analytics'));
    }

    /**
     * Seluruh angka & grafik dihitung langsung dari database
     * (tidak ada data statis), sehingga ikut berubah saat data berubah.
     */
    private function analytics(array $stats): array
    {
        $totalEnrollments = $stats['enrollments'];
        $totalCourses     = $stats['courses'];
        $totalQuota       = (int) Course::sum('quota');

        // ---- KPI ----
        $enrollThisMonth = Enrollment::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $topCourse = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->first();

        $kpi = [
            'this_month'  => $enrollThisMonth,
            'top_course'  => ($topCourse && $topCourse->enrollments_count > 0) ? $topCourse->name : 'Belum ada',
            'top_total'   => $topCourse?->enrollments_count ?? 0,
            'average'     => $totalCourses > 0 ? round($totalEnrollments / $totalCourses, 1) : 0,
            'quota_usage' => $totalQuota > 0 ? round($totalEnrollments / $totalQuota * 100, 1) : 0,
            'total_quota' => $totalQuota,
        ];

        // ---- Grafik 1: Enrollment per Course (8 teratas) ----
        $perCourse = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->limit(8)
            ->get(['id', 'code', 'name', 'quota']);

        // ---- Grafik 2: Trend Enrollment 6 bulan terakhir ----
        $start  = now()->startOfMonth()->subMonths(5);
        $driver = DB::connection()->getDriverName();
        $monthExpr = $driver === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $monthly = Enrollment::where('created_at', '>=', $start)
            ->selectRaw("{$monthExpr} as ym, COUNT(*) as total")
            ->groupByRaw($monthExpr)
            ->pluck('total', 'ym');

        $trend = [];
        for ($i = 0; $i < 6; $i++) {
            $month = $start->copy()->addMonths($i);
            $trend[] = [
                'label' => Carbon::instance($month)->locale('id')->translatedFormat('M Y'),
                'total' => (int) ($monthly[$month->format('Y-m')] ?? 0),
            ];
        }

        // ---- Grafik 3: Komposisi status Course ----
        $statusRaw = Course::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statuses = [
            'open'   => (int) ($statusRaw['open'] ?? 0),
            'draft'  => (int) ($statusRaw['draft'] ?? 0),
            'closed' => (int) ($statusRaw['closed'] ?? 0),
        ];

        // ---- Tabel: Course open yang hampir penuh (>= 80%) ----
        $almostFull = Course::where('status', 'open')
            ->withCount('enrollments')
            ->get()
            ->filter(fn (Course $c) => $c->quota > 0 && ($c->enrollments_count / $c->quota) >= 0.8)
            ->sortByDesc(fn (Course $c) => $c->enrollments_count / $c->quota)
            ->values();

        return compact('kpi', 'perCourse', 'trend', 'statuses', 'almostFull');
    }
}
