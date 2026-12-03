<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Pendaftaran publik: visitor mendaftar ke Course tanpa login.
 */
class PublicRegistrationController extends Controller
{
    public function create(Request $request)
    {
        // Hanya kursus berstatus open yang bisa dipilih visitor
        $courses = Course::where('status', 'open')->orderBy('name')->get();

        // Boleh dipilih lewat tautan: /daftar?course=3
        $selected = $request->query('course');

        return view('registration.create', compact('courses', 'selected'));
    }

    public function store(Request $request): RedirectResponse
    {
        // 1) VALIDASI DI SERVER (bukan hanya atribut required di HTML)
        $data = $request->validate([
            'course_id' => [
                'required',
                'integer',
                Rule::exists('courses', 'id')->where('status', 'open'),
            ],
            'name'  => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:120'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'course_id.required' => 'Silakan pilih kursus.',
            'course_id.integer'  => 'Kursus tidak valid.',
            'course_id.exists'   => 'Kursus tidak ditemukan atau pendaftaran sudah ditutup.',
            'name.required'      => 'Nama wajib diisi.',
            'name.min'           => 'Nama minimal 3 karakter.',
            'name.max'           => 'Nama maksimal 100 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'phone.required'     => 'Nomor HP wajib diisi.',
            'phone.regex'        => 'Nomor HP tidak valid (8-20 karakter: angka, +, - atau spasi).',
            'photo.image'        => 'File harus berupa gambar.',
            'photo.mimes'        => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded'     => 'Foto gagal diunggah. Coba file yang lebih kecil (maks. 2 MB).',
        ]);

        $email    = Str::lower(trim($data['email']));
        $newPhoto = null;

        try {
            $result = DB::transaction(function () use ($request, $data, $email, &$newPhoto) {
                // Kunci baris kursus supaya pengecekan kuota aman
                $course = Course::lockForUpdate()->findOrFail($data['course_id']);

                if (! $course->isOpen()) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Pendaftaran kursus ini sudah ditutup.',
                    ]);
                }

                // 2) EMAIL: peserta lama dipakai ulang, peserta baru dibuat
                $participant = Participant::where('email', $email)->first();
                $isNew = $participant === null;

                // 3) TOLAK pendaftaran ganda pada kursus yang sama
                if (! $isNew && Enrollment::where('participant_id', $participant->id)
                        ->where('course_id', $course->id)->exists()) {
                    throw ValidationException::withMessages([
                        'email' => 'Email ini sudah terdaftar pada kursus tersebut.',
                    ]);
                }

                // Kuota penuh
                if ($course->isFull()) {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kuota kursus ini sudah penuh.',
                    ]);
                }

                // 4) FOTO (opsional): simpan file baru, hapus file lama bila diganti
                if ($request->hasFile('photo')) {
                    $newPhoto = $request->file('photo')->store('participants', 'public');
                }

                if ($isNew) {
                    $participant = Participant::create([
                        'name'  => $data['name'],
                        'email' => $email,
                        'phone' => $data['phone'],
                        'photo' => $newPhoto,
                    ]);
                } else {
                    if ($newPhoto) {
                        $participant->deletePhotoFile();   // foto lama dihapus
                        $participant->photo = $newPhoto;   // foto baru dipakai
                    }
                    if (blank($participant->phone)) {
                        $participant->phone = $data['phone'];
                    }
                    $participant->save();
                }

                $enrollment = Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id'      => $course->id,
                    'status'         => 'registered',
                ]);

                return compact('participant', 'course', 'enrollment', 'isNew');
            });
        } catch (\Throwable $e) {
            // Transaksi gagal -> buang file yang sempat tersimpan
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $e;
        }

        return redirect()
            ->route('registration.create')
            ->with('registered', [
                'name'        => $result['participant']->name,
                'email'       => $result['participant']->email,
                'course'      => $result['course']->code.' — '.$result['course']->name,
                'is_new'      => $result['isNew'],
                'photo_url'   => $result['participant']->photo_url,
                'initials'    => $result['participant']->initials,
            ]);
    }
}
