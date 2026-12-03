@extends('layouts.app')

@section('title', 'Kelola Pengguna - KursusKu')

@section('content')
<div class="course-page">
    <div class="container py-5">

        <div class="mb-4">
            <span class="course-eyebrow">KHUSUS ADMIN</span>
            <h1 class="course-title mt-2">Kelola Pengguna</h1>
            <p class="course-description mb-0">Buat akun staff dan atur role serta status akun.</p>
        </div>

        <div class="row g-4">

            {{-- DAFTAR AKUN --}}
            <div class="col-lg-8">
                <div class="course-table-card">
                    <div class="course-table-heading">
                        <div>
                            <h5 class="mb-1">Semua Akun</h5>
                            <p class="mb-0">Ubah role atau nonaktifkan akun.</p>
                        </div>
                        <span class="course-total-badge">{{ $users->count() }} Akun</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table course-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Pengguna</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $u)
                                    <tr>
                                        <td>
                                            <div class="person-cell">
                                                <span class="user-avatar">{{ $u->initials }}</span>
                                                <div>
                                                    <div class="person-name">{{ $u->name }}
                                                        @if ($u->id === auth()->id()) <small>(Anda)</small> @endif
                                                    </div>
                                                    <div class="person-email">{{ $u->username }} · {{ $u->email }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        @if ($u->id === auth()->id())
                                            <td><span class="role-pill role-{{ $u->role }}">{{ $u->role_label }}</span></td>
                                            <td><span class="status-badge status-open">Aktif</span></td>
                                            <td class="text-center" style="color: var(--muted)">—</td>
                                        @else
                                            <td>
                                                <select name="role" form="uf-{{ $u->id }}" class="form-select form-select-sm" aria-label="Role {{ $u->name }}">
                                                    <option value="admin" @selected($u->role === 'admin')>Administrator</option>
                                                    <option value="operator" @selected($u->role === 'operator')>Operator</option>
                                                    <option value="user" @selected($u->role === 'user')>Peserta</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="status" form="uf-{{ $u->id }}" class="form-select form-select-sm" aria-label="Status {{ $u->name }}">
                                                    <option value="active" @selected($u->status === 'active')>Aktif</option>
                                                    <option value="inactive" @selected($u->status === 'inactive')>Nonaktif</option>
                                                </select>
                                            </td>
                                            <td class="text-center">
                                                <button type="submit" form="uf-{{ $u->id }}" class="btn-action action-edit">Simpan</button>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Form tersembunyi untuk tiap baris (dihubungkan lewat atribut form="...") --}}
                    @foreach ($users as $u)
                        @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('users.update', $u) }}" id="uf-{{ $u->id }}" class="d-none">
                                @csrf
                                @method('PUT')
                            </form>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- BUAT AKUN --}}
            <div class="col-lg-4">
                <div class="form-card">
                    <h5 class="fw-bold mb-3">Buat Akun Baru</h5>

                    <form method="POST" action="{{ route('users.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="u_name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="u_name" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <span class="invalid-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="u_username" class="form-label">Username</label>
                            <input type="text" id="u_username" name="username" value="{{ old('username') }}"
                                   class="form-control @error('username') is-invalid @enderror">
                            @error('username') <span class="invalid-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="u_email" class="form-label">Email</label>
                            <input type="email" id="u_email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email') <span class="invalid-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="u_role" class="form-label">Role</label>
                            <select id="u_role" name="role" class="form-select @error('role') is-invalid @enderror">
                                <option value="operator" @selected(old('role', 'operator') === 'operator')>Operator</option>
                                <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
                                <option value="user" @selected(old('role') === 'user')>Peserta</option>
                            </select>
                            @error('role') <span class="invalid-text">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="u_password" class="form-label">Password</label>
                            <input type="password" id="u_password" name="password" autocomplete="new-password"
                                   class="form-control @error('password') is-invalid @enderror">
                            <div class="form-text">Minimal 8 karakter, huruf dan angka.</div>
                            @error('password') <span class="invalid-text">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn form-submit w-100">Buat Akun</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
