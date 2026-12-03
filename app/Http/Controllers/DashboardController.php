<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Http\Request;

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

        return view('dashboard', compact('user', 'stats', 'recent', 'userStats'));
    }
}
