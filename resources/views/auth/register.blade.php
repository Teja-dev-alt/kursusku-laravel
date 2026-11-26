@extends('layouts.auth')

@section('title', 'Daftar')
@section('brand_title', 'Mulai perjalanan belajarmu hari ini.')
@section('brand_text', 'Buat akun gratis untuk mendaftar kursus, memantau pendaftaran, dan mengelola profil Anda.')

@section('content')

<div class="auth-head">
    <span class="auth-eyebrow">AKUN BARU</span>
    <h2>Buat akun KursusKu</h2>
    <p>Isi data berikut untuk mulai menggunakan KursusKu UIN.</p>
</div>

<form method="POST" action="{{ route('register.store') }}" novalidate data-auth-form>
    @csrf

    <x-text-input id="name" name="name" label="Nama Lengkap" icon="user"
                  placeholder="Nama sesuai identitas" autocomplete="name" :autofocus="true" />

    <x-text-input id="username" name="username" label="Username" icon="user"
                  placeholder="contoh: teja_zuhri" autocomplete="username"
                  hint="Huruf, angka, strip (-) dan garis bawah (_), minimal 4 karakter." />

    <x-text-input id="email" name="email" label="Email" icon="mail" type="email"
                  placeholder="nama@email.com" autocomplete="email" />

    <x-password-input id="password" name="password" label="Password"
                      placeholder="Minimal 8 karakter, huruf + angka"
                      autocomplete="new-password" :strength="true" :caps="true" />

    <x-password-input id="password_confirmation" name="password_confirmation"
                      label="Ulangi Password" placeholder="Ketik ulang password"
                      autocomplete="new-password" />

    <button type="submit" class="auth-submit" data-loading="Membuat akun...">Daftar Sekarang</button>
</form>

<div class="auth-divider"><span>sudah punya akun?</span></div>

<a href="{{ route('login') }}" class="auth-outline">Masuk</a>

@endsection
