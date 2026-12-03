<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pengujian sesuai tabel "Pengujian / Hasil yang Diharapkan" pada soal UAS.
 * Jalankan:  php artisan test --filter=PublicRegistrationTest
 */
class PublicRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Build Vite tidak diperlukan saat pengujian
        $this->withoutVite();
    }

    private function course(string $status = 'open', string $code = 'WEB-01'): Course
    {
        return Course::create([
            'code'       => $code,
            'name'       => 'Kursus '.$code,
            'fee'        => 100000,
            'quota'      => 10,
            'start_date' => '2026-12-20',
            'status'     => $status,
        ]);
    }

    private function payload(Course $course, array $override = []): array
    {
        return array_merge([
            'course_id' => $course->id,
            'name'      => 'Budi Santoso',
            'email'     => 'budi@example.com',
            'phone'     => '081234567890',
        ], $override);
    }

    public function test_visitor_membuka_form_tanpa_login(): void
    {
        $this->get('/daftar')->assertOk()->assertSee('Formulir Pendaftaran');
    }

    public function test_visitor_mendaftar_course_open_berhasil(): void
    {
        $course = $this->course('open');

        $this->post('/daftar', $this->payload($course))
            ->assertRedirect(route('registration.create'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('participants', ['email' => 'budi@example.com']);
        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_visitor_mencoba_course_closed_ditolak(): void
    {
        $closed = $this->course('closed', 'CLS-01');

        $this->post('/daftar', $this->payload($closed))
            ->assertSessionHasErrors('course_id');

        $this->assertDatabaseCount('participants', 0);
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_validasi_server_nama_email_hp_wajib(): void
    {
        $course = $this->course();

        $this->post('/daftar', ['course_id' => $course->id])
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->post('/daftar', $this->payload($course, ['email' => 'bukan-email']))
            ->assertSessionHasErrors('email');
    }

    public function test_email_baru_membuat_participant_baru(): void
    {
        $course = $this->course();

        $this->post('/daftar', $this->payload($course));

        $this->assertSame(1, Participant::count());
    }

    public function test_email_lama_memakai_participant_lama(): void
    {
        $a = $this->course('open', 'A-01');
        $b = $this->course('open', 'B-01');

        $this->post('/daftar', $this->payload($a));
        $this->post('/daftar', $this->payload($b, ['name' => 'Nama Lain']));

        $this->assertSame(1, Participant::count());       // tidak dibuat ulang
        $this->assertSame(2, Enrollment::count());        // tetapi 2 pendaftaran
        $this->assertSame('Budi Santoso', Participant::first()->name);
    }

    public function test_course_yang_sama_dua_kali_ditolak(): void
    {
        $course = $this->course();

        $this->post('/daftar', $this->payload($course));
        $this->post('/daftar', $this->payload($course))
            ->assertSessionHasErrors('email');

        $this->assertSame(1, Enrollment::count());
    }

    public function test_upload_jpg_dan_png_berhasil(): void
    {
        Storage::fake('public');
        $course = $this->course();

        $this->post('/daftar', $this->payload($course, [
            'photo' => UploadedFile::fake()->image('foto.jpg', 300, 300),
        ]))->assertSessionHasNoErrors();

        Storage::disk('public')->assertExists(Participant::first()->photo);

        $this->post('/daftar', $this->payload($course, [
            'name'  => 'Siti Aminah',
            'email' => 'siti@example.com',
            'photo' => UploadedFile::fake()->image('foto.png', 300, 300),
        ]))->assertSessionHasNoErrors();

        $this->assertSame(2, Participant::whereNotNull('photo')->count());
    }

    public function test_upload_file_bukan_gambar_ditolak(): void
    {
        Storage::fake('public');
        $course = $this->course();

        $this->post('/daftar', $this->payload($course, [
            'photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('photo');

        $this->assertDatabaseCount('participants', 0);
    }

    public function test_foto_participant_diganti_foto_baru_tampil(): void
    {
        Storage::fake('public');
        $a = $this->course('open', 'A-01');
        $b = $this->course('open', 'B-01');

        $this->post('/daftar', $this->payload($a, ['photo' => UploadedFile::fake()->image('lama.jpg')]));
        $lama = Participant::first()->photo;

        $this->post('/daftar', $this->payload($b, ['photo' => UploadedFile::fake()->image('baru.png')]));
        $baru = Participant::first()->photo;

        $this->assertNotSame($lama, $baru);
        Storage::disk('public')->assertMissing($lama);   // file lama dihapus
        Storage::disk('public')->assertExists($baru);    // file baru tersimpan
    }

    public function test_participant_tanpa_foto_memakai_default_avatar(): void
    {
        $participant = Participant::create(['name' => 'Tanpa Foto', 'email' => 'x@example.com']);

        $this->assertStringContainsString('default-avatar.svg', $participant->photo_url);
    }

    public function test_admin_membuka_data_participant_foto_tampil(): void
    {
        Storage::fake('public');
        $course = $this->course();
        $this->post('/daftar', $this->payload($course, ['photo' => UploadedFile::fake()->image('foto.jpg')]));

        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active', 'username' => 'adm']);

        $this->actingAs($admin)
            ->get('/participants')
            ->assertOk()
            ->assertSee('storage/'.Participant::first()->photo, false);
    }
}
