@extends('layouts.auth')

@section('title', 'Lupa Password')
@section('brand_title', 'Tenang, akun Anda bisa dipulihkan.')
@section('brand_text', 'Masukkan email akun Anda dan kami akan membuatkan tautan untuk mengatur ulang password.')

@section('content')

<div class="auth-head">
    <span class="auth-eyebrow">PULIHKAN AKUN</span>
    <h2>Lupa password?</h2>
    <p>Masukkan email yang terdaftar, lalu ikuti tautan reset yang diberikan.</p>
</div>

@if (session('status'))
    <div class="auth-alert auth-alert-success">
        <x-icon name="check-circle" :size="18" /> <span>{{ session('status') }}</span>
    </div>
@endif

@if (session('dev_reset_link'))
    <div class="auth-demo">
        <small>Mode demo: email tidak dikirim, gunakan tombol ini untuk mengatur ulang password.</small>
        <a href="{{ session('dev_reset_link') }}" class="auth-submit auth-submit-link">Atur ulang password sekarang</a>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" novalidate data-auth-form>
    @csrf

    <x-text-input id="email" name="email" label="Email" icon="mail" type="email"
                  placeholder="nama@email.com" autocomplete="email" :autofocus="true" />

    <button type="submit" class="auth-submit" data-loading="Memproses...">Kirim Tautan Reset</button>
</form>

<div class="auth-divider"><span>ingat password?</span></div>

<a href="{{ route('login') }}" class="auth-outline">Kembali ke halaman masuk</a>

@endsection
