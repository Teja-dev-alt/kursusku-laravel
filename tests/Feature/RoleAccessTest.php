<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian hak akses Admin vs Operator.
 * Jalankan:  php artisan test --filter=RoleAccessTest
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Build Vite tidak diperlukan saat pengujian
        $this->withoutVite();
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create([
            'role'     => $role,
            'status'   => 'active',
            'username' => $role.'_test',
        ]);
    }

    private function course(): Course
    {
        return Course::create([
            'code' => 'TST-01', 'name' => 'Kursus Uji', 'fee' => 1000,
            'quota' => 5, 'start_date' => '2026-12-20', 'status' => 'open',
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/participants')->assertRedirect(route('login'));
        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_role_user_biasa_tidak_boleh_masuk_area_staff(): void
    {
        $this->actingAs($this->userWithRole('user'))
            ->get('/participants')->assertForbidden();
    }

    public function test_operator_boleh_lihat_tambah_ubah_kursus_tetapi_tidak_boleh_hapus(): void
    {
        $operator = $this->userWithRole('operator');
        $course   = $this->course();

        $this->actingAs($operator)->get('/courses')->assertOk();
        $this->actingAs($operator)->get('/courses/'.$course->id)->assertOk();
        $this->actingAs($operator)->get('/courses/create')->assertOk();
        $this->actingAs($operator)->get('/courses/'.$course->id.'/edit')->assertOk();

        // HAPUS: ditolak untuk operator
        $this->actingAs($operator)->delete('/courses/'.$course->id)->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_admin_boleh_crud_kursus(): void
    {
        $admin = $this->userWithRole('admin');
        $course = $this->course();

        $this->actingAs($admin)->get('/courses/create')->assertOk();
        $this->actingAs($admin)->get('/courses/'.$course->id.'/edit')->assertOk();
        $this->actingAs($admin)->delete('/courses/'.$course->id)->assertRedirect();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_operator_boleh_tambah_dan_ubah_participant_tetapi_tidak_hapus(): void
    {
        $operator = $this->userWithRole('operator');
        $p = Participant::create(['name' => 'Peserta Uji', 'email' => 'uji@example.com']);

        $this->actingAs($operator)->get('/participants/create')->assertOk();
        $this->actingAs($operator)->get('/participants/'.$p->id.'/edit')->assertOk();
        $this->actingAs($operator)->put('/participants/'.$p->id, [
            'name' => 'Nama Baru', 'email' => 'uji@example.com',
        ])->assertRedirect();

        $this->assertSame('Nama Baru', $p->fresh()->name);

        $this->actingAs($operator)->delete('/participants/'.$p->id)->assertForbidden();
        $this->assertDatabaseHas('participants', ['id' => $p->id]);
    }

    public function test_admin_boleh_menghapus_participant(): void
    {
        $admin = $this->userWithRole('admin');
        $p = Participant::create(['name' => 'Peserta Uji', 'email' => 'uji@example.com']);

        $this->actingAs($admin)->delete('/participants/'.$p->id)->assertRedirect();
        $this->assertDatabaseMissing('participants', ['id' => $p->id]);
    }

    public function test_hapus_pendaftaran_hanya_admin(): void
    {
        $course = $this->course();
        $p = Participant::create(['name' => 'Peserta Uji', 'email' => 'uji@example.com']);
        $e = Enrollment::create(['participant_id' => $p->id, 'course_id' => $course->id, 'status' => 'registered']);

        $this->actingAs($this->userWithRole('operator'))
            ->delete('/enrollments/'.$e->id)->assertForbidden();
        $this->assertDatabaseHas('enrollments', ['id' => $e->id]);

        $this->actingAs($this->userWithRole('admin'))
            ->delete('/enrollments/'.$e->id)->assertRedirect();
        $this->assertDatabaseMissing('enrollments', ['id' => $e->id]);
    }

    public function test_kelola_pengguna_hanya_admin(): void
    {
        $this->actingAs($this->userWithRole('operator'))->get('/pengguna')->assertForbidden();
        $this->actingAs($this->userWithRole('admin'))->get('/pengguna')->assertOk();
    }

    public function test_tampilan_dashboard_berbeda_per_role(): void
    {
        $this->actingAs($this->userWithRole('admin'))
            ->get('/dashboard')->assertOk()->assertSee('Kelola Pengguna');

        $this->actingAs($this->userWithRole('operator'))
            ->get('/dashboard')->assertOk()->assertDontSee('Kelola Pengguna');
    }
}
