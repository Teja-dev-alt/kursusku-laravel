@props(['participant' => null, 'size' => 44])
<img
    src="{{ $participant ? $participant->photo_url : asset(\App\Models\Participant::DEFAULT_AVATAR) }}"
    alt="Foto {{ $participant?->name ?? 'participant' }}"
    width="{{ $size }}"
    height="{{ $size }}"
    loading="lazy"
    {{ $attributes->merge(['class' => 'avatar-img']) }}
    style="width: {{ $size }}px; height: {{ $size }}px;"
    onerror="this.onerror=null;this.src='{{ asset(\App\Models\Participant::DEFAULT_AVATAR) }}';"
>
