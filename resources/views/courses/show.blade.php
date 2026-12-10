@extends('layouts.app')

@section('title', $course->name.' - KursusKu')

@section('content')
<div class="course-page">
    <div class="container py-5">

        {{-- Breadcrumb --}}
        <nav class="mb-3" aria-label="breadcrumb" style="font-size: .9rem; color: var(--muted)">
            <a href="{{ route('home') }}" style="color: var(--muted)">Beranda</a> /
            <a href="{{ route('courses.index') }}" style="color: var(--muted)">Course</a> /
            <span style="color: var(--text)">{{ $course->name }}</span>
        </nav>

        {{-- HERO: icon, judul, deskripsi singkat, cover --}}
        <div class="cd-hero">
            <div class="cd-hero-text">
                <div class="cd-id">
                    <img class="course-icon-lg" src="{{ $course->icon_url }}" alt="Icon {{ $course->name }}">
                    <div>
                        @if ($course->status === 'open')
                            <span class="status-badge status-open">Open</span>
                        @elseif ($course->status === 'draft')
                            <span class="status-badge status-draft">Draft</span>
                        @else
                            <span class="status-badge status-closed">Closed</span>
                        @endif
                        <span class="cd-code">{{ $course->code }}</span>
                    </div>
                </div>

                <h1>{{ $course->name }}</h1>
                <p>{{ \Illuminate\Support\Str::limit($course->description ?: 'Belum ada deskripsi untuk kursus ini.', 140) }}</p>

                <div class="d-flex flex-wrap gap-2 mt-2">
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Kembali ke Daftar</a>
                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit Course</a>

                    @if (auth()->user()->isAdmin())
                        <form action="{{ route('courses.destroy', $course) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="cd-hero-cover">
                <img src="{{ $course->cover_url }}" alt="Cover {{ $course->name }}">
            </div>
        </div>

        <div class="row g-4">

            {{-- Ringkasan + video --}}
            <div class="col-lg-8">
                <div class="cd-card">
                    <span class="cd-eyebrow">RINGKASAN COURSE</span>
                    <h2>Informasi pembelajaran</h2>
                    <p class="cd-desc">{{ $course->description ?: 'Deskripsi kursus belum diisi. Admin atau operator dapat menambahkannya melalui menu Edit Course.' }}</p>

                    <hr style="border-color: var(--border)">

                    <span class="cd-eyebrow">VIDEO SINGKAT</span>
                    <h2>Pengantar materi</h2>
                    @if ($course->has_video)
                        <video class="cd-video" controls preload="metadata" src="{{ $course->video_url }}">
                            Browser Anda tidak mendukung pemutar video.
                        </video>
                    @else
                        <div class="media-empty mb-0">Belum ada video untuk kursus ini.</div>
                    @endif
                </div>
            </div>

            {{-- Informasi --}}
            <div class="col-lg-4">
                <div class="cd-card">
                    <span class="cd-eyebrow">INFORMASI COURSE</span>
                    <h2>Detail Course</h2>

                    <ul class="cd-info">
                        <li>
                            <span class="cd-label"><span class="cd-ico">💳</span> Biaya</span>
                            <strong>Rp {{ number_format($course->fee, 0, ',', '.') }}</strong>
                        </li>
                        <li>
                            <span class="cd-label"><span class="cd-ico">👥</span> Kuota</span>
                            <strong>{{ $course->quota }} peserta</strong>
                        </li>
                        <li>
                            <span class="cd-label"><span class="cd-ico">📅</span> Mulai</span>
                            <strong>{{ $course->start_date?->format('d M Y') }}</strong>
                        </li>
                        <li>
                            <span class="cd-label"><span class="cd-ico">✅</span> Enrollment</span>
                            <strong>{{ $course->enrollments_count }} peserta</strong>
                        </li>
                        <li>
                            <span class="cd-label"><span class="cd-ico">🪑</span> Sisa Kursi</span>
                            <strong>{{ max(0, $course->quota - $course->enrollments_count) }} kursi</strong>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
