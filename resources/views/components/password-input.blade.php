@props([
    'id' => 'password', 'name' => 'password', 'label' => 'Password',
    'placeholder' => 'Masukkan password', 'autocomplete' => 'current-password',
    'strength' => false, 'caps' => false, 'bag' => null,
])
@php
    $err = $bag ? $errors->getBag($bag)->first($name) : $errors->first($name);
@endphp
<div class="auth-field">
    <label for="{{ $id }}">{{ $label }}</label>
    <div class="auth-input @if($err) is-invalid @endif">
        <x-icon name="lock" />
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="password"
            placeholder="{{ $placeholder }}"
            autocomplete="{{ $autocomplete }}"
            @if($strength) data-strength @endif
            @if($caps) data-capslock="caps-{{ $id }}" @endif
        >
        <button type="button" class="auth-eye" data-toggle-password="#{{ $id }}" aria-label="Tampilkan password">
            <span class="eye-on"><x-icon name="eye" /></span>
            <span class="eye-off" hidden><x-icon name="eye-off" /></span>
        </button>
    </div>
    @if($caps)<small id="caps-{{ $id }}" class="auth-warn" hidden>⚠️ Caps Lock sedang aktif</small>@endif
    @if($err)<small class="auth-error">{{ $err }}</small>@endif
    @if($strength)
        <div class="auth-strength" id="strengthMeter" data-level="0"><span></span><span></span><span></span><span></span></div>
        <small id="strengthText" class="auth-hint">Masukkan password</small>
    @endif
</div>
