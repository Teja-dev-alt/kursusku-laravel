<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

/**
 * Week 16 - melengkapi 13 kursus (>= 10) dengan deskripsi detail,
 * cover, icon, dan video singkat. Aman dijalankan berulang kali.
 *
 *   php artisan db:seed --class=Week16CourseSeeder
 */
class Week16CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['DS-101', 'Data Science Dasar', 450000, 25, '2026-11-15', 'open',
                'Pengenalan alur kerja ilmu data: mengumpulkan, membersihkan, menganalisis, dan memvisualisasikan data. Peserta berlatih membaca dataset nyata dan menyusun kesimpulan sederhana.'],
            ['PY-101', 'Python Fundamental', 400000, 25, '2026-11-16', 'open',
                'Dasar pemrograman Python mulai dari variabel, percabangan, perulangan, fungsi, hingga struktur data. Cocok untuk pemula yang belum pernah menulis program.'],
            ['HTML-101', 'HTML dan CSS', 350000, 30, '2026-11-17', 'open',
                'Membangun halaman web pertama dengan HTML semantik dan CSS. Peserta membuat layout responsif dan menerapkan gaya yang rapi.'],
            ['NET-101', 'Jaringan Komputer', 500000, 20, '2026-11-18', 'draft',
                'Konsep dasar jaringan komputer: model OSI, pengalamatan IP, subnetting, dan perangkat jaringan yang umum digunakan.'],
            ['CYB-101', 'Cyber Security Dasar', 550000, 20, '2026-11-19', 'open',
                'Pengenalan keamanan siber: jenis ancaman, praktik password yang aman, dasar enkripsi, serta cara mengamankan aplikasi web sederhana.'],
            ['UX-101', 'UI UX Design', 450000, 25, '2026-11-20', 'draft',
                'Dasar desain antarmuka dan pengalaman pengguna: riset singkat, wireframe, prototipe, hingga evaluasi kegunaan.'],
            ['GIT-101', 'Git dan GitHub', 300000, 30, '2026-11-21', 'open',
                'Mengelola versi kode program dengan Git: commit, branch, merge, dan kolaborasi melalui GitHub.'],
            ['PHP-201', 'PHP Lanjutan', 500000, 20, '2026-11-22', 'closed',
                'Pemrograman PHP tingkat lanjut: OOP, namespace, Composer, penanganan error, dan praktik penulisan kode yang bersih.'],
            ['LRV-201', 'Laravel Lanjutan', 600000, 20, '2026-11-23', 'open',
                'Pengembangan aplikasi Laravel: Eloquent relations, middleware, form request, autentikasi, dan upload file.'],
            ['DB-201', 'Database Lanjutan', 450000, 25, '2026-11-24', 'draft',
                'Pengelolaan database relasional: normalisasi, relasi antar tabel, join, indeks, dan optimasi query.'],
            ['API-201', 'REST API Lanjutan', 550000, 20, '2026-11-25', 'open',
                'Merancang dan membangun layanan REST API: routing, validasi, format respons JSON, serta pengujian endpoint.'],
            ['JS-201', 'JavaScript Lanjutan', 500000, 25, '2026-11-26', 'closed',
                'JavaScript tingkat lanjut: asynchronous (Promise, async/await), modul ES, manipulasi DOM, dan pemanggilan API.'],
            ['CSS-201', 'CSS Modern', 400000, 30, '2026-11-27', 'open',
                'Pengembangan tampilan web modern dengan Flexbox, Grid, variabel CSS, dan teknik tema warna.'],
        ];

        foreach ($courses as [$code, $name, $fee, $quota, $start, $status, $description]) {
            $course = Course::firstOrNew(['code' => $code]);

            // Data dasar hanya diisi jika kursus baru; kursus lama tidak ditimpa
            if (! $course->exists) {
                $course->fill([
                    'name'       => $name,
                    'fee'        => $fee,
                    'quota'      => $quota,
                    'start_date' => $start,
                    'status'     => $status,
                ]);
            }

            // Detail & media dilengkapi (hanya bila belum diisi manual oleh admin)
            $course->description = $course->description && strlen($course->description) > 60
                ? $course->description
                : $description;

            $course->cover_path = $course->cover_path ?: "assets/images/courses/covers/{$code}.svg";
            $course->icon_path  = $course->icon_path  ?: "assets/images/courses/icons/{$code}.svg";
            $course->video_path = $course->video_path ?: "assets/video/courses/{$code}.mp4";

            $course->save();
        }
    }
}
