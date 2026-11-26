@extends('layouts.auth')

@section('title', 'Reset Password')
@section('brand_title', 'Buat password baru yang kuat.')
@section('brand_text', 'Gunakan kombinasi huruf dan angka agar akun Anda lebih aman.')

@section('content')

<div class="auth-head">
    <span class="auth-eyebrow">KEAMANAN</span>
    <h2>Atur password baru</h2>
    <p>Password baru minimal 8 karakter dan mengandung huruf serta angka.</p>
</div>

<form method="POST" action="{{ route('password.update') }}" novalidate data-auth-form>
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <x-text-input id="email" name="email" label="Email" icon="mail" type="email"
                  :value="$email" :readonly="true" autocomplete="email" />

    <x-password-input id="password" name="password" label="Password Baru"
                      placeholder="Minimal 8 karakter, huruf + angka"
                      autocomplete="new-password" :strength="true" :caps="true" />

    <x-password-input id="password_confirmation" name="password_confirmation"
                      label="Ulangi Password Baru" placeholder="Ketik ulang password baru"
                      autocomplete="new-password" />

    <button type="submit" class="auth-submit" data-loading="Menyimpan...">Simpan Password Baru</button>
</form>

<div class="auth-divider"><span>batal?</span></div>

<a href="{{ route('login') }}" class="auth-outline">Kembali ke halaman masuk</a>

@endsection
