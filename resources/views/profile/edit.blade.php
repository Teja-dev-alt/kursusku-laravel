@extends('layouts.app')

@section('title', 'Profil Saya - KursusKu')

@section('content')
<div class="course-page">
    <div class="container py-5">

        <div class="mb-4">
            <span class="course-eyebrow">AKUN</span>
            <h1 class="course-title mt-2">Profil Saya</h1>
            <p class="course-description mb-0">
                Perbarui identitas, kontak, email login, dan password Anda.
            </p>
        </div>

        <div class="row g-4">

            {{-- KOLOM KIRI : IDENTITAS --}}
            <div class="col-lg-7">
                <form method="POST" action="{{ route('profile.update') }}" class="panel-card" novalidate data-auth-form>
                    @csrf
                    @method('PUT')

                    <h5 class="mb-3">Identitas &amp; Kontak</h5>

                    <div class="row gx-3">
                        <div class="col-md-6">
                            <x-text-input id="name" name="name" label="Nama Lengkap" icon="user"
                                          :value="$user->name" :required="true" autocomplete="name" />
                        </div>
                        <div class="col-md-6">
                            <x-text-input id="username" name="username" label="Username" icon="user"
                                          :value="$user->username" :required="true" autocomplete="username" />
                        </div>
                        <div class="col-md-6">
                            <x-text-input id="email" name="email" label="Email Login" icon="mail" type="email"
                                          :value="$user->email" :required="true" autocomplete="email"
                                          hint="Setelah disimpan, email baru dipakai pada login berikutnya." />
                        </div>
                        <div class="col-md-6">
                            <x-text-input id="phone" name="phone" label="Nomor HP" icon="phone"
                                          :value="$user->phone" placeholder="Contoh: 081234567890" autocomplete="tel" />
                        </div>
                        <div class="col-12">
                            <x-text-input id="institution" name="institution" label="Instansi / Unit" icon="building"
                                          :value="$user->institution" placeholder="Contoh: UIN Bukittinggi" />
                        </div>
                    </div>

                    <button type="submit" class="auth-submit mt-2" data-loading="Menyimpan...">Simpan Perubahan</button>
                </form>
            </div>

            {{-- KOLOM KANAN : INFO + PASSWORD --}}
            <div class="col-lg-5">

                <div class="panel-card mb-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="user-avatar lg">{{ $user->initials }}</span>
                        <div>
                            <h5 class="mb-1">Informasi Akun</h5>
                            <span class="role-badge">{{ $user->role_label }}</span>
                        </div>
                    </div>

                    <ul class="info-list mt-3">
                        <li><span>Username</span><strong>{{ $user->username ?? '-' }}</strong></li>
                        <li><span>Role</span><strong>{{ $user->role_label }}</strong></li>
                        <li><span>Status</span><strong>{{ ucfirst($user->status) }}</strong></li>
                        <li><span>Login terakhir</span><strong>{{ $user->last_login_at?->format('d/m/Y H:i') ?? '-' }}</strong></li>
                        <li><span>Bergabung</span><strong>{{ $user->created_at?->format('d/m/Y') }}</strong></li>
                    </ul>
                </div>

                <form method="POST" action="{{ route('profile.password') }}" class="panel-card" novalidate data-auth-form>
                    @csrf
                    @method('PUT')

                    <h5>Ganti Password</h5>
                    <p class="mb-3">Password baru minimal 8 karakter, kombinasi huruf dan angka.</p>

                    <x-password-input id="current_password" name="current_password" bag="password"
                                      label="Password Saat Ini" placeholder="Password saat ini" />

                    <x-password-input id="new_password" name="password" bag="password"
                                      label="Password Baru" placeholder="Password baru"
                                      autocomplete="new-password" :strength="true" />

                    <x-password-input id="new_password_confirmation" name="password_confirmation" bag="password"
                                      label="Ulangi Password Baru" placeholder="Ulangi password baru"
                                      autocomplete="new-password" />

                    <button type="submit" class="auth-submit" data-loading="Menyimpan...">Ganti Password</button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
