@extends('layouts.app')

@php $isEdit = $participant !== null; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah').' Participant - KursusKu')

@section('content')
<div class="container py-5" style="max-width: 820px">

    <div class="page-hero">
        <div class="hero-eyebrow">KURSUSKU / PARTICIPANT</div>
        <h1 class="h3 fw-bold mb-2">{{ $isEdit ? 'Edit Participant' : 'Tambah Participant' }}</h1>
        <p class="mb-0 opacity-75">
            {{ $isEdit ? 'Perbarui data dan foto participant.' : 'Tambahkan participant baru secara manual.' }}
        </p>
    </div>

    <div class="form-card">
        <form method="POST"
              action="{{ $isEdit ? route('participants.update', $participant) : route('participants.store') }}"
              enctype="multipart/form-data" novalidate>
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="mb-4">
                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" maxlength="100"
                       value="{{ old('name', $participant?->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name') <span class="invalid-text">{{ $message }}</span> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" maxlength="120"
                           value="{{ old('email', $participant?->email) }}"
                           class="form-control @error('email') is-invalid @enderror">
                    @error('email') <span class="invalid-text">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label for="phone" class="form-label">No. HP</label>
                    <input type="text" name="phone" id="phone" maxlength="20"
                           value="{{ old('phone', $participant?->phone) }}"
                           class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <span class="invalid-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="photo" class="form-label">Foto Participant</label>
                <div class="photo-upload">
                    <img id="photoPreview" class="avatar-img photo-preview"
                         src="{{ $isEdit ? $participant->photo_url : asset(\App\Models\Participant::DEFAULT_AVATAR) }}"
                         data-default="{{ $isEdit ? $participant->photo_url : asset(\App\Models\Participant::DEFAULT_AVATAR) }}"
                         alt="Pratinjau foto">
                    <div class="flex-grow-1">
                        <input type="file" name="photo" id="photo"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               class="form-control @error('photo') is-invalid @enderror">
                        <div class="form-text">
                            JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.
                            @if ($isEdit) Pilih file baru untuk mengganti foto. @endif
                        </div>
                        @error('photo') <span class="invalid-text">{{ $message }}</span> @enderror

                        @if ($isEdit && $participant->has_photo)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1"
                                       @checked(old('remove_photo'))>
                                <label class="form-check-label" for="remove_photo">
                                    Hapus foto (kembali ke default avatar)
                                </label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn form-submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Participant' }}</button>
                <a href="{{ $isEdit ? route('participants.show', $participant) : route('participants.index') }}"
                   class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input   = document.getElementById('photo');
    const preview = document.getElementById('photoPreview');
    if (!input || !preview) return;

    input.addEventListener('change', function () {
        const file = this.files[0];
        const ok = file && ['image/jpeg', 'image/png', 'image/webp'].includes(file.type);
        preview.src = ok ? URL.createObjectURL(file) : preview.dataset.default;
    });
});
</script>
@endpush
