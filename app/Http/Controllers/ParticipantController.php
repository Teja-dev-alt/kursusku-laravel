<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Data peserta (area staff).
 *  - Admin    : index, show, create, edit, delete
 *  - Operator : index, show, create, edit (TIDAK bisa menghapus)
 */
class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $participants = Participant::withCount('enrollments')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($builder) use ($keyword) {
                    $builder->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalParticipants = Participant::count();
        $withPhoto         = Participant::whereNotNull('photo')->count();

        return view('participants.index', compact(
            'participants', 'keyword', 'totalParticipants', 'withPhoto'
        ));
    }

    public function create()
    {
        return view('participants.form', ['participant' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        unset($data['photo'], $data['remove_photo']);

        $data['email'] = Str::lower(trim($data['email']));

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('participants', 'public');
        }

        Participant::create($data);

        return to_route('participants.index')
            ->with('success', 'Peserta berhasil ditambahkan.');
    }

    public function show(Participant $participant)
    {
        $participant->load(['enrollments.course']);

        return view('participants.show', compact('participant'));
    }

    public function edit(Participant $participant)
    {
        return view('participants.form', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $data = $this->validated($request, $participant);

        $removePhoto = $request->boolean('remove_photo');
        unset($data['photo'], $data['remove_photo']);

        $data['email'] = Str::lower(trim($data['email']));

        if ($request->hasFile('photo')) {
            // Foto diganti: hapus file lama, simpan yang baru
            $participant->deletePhotoFile();
            $data['photo'] = $request->file('photo')->store('participants', 'public');
        } elseif ($removePhoto) {
            // Foto dihapus -> kembali ke default avatar
            $participant->deletePhotoFile();
            $data['photo'] = null;
        }

        $participant->update($data);

        return to_route('participants.show', $participant)
            ->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function destroy(Participant $participant)
    {
        // Pendaftaran milik peserta ikut terhapus (cascade di database)
        $participant->delete();

        return to_route('participants.index')
            ->with('success', 'Peserta berhasil dihapus.');
    }

    private function validated(Request $request, ?Participant $participant = null): array
    {
        return $request->validate([
            'name'  => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required', 'email:rfc', 'max:120',
                Rule::unique('participants', 'email')->ignore($participant?->id),
            ],
            'phone' => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ], [
            'name.required'  => 'Nama wajib diisi.',
            'name.min'       => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah dipakai peserta lain.',
            'phone.regex'    => 'Nomor HP tidak valid (8-20 karakter: angka, +, - atau spasi).',
            'photo.image'    => 'File harus berupa gambar.',
            'photo.mimes'    => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'      => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded' => 'Foto gagal diunggah. Coba file yang lebih kecil (maks. 2 MB).',
        ]);
    }
}
