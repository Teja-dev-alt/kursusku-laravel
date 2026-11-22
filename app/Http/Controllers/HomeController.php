<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;

class HomeController extends Controller
{
    public function index()
    {
        $siteName = 'KursusKu UIN';
        $tagline = 'Belajar, daftar, dan kelola kursus dalam satu tempat.';
        $year = date('Y');

        // Statistik dari database
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        // Data katalog lama tetap dipertahankan
        $courses = [
            [
                'code' => 'WEB-01',
                'name' => 'Web Dasar',
                'fee' => 200000,
                'quota' => 30,
                'registered' => 12,
                'start_date' => '2026-09-21',
            ],
            [
                'code' => 'PHP-01',
                'name' => 'PHP Dasar',
                'fee' => 250000,
                'quota' => 30,
                'registered' => 18,
                'start_date' => '2026-09-22',
            ],
            [
                'code' => 'PHP-02',
                'name' => 'PHP Lanjutan',
                'fee' => 300000,
                'quota' => 25,
                'registered' => 24,
                'start_date' => '2026-09-24',
            ],
            [
                'code' => 'LAR-01',
                'name' => 'Laravel Fundamental',
                'fee' => 350000,
                'quota' => 25,
                'registered' => 25,
                'start_date' => '2026-09-28',
            ],
            [
                'code' => 'DB-01',
                'name' => 'MySQL Dasar',
                'fee' => 275000,
                'quota' => 20,
                'registered' => 0,
                'start_date' => '2026-10-01',
            ],
            [
                'code' => 'UI-01',
                'name' => 'UI Web Dasar',
                'fee' => 225000,
                'quota' => 35,
                'registered' => 9,
                'start_date' => '2026-10-03',
            ],
        ];

        return view('home', compact(
            'siteName',
            'tagline',
            'year',
            'courses',
            'totalCourses',
            'openCourses',
            'totalParticipants',
            'totalEnrollments'
        ));
    }
}