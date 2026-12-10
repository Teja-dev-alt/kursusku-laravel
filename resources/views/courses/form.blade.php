@extends('layouts.app')

@php $isEdit = $course !== null; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah').' Kursus - KursusKu')

@section('content')
<div class="container py-5" style="max-width: 900px">

    <div class="page-hero">
        <div class="hero-eyebrow">{{ $isEdit ? 'UPDATE COURSE' : 'NEW COURSE' }}</div>
        <h1 class="h3 fw-bold mb-2">{{ $isEdit ? 'Edit '.$course->name : 'Tambah Kursus' }}</h1>
        <p class="mb-0 opacity-75">
            {{ $isEdit
                ? 'Perbarui informasi, deskripsi, cover, icon, dan video singkat kursus.'
                : 'Isi data kursus beserta deskripsi, cover, icon, dan video singkat.' }}
        </p>
    </div>

    <div class="form-card">
        <form method="POST"
              action="{{ $isEdit ? route('courses.update', $course) : route('courses.store') }}"
              enctype="multipart/form-data" novalidate>
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label for="code" class="form-label">Kode <span class="text-danger">*</span></label>
                    <input type="text" id="code" name="code" maxlength="20"
                           value="{{ old('code', $course?->code) }}"
                           class="form-control @error('code') is-invalid @enderror">
                    @error('code') <span class="invalid-text">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-8 mb-4">
                    <label for="name" class="form-label">Nama Course <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" maxlength="120"
                           value="{{ old('name', $course?->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name') <span class="invalid-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="5" maxlength="2000"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $course?->description) }}</textarea>
                <div class="form-text">Deskripsi tampil pada halaman detail kursus (maksimal 2000 karakter).</div>
                @error('description') <span class="invalid-text">{{ $message }}</span> @enderror
            </div>
<style>
    .media-card .media-head {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }
    .media-card .media-head img {
        width: 100%;
        height: auto;
    }
</style>
            {{-- ===== MEDIA: cover, icon, video ===== --}}
            <div class="media-grid mb-4">

                {{-- Cover --}}
                <div class="media-card">
                    <div class="media-head">
                        <img id="coverPreview" class="media-cover-preview"
                             src="{{ $isEdit ? $course->cover_url : asset(\App\Models\Course::DEFAULT_COVER) }}"
                             data-default="{{ $isEdit ? $course->cover_url : asset(\App\Models\Course::DEFAULT_COVER) }}"
                             alt="Pratinjau cover">
                        <div>
                            <h6>Cover Course</h6>
                            <p class="media-hint">Rasio lebar untuk halaman detail kursus.</p>
                        </div>
                    </div>
                    <label for="cover" class="form-label">Upload cover {{ $isEdit ? 'baru' : '' }}</label>
                    <input type="file" id="cover" name="cover"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="form-control @error('cover') is-invalid @enderror">
                    <div class="form-text">JPG, PNG, atau WebP. Maksimal 3 MB. Jika kosong, sistem memakai cover bawaan.</div>
                    @error('cover') <span class="invalid-text">{{ $message }}</span> @enderror

                    @if ($isEdit && $course->has_cover)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_cover" id="remove_cover" value="1" @checked(old('remove_cover'))>
                            <label class="form-check-label" for="remove_cover">Hapus cover (kembali ke bawaan)</label>
                        </div>
                    @endif
                </div>

                {{-- Icon --}}
                <div class="media-card">
                    <div class="media-head">
                        <img id="iconPreview" class="media-icon-preview"
                             src="{{ $isEdit ? $course->icon_url : asset(\App\Models\Course::DEFAULT_ICON) }}"
                             data-default="{{ $isEdit ? $course->icon_url : asset(\App\Models\Course::DEFAULT_ICON) }}"
                             alt="Pratinjau icon">
                        <div>
                            <h6>Icon Course</h6>
                            <p class="media-hint">Visual kecil untuk daftar dan detail.</p>
                        </div>
                    </div>
                    <label for="icon" class="form-label">Upload icon {{ $isEdit ? 'baru' : '' }}</label>
                    <input type="file" id="icon" name="icon"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="form-control @error('icon') is-invalid @enderror">
                    <div class="form-text">JPG, PNG, atau WebP. Maksimal 1 MB. Format persegi direkomendasikan.</div>
                    @error('icon') <span class="invalid-text">{{ $message }}</span> @enderror

                    @if ($isEdit && $course->has_icon)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_icon" id="remove_icon" value="1" @checked(old('remove_icon'))>
                            <label class="form-check-label" for="remove_icon">Hapus icon (kembali ke bawaan)</label>
                        </div>
                    @endif
                </div>

                {{-- Video --}}
                <div class="media-card media-wide">
                    <div class="media-head">
                        <div>
                            <h6>Video Singkat Materi</h6>
                            <p class="media-hint">Pengantar singkat tentang materi kursus ini.</p>
                        </div>
                    </div>

                    @if ($isEdit && $course->has_video)
                        <video id="videoPreview" class="media-video-preview" controls preload="metadata"
                               src="{{ $course->video_url }}"></video>
                    @else
                        <video id="videoPreview" class="media-video-preview d-none" controls preload="metadata"></video>
                        <div id="videoEmpty" class="media-empty">Belum ada video untuk kursus ini.</div>
                    @endif

                    <label for="video" class="form-label">Upload video {{ $isEdit ? 'baru' : '' }}</label>
                    <input type="file" id="video" name="video"
                           accept=".mp4,.webm,video/mp4,video/webm"
                           class="form-control @error('video') is-invalid @enderror">
                    <div class="form-text">MP4 atau WebM. Maksimal 30 MB. Disarankan durasi pendek (30–90 detik).</div>
                    @error('video') <span class="invalid-text">{{ $message }}</span> @enderror

                    @if ($isEdit && $course->has_video)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_video" id="remove_video" value="1" @checked(old('remove_video'))>
                            <label class="form-check-label" for="remove_video">Hapus video</label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label for="fee" class="form-label">Biaya <span class="text-danger">*</span></label>
                    <input type="number" id="fee" name="fee" min="0"
                           value="{{ old('fee', $course?->fee ?? 0) }}"
                           class="form-control @error('fee') is-invalid @enderror">
                    @error('fee') <span class="invalid-text">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-4 mb-4">
                    <label for="quota" class="form-label">Kuota <span class="text-danger">*</span></label>
                    <input type="number" id="quota" name="quota" min="1" max="500"
                           value="{{ old('quota', $course?->quota ?? 20) }}"
                           class="form-control @error('quota') is-invalid @enderror">
                    @error('quota') <span class="invalid-text">{{ $message }}</span> @enderror
                </div>

                <div class="col-md-4 mb-4">
                    <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" id="start_date" name="start_date"
                           value="{{ old('start_date', $course?->start_date?->format('Y-m-d')) }}"
                           class="form-control @error('start_date') is-invalid @enderror">
                    @error('start_date') <span class="invalid-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-4" style="max-width: 280px">
                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    @foreach (['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $course?->status ?? 'draft') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <span class="invalid-text">{{ $message }}</span> @enderror
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn form-submit">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kursus' }}</button>
                <a href="{{ $isEdit ? route('courses.show', $course) : route('courses.index') }}"
                   class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageTypes = ['image/jpeg', 'image/png', 'image/webp'];

    function bindImagePreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files[0];
            preview.src = (file && imageTypes.includes(file.type))
                ? URL.createObjectURL(file)
                : preview.dataset.default;
        });
    }

    bindImagePreview('cover', 'coverPreview');
    bindImagePreview('icon', 'iconPreview');

    const video = document.getElementById('video');
    const videoPreview = document.getElementById('videoPreview');
    const videoEmpty = document.getElementById('videoEmpty');

    if (video && videoPreview) {
        video.addEventListener('change', function () {
            const file = this.files[0];
            if (file && ['video/mp4', 'video/webm'].includes(file.type)) {
                videoPreview.src = URL.createObjectURL(file);
                videoPreview.classList.remove('d-none');
                if (videoEmpty) videoEmpty.classList.add('d-none');
            }
        });
    }
});
</script>
@endpush
