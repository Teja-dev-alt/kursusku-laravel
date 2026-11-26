@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')

<div class="auth-head">
    <span class="auth-eyebrow">SELAMAT DATANG</span>
    <h2>Masuk ke akun Anda</h2>
    <p>Kelola kursus, pendaftaran, dan profil Anda dalam satu tempat.</p>
</div>

@if (session('success'))
    <div class="auth-alert auth-alert-success">
        <x-icon name="check-circle" :size="18" /> <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('status'))
    <div class="auth-alert auth-alert-info">
        <x-icon name="check-circle" :size="18" /> <span>{{ session('status') }}</span>
    </div>
@endif

<form method="POST" action="{{ route('login.attempt') }}" novalidate data-auth-form>
    @csrf

    <x-text-input
        id="login" name="login" label="Email atau Username"
        icon="user" placeholder="nama@email.com atau username"
        autocomplete="username" :autofocus="true"
    />

    <x-password-input id="password" name="password" label="Password" :caps="true" />

    <div class="auth-row">
        <label class="auth-check">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            <span>Ingat saya</span>
        </label>

        <a href="{{ route('password.request') }}" class="auth-link">Lupa password?</a>
    </div>

    <button type="submit" class="auth-submit" data-loading="Memproses...">Masuk</button>
</form>

<div class="auth-divider"><span>belum punya akun?</span></div>

<a href="{{ route('register') }}" class="auth-outline">Buat akun baru</a>

@if (app()->environment('local'))
    <div class="auth-demo">
        <small>Akun demo (klik untuk mengisi otomatis)</small>
        <div>
            <button type="button" class="auth-chip"
                    data-fill-login="admin@kursusku.test" data-fill-password="Admin@12345">👑 Admin</button>
            <button type="button" class="auth-chip"
                    data-fill-login="teja@kursusku.test" data-fill-password="Teja@12345">🎓 Peserta</button>
        </div>
    </div>
@endif

@endsection
