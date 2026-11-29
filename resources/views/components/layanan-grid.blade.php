@props(['items'])

{{-- Kartu layanan desa: tiap kartu menuju halaman detail layanannya --}}
@once
<style>
.lyn-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:1rem}
.lyn-card{display:flex;gap:.9rem;align-items:flex-start;background:#fff;border:1px solid var(--line);border-radius:16px;padding:1.1rem 1.15rem;color:inherit;text-decoration:none;min-width:0;transition:transform .25s,box-shadow .25s,border-color .25s}
.lyn-card:hover{transform:translateY(-4px);box-shadow:var(--sh);border-color:var(--g5)}
.lyn-card:focus-visible{outline:2px solid var(--g7);outline-offset:2px}
.lyn-ic{width:42px;height:42px;border-radius:12px;background:var(--g1);color:var(--g7);display:grid;place-items:center;flex:none}
.lyn-ic .ic{width:20px;height:20px}
.lyn-body{min-width:0;flex:1;display:flex;flex-direction:column;gap:.3rem}
.lyn-title{font-size:.98rem;font-weight:700;color:var(--g9);line-height:1.3;overflow-wrap:anywhere}
.lyn-desc{font-size:.8rem;color:var(--mut);line-height:1.45;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;overflow-wrap:anywhere}
.lyn-meta{display:flex;flex-wrap:wrap;gap:.35rem .8rem;font-size:.74rem;color:var(--g7);font-weight:600;margin-top:.15rem}
.lyn-more{font-size:.78rem;font-weight:700;color:var(--g7);margin-top:.2rem}
.lyn-card:hover .lyn-more{text-decoration:underline}
</style>
@endonce

<div class="lyn-grid">
  @foreach($items as $l)
  <a href="{{ route('layanan.show', $l->slug) }}" class="lyn-card reveal">
    <span class="lyn-ic"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.file','') !!}</svg></span>
    <span class="lyn-body">
      <span class="lyn-title">{{ $l->nama }}</span>
      @if($l->deskripsi)<span class="lyn-desc">{{ $l->deskripsi }}</span>@endif
      <span class="lyn-meta">
        @if($l->estimasi_waktu)<span>⏱ {{ $l->estimasi_waktu }}</span>@endif
        <span>{{ $l->biaya ?: 'Gratis' }}</span>
      </span>
      <span class="lyn-more">Lihat detail →</span>
    </span>
  </a>
  @endforeach
</div>
