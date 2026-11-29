@props(['min' => 9])
@php
  $fotos = img_folder('galeri');
  $total = max(count($fotos), $min);
  $pola  = ['big', '', 'tall', '', 'wide', '', '', 'wide', 'wide'];
  $penuh = intdiv($total, 9) * 9;
  $sisa  = $total - $penuh;
  $kelas = fn ($i) => $i < $penuh ? $pola[$i % 9] : ($sisa >= 4 && $i - $penuh < 4 ? $pola[$i - $penuh] : '');
@endphp
<div class="kolase" role="list">
  @for($i = 0; $i < $total; $i++)
    @php $foto = $fotos[$i] ?? null; @endphp
    @if($foto)
    <a class="kolase-item {{ $kelas($i) }}" role="listitem" href="{{ $foto }}" target="_blank" rel="noopener" aria-label="Lihat foto galeri {{ $i + 1 }}">
      <img src="{{ $foto }}" alt="Foto galeri desa {{ $i + 1 }}" loading="lazy">
    </a>
    @else
    <div class="kolase-item kolase-item--empty {{ $kelas($i) }}" role="listitem" aria-hidden="true">
      <svg class="ic" viewBox="0 0 24 24">{!! config('icons.image', '<rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/>') !!}</svg>
    </div>
    @endif
  @endfor
</div>
