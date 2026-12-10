@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<div class="course-page">
    <div class="container py-5">

        {{-- Header halaman --}}
        <div class="course-heading mb-4">
            <div>
                <span class="course-eyebrow">KURSUSKU UIN</span>
                <h1 class="course-title mt-2">Daftar Kursus</h1>
                <p class="course-description mb-0">
                    Kelola program pembelajaran dan lihat informasi kursus yang tersedia.
                </p>
            </div>

            <a href="{{ route('courses.create') }}" class="btn btn-primary course-add-btn">
                <span class="me-2">＋</span> Tambah Kursus
            </a>
        </div>

        @if (auth()->user()->isOperator())
            <div class="role-banner">
                <span>🛈</span>
                <span>Anda login sebagai <strong>Operator</strong>: dapat menambah dan mengubah kursus, tetapi <strong>tidak dapat menghapus</strong> (hapus khusus Administrator).</span>
            </div>
        @endif

        {{-- Ringkasan seluruh kursus --}}
        <div class="course-summary mb-4">

            <div class="summary-card">
                <div class="summary-icon">📚</div>
                <div>
                    <span class="summary-label">Total Kursus</span>
                    <h3>{{ $totalCourses }}</h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">🟢</div>
                <div>
                    <span class="summary-label">Kursus Open</span>
                    <h3>{{ $totalOpen }}</h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">🟡</div>
                <div>
                    <span class="summary-label">Kursus Draft</span>
                    <h3>{{ $totalDraft }}</h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">🔴</div>
                <div>
                    <span class="summary-label">Kursus Closed</span>
                    <h3>{{ $totalClosed }}</h3>
                </div>
            </div>

        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Kartu tabel --}}
        <div class="course-table-card">

            {{-- Heading tabel --}}
            <div class="course-table-heading">
                <div>
                    <h5 class="mb-1">Semua Kursus</h5>
                    <p class="mb-0">
                        Daftar data kursus yang tersimpan di database.
                    </p>
                </div>

                <span class="course-total-badge">
                    {{ $courses->total() }} Data
                </span>
            </div>

            {{-- Search dan Filter --}}
            <div class="course-search-wrapper">
                <form action="{{ route('courses.index') }}" method="GET">

                    <div class="row g-3 align-items-end">

                        {{-- Pencarian --}}
                        <div class="col-lg-6">
                            <label for="searchCourse" class="form-label fw-semibold">
                                Cari Kursus
                            </label>

                            <input
                                type="search"
                                name="q"
                                id="searchCourse"
                                class="form-control"
                                placeholder="Cari kode atau nama kursus..."
                                value="{{ $keyword }}"
                            >
                        </div>

                        {{-- Filter status --}}
                        <div class="col-lg-3">
                            <label for="statusFilter" class="form-label fw-semibold">
                                Filter Status
                            </label>

                            <select
                                name="status"
                                id="statusFilter"
                                class="form-select"
                            >
                                <option value="">Semua Status</option>
                                <option value="open" {{ $status === 'open' ? 'selected' : '' }}>
                                    Open
                                </option>
                                <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>
                                    Draft
                                </option>
                                <option value="closed" {{ $status === 'closed' ? 'selected' : '' }}>
                                    Closed
                                </option>
                            </select>
                        </div>

                        {{-- Tombol --}}
                        <div class="col-lg-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-grow-1">
                                    🔍 Cari
                                </button>

                                <a
                                    href="{{ route('courses.index') }}"
                                    class="btn btn-outline-secondary"
                                    title="Reset pencarian"
                                >
                                    Reset
                                </a>
                            </div>
                        </div>

                    </div>

                </form>
            </div>

            {{-- Informasi hasil pencarian --}}
            @if ($keyword !== '' || in_array($status, ['open', 'closed', 'draft'], true))
                <div class="course-filter-info">
                    Menampilkan hasil
                    @if ($keyword !== '')
                        untuk pencarian <strong>"{{ $keyword }}"</strong>
                    @endif

                    @if (in_array($status, ['open', 'closed', 'draft'], true))
                        dengan status <strong>{{ ucfirst($status) }}</strong>
                    @endif

                    — ditemukan <strong>{{ $courses->total() }}</strong> kursus.
                </div>
            @endif

            {{-- Tabel kursus --}}
            <div class="table-responsive">
                <table class="table course-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kursus</th>
                            <th>Biaya</th>
                            <th>Kuota</th>
                            <th>Tanggal Mulai</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($courses as $course)

                            <tr>
                                <td>
                                    <span class="course-code">
                                        {{ $course->code }}
                                    </span>
                                </td>

                                <td>
                                    <div class="course-cell">
                                        <img
                                            class="course-icon-sm"
                                            src="{{ $course->icon_url }}"
                                            alt="Icon {{ $course->name }}"
                                            loading="lazy"
                                        >
                                        <div>
                                            <div class="course-name">
                                                {{ $course->name }}
                                            </div>

                                            <small class="course-subtitle">
                                                Program pembelajaran
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td class="course-price">
                                    Rp {{ number_format($course->fee, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="course-quota">
                                        {{ $course->quota }} Peserta
                                    </span>
                                </td>

                                <td>
                                    {{ $course->start_date->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if ($course->status === 'open')
                                        <span class="status-badge status-open">Open</span>
                                    @elseif ($course->status === 'draft')
                                        <span class="status-badge status-draft">Draft</span>
                                    @else
                                        <span class="status-badge status-closed">Closed</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="course-actions">

                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="btn-action action-detail"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                            class="btn-action action-edit"
                                        >
                                            Edit
                                        </a>

                                        @if (auth()->user()->isAdmin())
                                            <form
                                                action="{{ route('courses.destroy', $course) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kursus ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-action action-delete">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty

                            {{-- Empty state --}}
                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <div class="empty-course">
                                        <div class="empty-icon">📂</div>

                                        @if ($keyword !== '' || in_array($status, ['open', 'closed', 'draft'], true))
                                            <h5>Kursus Tidak Ditemukan</h5>
                                            <p>
                                                Maaf, tidak ada kursus yang sesuai dengan pencarian atau filter.
                                            </p>

                                            <a
                                                href="{{ route('courses.index') }}"
                                                class="btn btn-primary"
                                            >
                                                Reset Pencarian
                                            </a>
                                        @else
                                            <h5>Belum Ada Kursus</h5>
                                            <p>
                                                Tambahkan kursus pertama untuk mulai mengelola data.
                                            </p>

                                            <a
                                                href="{{ route('courses.create') }}"
                                                class="btn btn-primary"
                                            >
                                                + Tambah Kursus
                                            </a>
                                        @endif

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Footer tabel --}}
            <div class="course-table-footer">
                @if ($courses->total() > 0)
                    Menampilkan
                    <strong>{{ $courses->firstItem() }}–{{ $courses->lastItem() }}</strong>
                    dari
                    <strong>{{ $courses->total() }}</strong>
                    data kursus.
                @else
                    Tidak ada data kursus yang dapat ditampilkan.
                @endif
            </div>

            {{-- Pagination --}}
            @if ($courses->hasPages())
                <div class="course-pagination-wrapper">

                    <div class="course-pagination-info">
                        Halaman {{ $courses->currentPage() }}
                        dari {{ $courses->lastPage() }}
                    </div>

                    <nav aria-label="Navigasi halaman kursus">
                        <ul class="pagination mb-0">

                            {{-- Previous --}}
                            <li class="page-item {{ $courses->onFirstPage() ? 'disabled' : '' }}">
                                @if ($courses->previousPageUrl())
                                    <a
                                        class="page-link"
                                        href="{{ $courses->previousPageUrl() }}"
                                    >
                                        &laquo; Sebelumnya
                                    </a>
                                @else
                                    <span class="page-link">&laquo; Sebelumnya</span>
                                @endif
                            </li>

                            {{-- Nomor halaman --}}
                            @foreach ($courses->getUrlRange(1, $courses->lastPage()) as $page => $url)
                                <li class="page-item {{ $courses->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endforeach

                            {{-- Next --}}
                            <li class="page-item {{ !$courses->hasMorePages() ? 'disabled' : '' }}">
                                @if ($courses->nextPageUrl())
                                    <a
                                        class="page-link"
                                        href="{{ $courses->nextPageUrl() }}"
                                    >
                                        Berikutnya &raquo;
                                    </a>
                                @else
                                    <span class="page-link">Berikutnya &raquo;</span>
                                @endif
                            </li>

                        </ul>
                    </nav>

                </div>
            @endif

        </div>

    </div>
</div>
@endsection