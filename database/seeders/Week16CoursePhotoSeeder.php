<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Membuat gambar sampul contoh untuk kursus yang belum punya foto,
 * supaya halaman Kursus dan Beranda langsung menampilkan foto.
 * Foto asli tetap bisa diunggah lewat form Tambah / Edit Kursus.
 *
 *   php artisan db:seed --class=Week16CoursePhotoSeeder
 */
class Week16CoursePhotoSeeder extends Seeder
{
    public function run(): void
    {
        $palette = [
            ['#2563eb', '#1e3a8a'],
            ['#16a34a', '#14532d'],
            ['#7c3aed', '#4c1d95'],
            ['#ea580c', '#7c2d12'],
            ['#0891b2', '#164e63'],
            ['#db2777', '#831843'],
        ];

        foreach (Course::orderBy('id')->get() as $i => $course) {
            if ($course->has_image) {
                continue;
            }

            [$from, $to] = $palette[$i % count($palette)];

            $code = htmlspecialchars($course->code, ENT_XML1 | ENT_QUOTES);
            $name = htmlspecialchars(Str::limit($course->name, 30, ''), ENT_XML1 | ENT_QUOTES);

            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 480" width="800" height="480">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$from}"/>
      <stop offset="1" stop-color="{$to}"/>
    </linearGradient>
  </defs>
  <rect width="800" height="480" fill="url(#g)"/>
  <circle cx="680" cy="80" r="130" fill="#ffffff" fill-opacity=".10"/>
  <circle cx="90" cy="430" r="160" fill="#ffffff" fill-opacity=".08"/>
  <text x="60" y="110" font-family="Arial, Helvetica, sans-serif" font-size="26" letter-spacing="4" fill="#ffffff" opacity=".8">KURSUSKU UIN</text>
  <text x="60" y="290" font-family="Arial, Helvetica, sans-serif" font-size="120" font-weight="bold" fill="#ffffff">{$code}</text>
  <text x="60" y="360" font-family="Arial, Helvetica, sans-serif" font-size="40" fill="#ffffff" opacity=".92">{$name}</text>
</svg>
SVG;

            $path = 'courses/cover-'.Str::slug($course->code).'.svg';

            Storage::disk('public')->put($path, $svg);

            $course->image = $path;
            $course->saveQuietly();
        }
    }
}
