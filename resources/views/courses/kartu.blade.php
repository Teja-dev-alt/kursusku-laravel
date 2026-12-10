<style>
  .kartu-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:28px}
  .kartu{background:#fff;color:#222;border-radius:14px;overflow:hidden;box-shadow:0 4px 18px rgba(0,0,0,.2)}
  .kartu .cover{width:100%;height:220px;object-fit:cover;display:block}
  .kartu .isi{padding:22px}
  .kartu .baris{display:flex;justify-content:space-between;align-items:center;gap:8px}
  .kartu h4{margin:14px 0 6px}
  .kartu p{color:#666;min-height:48px}
</style>

<div class="kartu-grid">
@foreach (\App\Models\Course::all() as $c)
  @php
    $tgl = $c->start_date ?? $c->tanggal_mulai;
    $harga = $c->price ?? $c->fee ?? $c->biaya ?? 0;
  @endphp
  <div class="kartu">
    <img class="cover" src="{{ $c->cover_url }}" alt="cover">
    <div class="isi">
      <div class="baris">
        @if ($c->icon_url)
          <img src="{{ $c->icon_url }}" width="48" height="48" alt="icon">
        @endif
        <small>{{ $c->code ?? $c->kode }}</small>
      </div>
      <h4>{{ $c->name ?? $c->title ?? $c->nama }}</h4>
      <p>{{ $c->description ?? $c->deskripsi }}</p>
      <div class="baris">
        <strong>Rp {{ number_format($harga, 0, ',', '.') }}</strong>
        <span>{{ $tgl ? \Carbon\Carbon::parse($tgl)->format('d M Y') : '' }}</span>
      </div>
    </div>
  </div>
@endforeach
</div>