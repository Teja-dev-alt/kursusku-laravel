<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\AuditLogController;

/*
|--------------------------------------------------------------------------
| Halaman publik (tanpa login)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Registrasi visitor ke Course (publik, tanpa login)
Route::get('/daftar', [PublicRegistrationController::class, 'create'])
    ->name('registration.create');
Route::post('/daftar', [PublicRegistrationController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('registration.store');

// Halaman preview lama (tetap dipertahankan)
Route::get('/pendaftaran', function () {
    $courses = [
        1 => ['name' => 'Web Dasar'],
        2 => ['name' => 'PHP Dasar'],
        3 => ['name' => 'Laravel Dasar'],
    ];

    return view('enrollments.create', compact('courses'));
})->name('enrollments.preview.old');

Route::post('/pendaftaran/preview', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'min:3', 'max:100'],
        'email' => ['required', 'email'],
        'course_id' => ['required', 'integer'],
    ]);

    return back()
        ->with(
            'success',
            'Form lolos validasi. Database akan ditambahkan pada pertemuan berikutnya.'
        )
        ->withInput();
})->name('enrollments.preview');

// Ketersediaan kursi (AJAX) — sekarang dihitung dari database
Route::get('/courses/{course}/availability', function (Course $course) {
    return response()->json([
        'course'    => $course->name,
        'remaining' => $course->remainingSeats(),
        'status'    => $course->status,
    ]);
})->name('courses.availability');

/*
|--------------------------------------------------------------------------
| Autentikasi (hanya untuk tamu / belum login)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/lupa-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'email'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'form'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Semua user yang sudah login (admin, operator, peserta)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| KHUSUS ADMIN  (hak akses penuh)
|   - HAPUS Kursus, HAPUS Peserta, HAPUS Pendaftaran
|   - Kelola akun pengguna & role
|   - Lihat Audit Log aktivitas staff
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');

    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
        ->name('participants.destroy');

    Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])
        ->name('enrollments.destroy');

    Route::get('/pengguna', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/pengguna', [UserManagementController::class, 'store'])->name('users.store');
    Route::put('/pengguna/{user}', [UserManagementController::class, 'update'])->name('users.update');

    // Audit Log aktivitas Admin/Operator (hanya admin yang boleh melihat)
    Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-logs.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN + OPERATOR (staff)
|   - Kursus, Peserta, Pendaftaran: lihat, tambah, ubah
|   - TIDAK BISA menghapus (hapus hanya admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::resource('courses', CourseController::class)
        ->except(['destroy']);

    Route::resource('participants', ParticipantController::class)
        ->except(['destroy']);

    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);
});
