@extends('layouts.app')

@section('title', 'Audit Log - KursusKu')

@section('content')
<div class="course-page">
    <div class="container py-5">

        {{-- Header --}}
        <div class="course-heading mb-4">
            <div>
                <span class="course-eyebrow">SECURITY &amp; TRACEABILITY</span>
                <h1 class="course-title mt-2">Audit Log Aktivitas Staff</h1>
                <p class="course-description mb-0">
                    Mencatat siapa melakukan aktivitas, terhadap modul apa, dan kapan.
                </p>
            </div>
        </div>

        {{-- Ringkasan jumlah log --}}
        <div class="audit-count-row">
            <div class="summary-card">
                <div class="summary-icon">🧾</div>
                <div><span class="summary-label">Total Log</span><h3>{{ $totals['all'] }}</h3></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon">🟢</div>
                <div><span class="summary-label">CREATE</span><h3>{{ $totals['CREATE'] }}</h3></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon">🔵</div>
                <div><span class="summary-label">UPDATE</span><h3>{{ $totals['UPDATE'] }}</h3></div>
            </div>
            <div class="summary-card">
                <div class="summary-icon">🔴</div>
                <div><span class="summary-label">DELETE</span><h3>{{ $totals['DELETE'] }}</h3></div>
            </div>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('audit-logs.index') }}" class="audit-filter">
            <div class="row g-3 align-items-end">
                <div class="col-md-6 col-lg-3">
                    <label for="fAction" class="form-label">Action</label>
                    <select name="action" id="fAction" class="form-select">
                        <option value="">Semua Action</option>
                        @foreach (\App\Models\AuditLog::ACTIONS as $a)
                            <option value="{{ $a }}" @selected($action === $a)>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 col-lg-3">
                    <label for="fModule" class="form-label">Module</label>
                    <select name="module" id="fModule" class="form-select">
                        <option value="">Semua Module</option>
                        @foreach (\App\Models\AuditLog::MODULES as $m)
                            <option value="{{ $m }}" @selected($module === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 col-lg-3">
                    <label for="fUser" class="form-label">User</label>
                    <select name="user" id="fUser" class="form-select">
                        <option value="">Semua Staff</option>
                        @foreach ($staff as $s)
                            <option value="{{ $s->id }}" @selected($userId === (string) $s->id)>
                                {{ $s->name }} ({{ $s->role }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 col-lg-3">
                    <label for="fDate" class="form-label">Tanggal</label>
                    <input type="date" name="date" id="fDate" class="form-control" value="{{ $date }}">
                </div>

                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary">Reset</a>
                    <button type="submit" class="btn btn-primary">Filter Log</button>
                </div>
            </div>
        </form>

        {{-- Tabel log --}}
        <div class="course-table-card">
            <div class="course-table-heading">
                <div>
                    <h5 class="mb-1">Riwayat Aktivitas</h5>
                    <p class="mb-0">
                        @if ($filtered)
                            Hasil filter: <strong>{{ $logs->total() }}</strong> log ditemukan.
                        @else
                            Aktivitas CREATE, UPDATE, dan DELETE pada Course, Participant, dan Enrollment.
                        @endif
                    </p>
                </div>
                <span class="course-total-badge">{{ $logs->total() }} Data</span>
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
                                <td class="audit-time">
                                    {{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}
                                </td>
                                <td>
                                    <div class="audit-user">
                                        {{ $log->user_name }}
                                        <small>{{ $log->role_label }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="audit-badge audit-{{ strtolower($log->action) }}">{{ $log->action }}</span>
                                </td>
                                <td>{{ $log->module }}</td>
                                <td>{{ $log->record_id ?? '-' }}</td>
                                <td class="audit-desc">
                                    {{ $log->description }}
                                    @if ($log->action === 'UPDATE' && ! empty($log->changes))
                                        <small>Field diubah: {{ implode(', ', $log->changes) }}</small>
                                    @endif
                                </td>
                                <td class="audit-ip">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="empty-course">
                                        <div class="empty-icon">🧾</div>
                                        @if ($filtered)
                                            <h5>Log Tidak Ditemukan</h5>
                                            <p>Tidak ada aktivitas yang sesuai dengan filter.</p>
                                            <a href="{{ route('audit-logs.index') }}" class="btn btn-primary">Reset Filter</a>
                                        @else
                                            <h5>Belum Ada Aktivitas</h5>
                                            <p>Log akan muncul otomatis saat admin atau operator menambah, mengubah, atau menghapus data.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="course-table-footer">
                @if ($logs->total() > 0)
                    Menampilkan <strong>{{ $logs->firstItem() }}–{{ $logs->lastItem() }}</strong>
                    dari <strong>{{ $logs->total() }}</strong> log.
                @else
                    Tidak ada log yang dapat ditampilkan.
                @endif
            </div>

            @if ($logs->hasPages())
                <div class="course-pagination-wrapper">
                    <div class="course-pagination-info">
                        Halaman {{ $logs->currentPage() }} dari {{ $logs->lastPage() }}
                    </div>

                    <nav aria-label="Navigasi halaman audit log">
                        <ul class="pagination mb-0">
                            <li class="page-item {{ $logs->onFirstPage() ? 'disabled' : '' }}">
                                @if ($logs->previousPageUrl())
                                    <a class="page-link" href="{{ $logs->previousPageUrl() }}">&laquo; Sebelumnya</a>
                                @else
                                    <span class="page-link">&laquo; Sebelumnya</span>
                                @endif
                            </li>

                            @foreach ($logs->getUrlRange(max(1, $logs->currentPage() - 2), min($logs->lastPage(), $logs->currentPage() + 2)) as $page => $url)
                                <li class="page-item {{ $logs->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endforeach

                            <li class="page-item {{ ! $logs->hasMorePages() ? 'disabled' : '' }}">
                                @if ($logs->nextPageUrl())
                                    <a class="page-link" href="{{ $logs->nextPageUrl() }}">Berikutnya &raquo;</a>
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
