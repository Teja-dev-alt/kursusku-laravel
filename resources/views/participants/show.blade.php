@extends('layouts.app')

@section('title', 'Detail Participant - KursusKu')

@section('content')
<div class="course-page">
    <div class="container py-5">

        <div class="course-heading mb-4">
            <div>
                <span class="course-eyebrow">KURSUSKU UIN</span>
                <h1 class="course-title mt-2">Detail Participant</h1>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Kembali</a>
                <a href="{{ route('participants.edit', $participant) }}" class="btn btn-primary">Edit</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="panel-card text-center">
                    <x-avatar :participant="$participant" :size="140" class="mx-auto mb-3" />
                    <h5 class="mb-1">{{ $participant->name }}</h5>
                    <p class="mb-3" style="color: var(--muted)">{{ $participant->email }}</p>

                    <ul class="info-list text-start">
                        <li><span>No. HP</span><strong>{{ $participant->phone ?: '-' }}</strong></li>
                        <li><span>Foto</span><strong>{{ $participant->has_photo ? 'Ada' : 'Default avatar' }}</strong></li>
                        <li><span>Terdaftar sejak</span><strong>{{ $participant->created_at?->format('d/m/Y') }}</strong></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="course-table-card">
                    <div class="course-table-heading">
                        <div>
                            <h5 class="mb-1">Kursus yang Diikuti</h5>
                            <p class="mb-0">Riwayat pendaftaran participant ini.</p>
                        </div>
                        <span class="course-total-badge">{{ $participant->enrollments->count() }} Data</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table course-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Kursus</th>
                                    <th>Mulai</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($participant->enrollments as $enrollment)
                                    <tr>
                                        <td><span class="course-code">{{ $enrollment->course->code }}</span></td>
                                        <td>{{ $enrollment->course->name }}</td>
                                        <td>{{ $enrollment->course->start_date?->format('d/m/Y') ?? '-' }}</td>
                                        <td><span class="status-badge status-open">{{ ucfirst($enrollment->status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4" style="color: var(--muted)">
                                            Belum mengikuti kursus apa pun.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
