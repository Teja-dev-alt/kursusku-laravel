<?php

namespace App\Http\Requests\Concerns;

/**
 * Aturan validasi upload cover, icon, dan video singkat kursus.
 * Dipakai bersama oleh StoreCourseRequest dan UpdateCourseRequest.
 */
trait CourseMediaRules
{
    protected function mediaRules(): array
    {
        return [
            'cover' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],   // 3 MB
            'icon'  => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],   // 1 MB
            'video' => ['nullable', 'file', 'mimes:mp4,webm', 'max:30720'],                    // 30 MB

            'remove_cover' => ['nullable', 'boolean'],
            'remove_icon'  => ['nullable', 'boolean'],
            'remove_video' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.image'    => 'Cover harus berupa gambar.',
            'cover.mimes'    => 'Cover harus berformat JPG, PNG, atau WebP.',
            'cover.max'      => 'Ukuran cover maksimal 3 MB.',
            'cover.uploaded' => 'Cover gagal diunggah. Coba file yang lebih kecil (maks. 3 MB).',

            'icon.image'     => 'Icon harus berupa gambar.',
            'icon.mimes'     => 'Icon harus berformat JPG, PNG, atau WebP.',
            'icon.max'       => 'Ukuran icon maksimal 1 MB.',
            'icon.uploaded'  => 'Icon gagal diunggah. Coba file yang lebih kecil (maks. 1 MB).',

            'video.mimes'    => 'Video harus berformat MP4 atau WebM.',
            'video.max'      => 'Ukuran video maksimal 30 MB.',
            'video.uploaded' => 'Video gagal diunggah. Pastikan ukurannya maksimal 30 MB dan batas upload PHP (upload_max_filesize / post_max_size) mencukupi.',
        ];
    }
}
