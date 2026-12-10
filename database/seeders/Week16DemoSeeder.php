<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Database\Seeder;

/**
 * Data contoh supaya grafik analitik tidak kosong:
 * 15 participant dengan pendaftaran tersebar dalam 6 bulan terakhir.
 * Aman dijalankan berulang kali (tidak membuat data ganda).
 *
 *   php artisan db:seed --class=Week16DemoSeeder
 */
class Week16DemoSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::where('status', 'open')->orderBy('id')->get();

        if ($courses->isEmpty()) {
            $this->command?->warn('Belum ada kursus open. Jalankan dulu: php artisan db:seed --class=Week13CourseSeeder');

            return;
        }

        $names = [
            'Andi Pratama', 'Budi Santoso', 'Citra Lestari', 'Dewi Anggraini', 'Eko Prasetyo',
            'Fitri Handayani', 'Gilang Ramadhan', 'Hana Permata', 'Irfan Maulana', 'Jihan Salsabila',
            'Kevin Saputra', 'Lia Marlina', 'Mulyadi', 'Nadia Putri', 'Oka Wijaya',
        ];

        foreach ($names as $i => $name) {
            $participant = Participant::firstOrCreate(
                ['email' => 'demo'.($i + 1).'@kursusku.test'],
                ['name' => $name, 'phone' => '0812345678'.str_pad((string) $i, 2, '0', STR_PAD_LEFT)]
            );

            // Setiap participant mendaftar ke 1-2 kursus pada bulan berbeda
            foreach ([0, 1 + ($i % 2)] as $step => $offset) {
                if ($step === 1 && $i % 3 === 0) {
                    continue;
                }

                $course = $courses[($i + $offset * 2) % $courses->count()];

                $exists = Enrollment::where('participant_id', $participant->id)
                    ->where('course_id', $course->id)
                    ->exists();

                if ($exists || $course->isFull()) {
                    continue;
                }

                $date = now()
                    ->startOfMonth()
                    ->subMonthsNoOverflow(($i + $step * 2) % 6)
                    ->addDays(($i * 5 + $step * 3) % 24)
                    ->setTime(9 + ($i % 8), 15);

                // Jangan membuat tanggal di masa depan (bulan berjalan)
                if ($date->gt(now())) {
                    $date = now()->subDay();
                }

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
