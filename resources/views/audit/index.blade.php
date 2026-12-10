@extends('layouts.app')

@section('title', 'Audit Log - KursusKu')

@section('content')
<div class="course-page">
    <div class="container py-5">

        <div class="course-heading mb-4">
            <div>
                <span class="course-eyebrow">SECURITY &amp; TRACEABILITY</span>
                <h1 class="course-title mt-2">Audit Log Aktivitas Staff</h1>
                <p class="course-description mb-0">
                    Mencatat siapa melakukan aktivitas, terhadap modul apa, dan kapan.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
        </div>

        <div class="course-table-card">

            {{-- FILTER --}}
            <div class="course-search-wrapper">
                <form action="{{ route('audit.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-3 col-md-6">
                            <label for="action" class="form-label fw-semibold">Action</label>
                            <select id="action" name="action" class="form-select">
                                <option value="">Semua Action</option>
                                @foreach ($actions as $action)
                                    <option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ $action }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <label for="module" class="form-label fw-semibold">Module</label>
                            <select id="module" name="module" class="form-select">
                                <option value="">Semua Module</option>
                                @foreach ($modules as $module)
                                    <option value="{{ $module }}" @selected(($filters['module'] ?? '') === $module)>{{ $module }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <label for="user" class="form-label fw-semibold">User</label>
                            <select id="user" name="user" class="form-select">
                                <option value="">Semua Staff</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}" @selected((string) ($filters['user'] ?? '') === (string) $u->id)>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <label for="date" class="form-label fw-semibold">Tanggal</label>
                            <input type="date" id="date" name="date" class="form-control" value="{{ $filters['date'] ?? '' }}">
                        </div>

                        <div class="col-12">
                            <div class="audit-filter-actions">
                                <a href="{{ route('audit.index') }}" class="btn btn-outline-secondary">Reset</a>
                                <button type="submit" class="btn btn-primary">Filter Log</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table course-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Record</th>
                            <th>Deskripsi</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td style="white-space: nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td>
                                    <div class="person-name">{{ $log->user_name }}</div>
                                    @if ($log->user_role)
                                        <span class="role-pill role-{{ $log->user_role }}">{{ ucfirst($log->user_role) }}</span>
                                    @else
                                        <span class="person-email">tanpa login</span>
                                    @endif
                                </td>
                                <td><span class="log-badge {{ $log->action_class }}">{{ $log->action }}</span></td>
                                <td>{{ $log->module }}</td>
                                <td>{{ $log->record_id ?? '-' }}</td>
                                <td>
                                    <div>{{ $log->description }}</div>
                                    @if ($log->change_summary)
                                        <details class="audit-detail">
                                            <summary>Lihat detail</summary>
                                            <ul>
                                                @foreach ($log->change_summary as $line)
                                                    <li>{{ $line }}</li>
                                                @endforeach
                                            </ul>
                                        </details>
                                    @endif
                                </td>
                                <td class="person-email">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-course">
                                        <div class="empty-icon">🧾</div>
                                        <h5>Belum Ada Log</h5>
                                        <p>Belum ada aktivitas yang sesuai filter.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="course-pagination-wrapper">
                    <div class="course-pagination-info">
                        Halaman {{ $logs->currentPage() }} dari {{ $logs->lastPage() }} ({{ $logs->total() }} log)
                    </div>
                    {{ $logs->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
