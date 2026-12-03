@extends('layouts.app')

@section('title', 'Pendaftaran Kursus - KursusKu')

@section('content')
<div class="container py-5" style="max-width: 980px">

    <div class="page-hero">
        <div class="hero-eyebrow">KURSUSKU / PENDAFTARAN PUBLIK</div>
        <h1 class="h3 fw-bold mb-2">Daftar Kursus</h1>
        <p class="mb-0 opacity-75">
            Isi formulir di bawah untuk mendaftar. Tidak perlu login atau membuat akun.
        </p>
    </div>

    {{-- HASIL PENDAFTARAN BERHASIL --}}
    @if (session('registered'))
        @php $done = session('registered'); @endphp
        <div class="reg-success" role="status">
            <img src="{{ $done['photo_url'] }}" alt="Foto {{ $done['name'] }}"
                 class="avatar-img" style="width:72px;height:72px"
                 onerror="this.onerror=null;this.src='{{ asset(\App\Models\Participant::DEFAULT_AVATAR) }}';">
            <div>
                <h2>Pendaftaran berhasil, {{ $done['name'] }}!</h2>
                <p>Anda terdaftar pada kursus <strong>{{ $done['course'] }}</strong>.</p>
                <p class="small mt-1">
                    @if ($done['is_new'])
                        Data peserta baru dibuat untuk <strong>{{ $done['email'] }}</strong>.
                    @else
                        Email <strong>{{ $done['email'] }}</strong> sudah terdaftar, jadi data peserta lama digunakan.
                    @endif
                </p>
            </div>
        </div>
    @endif

    <div class="row g-4">

        {{-- FORM --}}
        <div class="col-lg-8">
            <div class="form-card">

                <div class="mb-4">
                    <h2 class="h5 fw-bold mb-1">Formulir Pendaftaran</h2>
                    <p class="small mb-0" style="color: var(--muted)">
                        Kolom bertanda <span class="text-danger">*</span> wajib diisi.
                    </p>
                </div>

                @if ($courses->isEmpty())
                    <div class="note-box">
                        <strong>Belum ada kursus yang dibuka.</strong>
                        <p class="small mb-0 mt-1">Silakan kembali lagi nanti.</p>
                    </div>
                @else

                <form method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data" novalidate id="registrationForm">
                    @csrf

                    {{-- Course --}}
                    <div class="mb-4">
                        <label for="course_id" class="form-label">Kursus <span class="text-danger">*</span></label>
                        <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror">
                            <option value="">-- Pilih kursus --</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected(old('course_id', $selected) == $course->id)>
                                    {{ $course->code }} — {{ $course->name }}
                                    (Rp {{ number_format($course->fee, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('course_id') <span class="invalid-text">{{ $message }}</span> @enderror
                        <div id="availability" class="alert alert-secondary mt-3 mb-0 py-2 small">
                            Pilih kursus untuk melihat sisa kursi.
                        </div>
                    </div>

                    {{-- Nama --}}
                    <div class="mb-4">
                        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" maxlength="100"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Contoh: Teja Lesmana Zuhri" autocomplete="name">
                        @error('name') <span class="invalid-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="row">
                        {{-- Email --}}
                        <div class="col-md-6 mb-4">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" maxlength="120"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="nama@email.com" autocomplete="email">
                            @error('email') <span class="invalid-text">{{ $message }}</span> @enderror
                        </div>

                        {{-- No. HP --}}
                        <div class="col-md-6 mb-4">
                            <label for="phone" class="form-label">No. HP <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" maxlength="20"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="081234567890" autocomplete="tel" inputmode="tel">
                            @error('phone') <span class="invalid-text">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Foto --}}
                    <div class="mb-4">
                        <label for="photo" class="form-label">Foto Participant <span class="small fw-normal" style="color: var(--muted)">(opsional)</span></label>
                        <div class="photo-upload">
                            <img id="photoPreview" class="avatar-img photo-preview"
                                 src="{{ asset(\App\Models\Participant::DEFAULT_AVATAR) }}" alt="Pratinjau foto"
                                 data-default="{{ asset(\App\Models\Participant::DEFAULT_AVATAR) }}">
                            <div class="flex-grow-1">
                                <input type="file" name="photo" id="photo"
                                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                       class="form-control @error('photo') is-invalid @enderror">
                                <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                                <span id="photoClientError" class="invalid-text" style="display:none"></span>
                                @error('photo') <span class="invalid-text">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="note-box mb-4">
                        <strong>Ketentuan</strong>
                        <ul class="small mt-1">
                            <li>Jika email Anda sudah pernah terdaftar, data peserta lama akan digunakan.</li>
                            <li>Satu email hanya dapat mendaftar satu kali pada kursus yang sama.</li>
                            <li>Hanya kursus berstatus <em>open</em> yang dapat dipilih.</li>
                        </ul>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn form-submit">Daftar</button>
                        <a href="{{ route('home') }}#katalog" class="btn btn-outline-secondary px-4">Lihat Katalog</a>
                    </div>
                </form>

                @endif
            </div>
        </div>

        {{-- INFO --}}
        <div class="col-lg-4">
            <div class="panel-card mb-4">
                <h5 class="mb-3">Kursus Dibuka</h5>
                <ul class="info-list">
                    @forelse ($courses as $course)
                        <li>
                            <span>{{ $course->code }}</span>
                            <strong>{{ $course->name }}</strong>
                        </li>
                    @empty
                        <li><span>Belum ada kursus open.</span></li>
                    @endforelse
                </ul>
            </div>

            <div class="panel-card">
                <h5>Staff KursusKu?</h5>
                <p class="small" style="color: var(--muted)">Admin dan operator dapat mengelola data peserta setelah login.</p>
                <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100">Masuk sebagai Staff</a>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input   = document.getElementById('photo');
    const preview = document.getElementById('photoPreview');
    const errBox  = document.getElementById('photoClientError');

    if (!input || !preview) return;

    const allowed = ['image/jpeg', 'image/png', 'image/webp'];

    function reset(message) {
        errBox.textContent = message;
        errBox.style.display = 'block';
        // File tidak dihapus dari input: server tetap menolaknya saat form dikirim
        preview.src = preview.dataset.default;
    }

    input.addEventListener('change', function () {
        errBox.style.display = 'none';
        const file = this.files[0];

        if (!file) {
            preview.src = preview.dataset.default;
            return;
        }

        // Peringatan awal di browser (pemeriksaan resmi tetap di server)
        if (!allowed.includes(file.type)) {
            reset('File harus berupa gambar JPG, JPEG, PNG, atau WEBP.');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            reset('Ukuran foto maksimal 2 MB.');
            return;
        }

        preview.src = URL.createObjectURL(file);
    });
});
</script>
@endpush
