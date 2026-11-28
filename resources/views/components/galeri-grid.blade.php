@props(['items'])

{{-- Grid galeri: ukuran foto seragam, berbingkai, urut terbaru → terlama
     (kiri ke kanan, lanjut ke baris berikutnya saat sudah penuh). --}}
@once
<style>
.gx-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1.25rem}
@media (max-width:1024px){.gx-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media (max-width:768px){.gx-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:.9rem}}
@media (max-width:420px){.gx-grid{grid-template-columns:minmax(0,1fr)}}
.gx-item{margin:0;background:#fff;padding:10px 10px 0;border-radius:14px;border:1px solid var(--line);box-shadow:0 4px 14px rgba(16,48,36,.08);transition:transform .2s,box-shadow .2s;display:flex;flex-direction:column}
.gx-item:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(16,48,36,.14)}
.gx-frame{aspect-ratio:4/3;border-radius:8px;overflow:hidden;background:var(--g1);outline:1px solid rgba(0,0,0,.06);outline-offset:-1px}
.gx-frame img{width:100%;height:100%;object-fit:cover;display:block}
.gx-cap{padding:.7rem .2rem .85rem;display:flex;flex-direction:column;gap:.35rem}
.gx-tag{align-self:flex-start;font-size:.68rem;font-weight:700;letter-spacing:.02em;color:var(--g7);background:var(--g1);border-radius:6px;padding:.2rem .55rem;line-height:1.3}
.gx-title{font-size:.84rem;color:var(--g9);line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.gx-date{font-size:.72rem;color:var(--mut)}
</style>
@endonce

<div class="gx-grid">
  @foreach($items as $g)
  @php $judul = $g->judulFoto(); @endphp
  <figure class="gx-item reveal">
    <div class="gx-frame">
      <img src="{{ $g->url() }}" alt="{{ $judul ?? $g->kategoriLabel() }}" loading="lazy">
    </div>
    <figcaption class="gx-cap">
      <span class="gx-tag">{{ $g->kategoriLabel() }}</span>
      @if($judul)<span class="gx-title">{{ $judul }}</span>@endif
      <span class="gx-date">{{ tgl_id($g->created_at) }}</span>
    </figcaption>
  </figure>
  @endforeach
</div>
