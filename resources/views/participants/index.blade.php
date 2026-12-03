@extends('layouts.app')

@section('title', 'Data Participant - KursusKu')

@section('content')
<div class="course-page">
    <div class="container py-5">

        <div class="course-heading mb-4">
            <div>
                <span class="course-eyebrow">KURSUSKU UIN</span>
                <h1 class="course-title mt-2">Data Participant</h1>
                <p class="course-description mb-0">
                    Kelola data peserta beserta fotonya.
                </p>
            </div>

            <a href="{{ route('participants.create') }}" class="btn btn-primary course-add-btn">
                <span class="me-2">＋</span> Tambah Participant
            </a>
        </div>

        @if (auth()->user()->isOperator())
            <div class="role-banner">
                <span>🛈</span>
                <span>Anda login sebagai <strong>Operator</strong>: dapat menambah dan mengubah participant, tetapi <strong>tidak dapat menghapus</strong>.</span>
            </div>
        @endif

        <div class="course-summary mb-4">
            <div class="summary-card">
                <div class="summary-icon">👥</div>
                <div><span class="summary-label">Total Participant</span><h3>{{ $totalParticipants }}</h3></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon">📷</div>
                <div><span class="summary-label">Punya Foto</span><h3>{{ $withPhoto }}</h3></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon">👤</div>
                <div><span class="summary-label">Default Avatar</span><h3>{{ $totalParticipants - $withPhoto }}</h3></div>
            </div>
        </div>

        <div class="course-table-card">

            <div class="course-table-heading">
                <div>
                    <h5 class="mb-1">Semua Participant</h5>
                    <p class="mb-0">Foto, kontak, dan jumlah kursus yang diikuti.</p>
                </div>
                <span class="course-total-badge">{{ $participants->total() }} Data</span>
            </div>

            <div class="course-search-wrapper">
                <form action="{{ route('participants.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-9">
                            <label for="searchParticipant" class="form-label fw-semibold">Cari Participant</label>
                            <input type="search" name="q" id="searchParticipant" class="form-control"
                                   placeholder="Cari nama atau email..." value="{{ $keyword }}">
                        </div>
                        <div class="col-lg-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-grow-1">🔍 Cari</button>
                                <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table course-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Participant</th>
                            <th>No. HP</th>
                            <th>Kursus Diikuti</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($participants as $participant)
                            <tr>
                                <td>
                                    <div class="person-cell">
                                        <x-avatar :participant="$participant" :size="48" />
                                        <div>
                                            <div class="person-name">{{ $participant->name }}</div>
                                            <div class="person-email">{{ $participant->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $participant->phone ?: '-' }}</td>
                                <td><span class="course-quota">{{ $participant->enrollments_count }} Kursus</span></td>
                                <td>
                                    <div class="course-actions">
                                        <a href="{{ route('participants.show', $participant) }}" class="btn-action action-detail">Detail</a>
                                        <a href="{{ route('participants.edit', $participant) }}" class="btn-action action-edit">Edit</a>

                                        @if (auth()->user()->isAdmin())
                                            <form action="{{ route('participants.destroy', $participant) }}" method="POST"
                                                  onsubmit="return confirm('Hapus participant ini beserta seluruh pendaftarannya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action action-delete">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="empty-course">
                                        <div class="empty-icon">👥</div>
                                        <h5>Participant Tidak Ditemukan</h5>
                                        <p>Belum ada data participant yang sesuai.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($participants->hasPages())
                <div class="course-pagination-wrapper">
                    <div class="course-pagination-info">
                        Halaman {{ $participants->currentPage() }} dari {{ $participants->lastPage() }}
                    </div>
                    {{ $participants->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
