<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Database\Seeder;

/**
 * OPSIONAL - data contoh agar grafik dashboard tidak kosong saat demo.
 * Peserta bertanda email @demo.kursusku.test dan pendaftaran disebar
 * pada 6 bulan terakhir. Aman dijalankan berulang kali.
 *
 *   php artisan db:seed --class=Week16DemoDataSeeder
 */
class Week16DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Alya Rahma', 'Bima Pratama', 'Citra Nabila', 'Dimas Saputra', 'Eka Putri',
            'Fajar Ramadhan', 'Gita Lestari', 'Hendra Wijaya', 'Indah Permata', 'Joko Santoso',
            'Kirana Dewi', 'Lukman Hakim', 'Maya Anggraini', 'Naufal Akbar',
        ];

        $participants = [];
        foreach ($names as $i => $name) {
            $email = strtolower(str_replace(' ', '.', $name)).'@demo.kursusku.test';

            $participants[] = Participant::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'phone' => '0812000'.str_pad((string) ($i + 10), 4, '0', STR_PAD_LEFT)]
            );
        }

        $courses = Course::whereIn('status', ['open', 'closed'])->orderBy('code')->get();

        if ($courses->isEmpty()) {
            return;
        }

        // Rencana: [indeks peserta, indeks course, berapa bulan lalu, tanggal]
        // Pola dibuat naik-turun supaya grafik trend terlihat bermakna.
        $plan = [
            [0, 0, 5, 6],  [1, 1, 5, 12],
            [2, 0, 4, 3],  [3, 2, 4, 10], [4, 1, 4, 21],
            [5, 3, 3, 5],  [6, 0, 3, 9],  [7, 2, 3, 14], [8, 4, 3, 22], [9, 1, 3, 27],
            [10, 3, 2, 2], [11, 0, 2, 11],
            [12, 1, 1, 7], [13, 2, 1, 15], [0, 3, 1, 18], [1, 4, 1, 24], [2, 5, 1, 26], [3, 0, 1, 28],
            [4, 2, 0, 1],  [5, 4, 0, 2],  [6, 3, 0, 3],  [7, 0, 0, 4],  [8, 1, 0, 5],
        ];

        foreach ($plan as [$p, $c, $monthsAgo, $day]) {
            $participant = $participants[$p];
            $course      = $courses[$c % $courses->count()];

            // Jangan melewati batas kuota
            if (! Enrollment::where('participant_id', $participant->id)
                    ->where('course_id', $course->id)->exists()
                && $course->enrollments()->count() < $course->quota) {

                $date = now()->startOfMonth()->subMonths($monthsAgo)
                    ->addDays(min($day, 27) - 1)
                    ->setTime(9 + ($p % 8), 15);

                // Tidak ada user yang login saat seeding -> tidak masuk Audit Log
                $enrollment = new Enrollment([
                    'participant_id' => $participant->id,
                    'course_id'      => $course->id,
                    'status'         => 'registered',
                ]);
                $enrollment->created_at = $date;
                $enrollment->updated_at = $date;
                $enrollment->save();
            }
        }
    }
}
