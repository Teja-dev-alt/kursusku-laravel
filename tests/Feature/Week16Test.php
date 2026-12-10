<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pengujian Week 16: Audit Log, detail kursus (cover/icon), dan dashboard analitik.
 * Jalankan:  php artisan test --filter=Week16Test
 */
class Week16Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create([
            'name'     => ucfirst($role).' Uji',
            'role'     => $role,
            'status'   => 'active',
            'username' => $role.'_w16',
        ]);
    }

    private function courseData(array $override = []): array
    {
        return array_merge([
            'code' => 'W16-01', 'name' => 'Kursus Week 16', 'description' => 'Deskripsi awal.',
            'fee' => 100000, 'quota' => 10, 'start_date' => '2026-12-20', 'status' => 'open',
        ], $override);
    }

    public function test_admin_membuat_course_tercatat_create(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)->post('/courses', $this->courseData())->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id, 'user_name' => $admin->name, 'user_role' => 'admin',
            'action'  => 'CREATE', 'module' => 'Course',
        ]);
    }

    public function test_operator_mengubah_participant_tercatat_update_dengan_nama_operator(): void
    {
        $operator = $this->userWithRole('operator');
        $participant = Participant::create(['name' => 'Alya Rahma', 'email' => 'alya@test.id']);

        $this->actingAs($operator)->put("/participants/{$participant->id}", [
            'name' => 'Alya Rahma Putri', 'email' => 'alya@test.id',
        ])->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'user_name' => $operator->name, 'user_role' => 'operator',
            'action' => 'UPDATE', 'module' => 'Participant', 'record_id' => $participant->id,
        ]);
    }

    public function test_admin_menghapus_data_tercatat_delete(): void
    {
        $admin = $this->userWithRole('admin');
        $course = Course::create($this->courseData());

        $this->actingAs($admin)->delete("/courses/{$course->id}")->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'DELETE', 'module' => 'Course', 'record_id' => $course->id,
        ]);
    }

    public function test_enrollment_oleh_staff_tercatat(): void
    {
        $admin = $this->userWithRole('admin');
        $course = Course::create($this->courseData());
        $participant = Participant::create(['name' => 'Bima', 'email' => 'bima@test.id']);

        $this->actingAs($admin)->post('/enrollments', [
            'participant_id' => $participant->id, 'course_id' => $course->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('audit_logs', ['action' => 'CREATE', 'module' => 'Enrollment']);
    }

    public function test_pendaftaran_publik_tanpa_login_tidak_masuk_audit_log(): void
    {
        $course = Course::create($this->courseData());

        $this->post('/daftar', [
            'course_id' => $course->id, 'name' => 'Pengunjung Baru',
            'email' => 'visitor@test.id', 'phone' => '081234567890',
        ]);

        $this->assertSame(0, AuditLog::count());
    }

    public function test_hanya_admin_boleh_membuka_audit_log_dan_filter_bekerja(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)->post('/courses', $this->courseData());
        $course = Course::first();
        $this->actingAs($admin)->put("/courses/{$course->id}", $this->courseData(['name' => 'Nama Baru']));

        $this->actingAs($admin)->get('/audit-log?action=UPDATE')
            ->assertOk()
            ->assertSee('Memperbarui Course W16-01 - Nama Baru.')
            ->assertDontSee('Menambahkan Course W16-01');

        $this->actingAs($this->userWithRole('operator'))->get('/audit-log')->assertForbidden();
    }

    public function test_edit_course_menyimpan_deskripsi_cover_dan_icon(): void
    {
        Storage::fake('public');
        $operator = $this->userWithRole('operator');
        $course = Course::create($this->courseData());

        $this->actingAs($operator)->put("/courses/{$course->id}", $this->courseData([
            'description' => 'Deskripsi baru yang lebih lengkap.',
            'cover' => UploadedFile::fake()->image('cover.jpg', 1200, 630),
            'icon'  => UploadedFile::fake()->image('icon.png', 256, 256),
        ]))->assertRedirect();

        $course->refresh();

        $this->assertSame('Deskripsi baru yang lebih lengkap.', $course->description);
        Storage::disk('public')->assertExists($course->cover_path);
        Storage::disk('public')->assertExists($course->icon_path);

        $this->actingAs($operator)->get("/courses/{$course->id}")
            ->assertOk()->assertSee('Deskripsi baru yang lebih lengkap.');
    }

    public function test_dashboard_menampilkan_analitik_dari_database(): void
    {
        $admin = $this->userWithRole('admin');
        $course = Course::create($this->courseData(['name' => 'Kursus Terlaris']));
        $p1 = Participant::create(['name' => 'Satu', 'email' => 'satu@test.id']);
        $p2 = Participant::create(['name' => 'Dua', 'email' => 'dua@test.id']);

        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()->assertSee('Enrollment Bulan Ini')->assertSee('Belum ada');

        Enrollment::create(['participant_id' => $p1->id, 'course_id' => $course->id, 'status' => 'registered']);
        Enrollment::create(['participant_id' => $p2->id, 'course_id' => $course->id, 'status' => 'registered']);

        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()->assertSee('Kursus Terlaris')->assertSee('2 pendaftar');
    }
}
