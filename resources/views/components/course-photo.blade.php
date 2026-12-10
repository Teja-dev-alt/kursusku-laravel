@props(['course' => null])
<img
    src="{{ $course ? $course->image_url : asset(\App\Models\Course::DEFAULT_IMAGE) }}"
    alt="Foto kursus {{ $course?->name }}"
    loading="lazy"
    {{ $attributes }}
    onerror="this.onerror=null;this.src='{{ asset(\App\Models\Course::DEFAULT_IMAGE) }}';"
>
