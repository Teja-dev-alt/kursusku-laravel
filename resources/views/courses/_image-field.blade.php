{{-- Upload foto kursus. Variabel opsional: $course (saat edit) --}}
@php
    $current = isset($course) ? $course : null;
    $defaultUrl = asset(\App\Models\Course::DEFAULT_IMAGE);
    $startUrl = $current ? $current->image_url : $defaultUrl;
@endphp

<div class="mb-3">
    <label for="image" class="form-label">
        Foto Course <span class="small fw-normal text-muted">(opsional)</span>
    </label>

    <div class="photo-upload">
        <img id="coursePhotoPreview" class="course-photo-preview"
             src="{{ $startUrl }}" data-default="{{ $startUrl }}" alt="Pratinjau foto kursus"
             onerror="this.onerror=null;this.src='{{ $defaultUrl }}';">

        <div class="flex-grow-1">
            <input type="file" name="image" id="image"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                   class="form-control @error('image') is-invalid @enderror">
            <div class="form-text">
                JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.
                @if ($current) Pilih file baru untuk mengganti foto. @endif
            </div>
            <span id="coursePhotoError" class="invalid-text" style="display:none"></span>
            @error('image') <span class="invalid-text">{{ $message }}</span> @enderror

            @if ($current && $current->has_image)
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1"
                           @checked(old('remove_image'))>
                    <label class="form-check-label" for="remove_image">
                        Hapus foto (kembali ke gambar default)
                    </label>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input   = document.getElementById('image');
    const preview = document.getElementById('coursePhotoPreview');
    const errBox  = document.getElementById('coursePhotoError');
    if (!input || !preview) return;

    const allowed = ['image/jpeg', 'image/png', 'image/webp'];

    input.addEventListener('change', function () {
        errBox.style.display = 'none';
        const file = this.files[0];

        if (!file) { preview.src = preview.dataset.default; return; }

        // Peringatan awal di browser (pemeriksaan resmi tetap di server)
        if (!allowed.includes(file.type)) {
            errBox.textContent = 'File harus berupa gambar JPG, JPEG, PNG, atau WEBP.';
            errBox.style.display = 'block';
            preview.src = preview.dataset.default;
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            errBox.textContent = 'Ukuran foto maksimal 2 MB.';
            errBox.style.display = 'block';
            preview.src = preview.dataset.default;
            return;
        }

        preview.src = URL.createObjectURL(file);
    });
});
</script>
@endpush
