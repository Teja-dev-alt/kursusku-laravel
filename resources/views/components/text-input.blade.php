@props([
    'id', 'name', 'label',
    'icon' => 'user', 'type' => 'text', 'value' => null,
    'placeholder' => '', 'autocomplete' => 'off',
    'autofocus' => false, 'readonly' => false, 'required' => false, 'hint' => null,
])
<div class="auth-field">
    <label for="{{ $id }}">{{ $label }}@if($required) <span class="req">*</span>@endif</label>
    <div class="auth-input @error($name) is-invalid @enderror">
        <x-icon :name="$icon" />
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            autocomplete="{{ $autocomplete }}"
            @if($autofocus) autofocus @endif
            @if($readonly) readonly @endif
        >
    </div>
    @if($hint)<small class="auth-hint">{{ $hint }}</small>@endif
    @error($name)<small class="auth-error">{{ $message }}</small>@enderror
</div>
