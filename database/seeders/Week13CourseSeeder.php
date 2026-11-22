<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class Week13CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'code' => 'DS-101',
                'name' => 'Data Science Dasar',
                'description' => 'Pengenalan dasar ilmu data.',
                'fee' => 450000,
                'quota' => 25,
                'start_date' => '2026-11-15',
                'status' => 'open',
            ],
            [
                'code' => 'PY-101',
                'name' => 'Python Fundamental',
                'description' => 'Dasar pemrograman Python.',
                'fee' => 400000,
                'quota' => 25,
                'start_date' => '2026-11-16',
                'status' => 'open',
            ],
            [
                'code' => 'HTML-101',
                'name' => 'HTML dan CSS',
                'description' => 'Dasar pembuatan halaman web.',
                'fee' => 350000,
                'quota' => 30,
                'start_date' => '2026-11-17',
                'status' => 'open',
            ],
            [
                'code' => 'NET-101',
                'name' => 'Jaringan Komputer',
                'description' => 'Pengenalan jaringan komputer.',
                'fee' => 500000,
                'quota' => 20,
                'start_date' => '2026-11-18',
                'status' => 'draft',
            ],
            [
                'code' => 'CYB-101',
                'name' => 'Cyber Security Dasar',
                'description' => 'Pengenalan keamanan siber.',
                'fee' => 550000,
                'quota' => 20,
                'start_date' => '2026-11-19',
                'status' => 'open',
            ],
            [
                'code' => 'UX-101',
                'name' => 'UI UX Design',
                'description' => 'Dasar desain antarmuka.',
                'fee' => 450000,
                'quota' => 25,
                'start_date' => '2026-11-20',
                'status' => 'draft',
            ],
            [
                'code' => 'GIT-101',
                'name' => 'Git dan GitHub',
                'description' => 'Pengelolaan versi kode program.',
                'fee' => 300000,
                'quota' => 30,
                'start_date' => '2026-11-21',
                'status' => 'open',
            ],
            [
                'code' => 'PHP-201',
                'name' => 'PHP Lanjutan',
                'description' => 'Pemrograman PHP tingkat lanjut.',
                'fee' => 500000,
                'quota' => 20,
                'start_date' => '2026-11-22',
                'status' => 'closed',
            ],
            [
                'code' => 'LRV-201',
                'name' => 'Laravel Lanjutan',
                'description' => 'Pengembangan aplikasi Laravel.',
                'fee' => 600000,
                'quota' => 20,
                'start_date' => '2026-11-23',
                'status' => 'open',
            ],
            [
                'code' => 'DB-201',
                'name' => 'Database Lanjutan',
                'description' => 'Pengelolaan database relasional.',
                'fee' => 450000,
                'quota' => 25,
                'start_date' => '2026-11-24',
                'status' => 'draft',
            ],
            [
                'code' => 'API-201',
                'name' => 'REST API Lanjutan',
                'description' => 'Pengembangan layanan REST API.',
                'fee' => 550000,
                'quota' => 20,
                'start_date' => '2026-11-25',
                'status' => 'open',
            ],
            [
                'code' => 'JS-201',
                'name' => 'JavaScript Lanjutan',
                'description' => 'Pemrograman JavaScript tingkat lanjut.',
                'fee' => 500000,
                'quota' => 25,
                'start_date' => '2026-11-26',
                'status' => 'closed',
            ],
            [
                'code' => 'CSS-201',
                'name' => 'CSS Modern',
                'description' => 'Pengembangan tampilan web modern.',
                'fee' => 400000,
                'quota' => 30,
                'start_date' => '2026-11-27',
                'status' => 'open',
            ],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}