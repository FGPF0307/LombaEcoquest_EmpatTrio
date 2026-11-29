@extends('layouts.app')
@section('title', $item->nama . ' — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

<x-page-hero :title="$item->nama" :sub="ucfirst($item->tipe ?? 'Potensi') . ' Desa ' . ($desa->nama_desa ?? '')" icon="landmark" />

<section class="section">
  <div class="container" style="max-width:860px">

    <a href="{{ route('potensi.index') }}"
      style="display:inline-flex;align-items:center;gap:.4rem;color:var(--g7);font-size:.88rem;font-weight:600;text-decoration:none;margin-bottom:2rem">
      <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px">{!! config('icons.arrow-left','<path d="M19 12H5m7-7-7 7 7 7"/>') !!}</svg>
      Semua Potensi
    </a>

    {{-- BADGES --}}
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-bottom:1.75rem">
      @if($item->tipe)
      <span style="background:var(--g1);color:var(--g7);padding:.35rem .9rem;border-radius:99px;font-size:.8rem;font-weight:600">
        {{ ucfirst($item->tipe) }}
      </span>
      @endif
      @if($item->is_featured)
      <span style="background:#fff9e6;color:#8a6500;padding:.35rem .9rem;border-radius:99px;font-size:.8rem;font-weight:600">
        Potensi Unggulan
      </span>
      @endif
    </div>

    {{-- GAMBAR UTAMA --}}
    @php $fotoUtama = img_file('potensi', $item->slug) ?? ($item->media->first() ? Storage::url($item->media->first()->path) : null); @endphp
    @if($fotoUtama)
    <div style="border-radius:20px;overflow:hidden;margin-bottom:2rem;aspect-ratio:16/9;background:var(--g1)">
      <img src="{{ $fotoUtama }}" alt="{{ $item->nama }}"
        style="width:100%;height:100%;object-fit:cover">
    </div>
    @endif

    {{-- INFO CARDS --}}
    @if($item->lokasi || $item->jam_buka || $item->harga_tiket || $item->kontak)
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:1rem;margin-bottom:2rem">
      @if($item->lokasi)
      <div style="background:var(--cream);border-radius:14px;padding:1rem;border:1px solid var(--line)">
        <div style="font-size:.75rem;color:var(--mut);margin-bottom:.25rem">Lokasi</div>
        <div style="font-size:.88rem;font-weight:600;color:var(--g9)">{{ $item->lokasi }}</div>
      </div>
      @endif
      @if($item->jam_buka)
      <div style="background:var(--cream);border-radius:14px;padding:1rem;border:1px solid var(--line)">
        <div style="font-size:.75rem;color:var(--mut);margin-bottom:.25rem">Jam Buka</div>
        <div style="font-size:.88rem;font-weight:600;color:var(--g9)">{{ $item->jam_buka }}</div>
      </div>
      @endif
      @if($item->harga_tiket)
      <div style="background:var(--cream);border-radius:14px;padding:1rem;border:1px solid var(--line)">
        <div style="font-size:.75rem;color:var(--mut);margin-bottom:.25rem">Harga Tiket</div>
        <div style="font-size:.88rem;font-weight:600;color:var(--g9)">{{ $item->harga_tiket }}</div>
      </div>
      @endif
      @if($item->kontak)
      <div style="background:var(--cream);border-radius:14px;padding:1rem;border:1px solid var(--line)">
        <div style="font-size:.75rem;color:var(--mut);margin-bottom:.25rem">Kontak</div>
        <div style="font-size:.88rem;font-weight:600;color:var(--g9)">{{ $item->kontak }}</div>
      </div>
      @endif
    </div>
    @endif

    {{-- JADWAL PENTAS --}}
    @if($item->jadwal_pentas)
    <div style="background:#fff9e6;border-radius:16px;padding:1.25rem 1.5rem;margin-bottom:2rem;border:1px solid #f0d87a">
      <div style="font-size:.8rem;color:#8a6500;font-weight:600;margin-bottom:.4rem">
        <svg class="ic" viewBox="0 0 24 24" style="width:14px;height:14px;vertical-align:-.1em;margin-right:.3rem">{!! config('icons.calendar','') !!}</svg>
        Jadwal Pentas
      </div>
      <p style="margin:0;color:var(--g9);font-size:.88rem">{{ $item->jadwal_pentas }}</p>
    </div>
    @endif

    {{-- DESKRIPSI --}}
    @if($item->deskripsi)
    <div style="background:#fff;border-radius:20px;padding:1.75rem;border:1px solid var(--line);margin-bottom:2rem">
      <h3 style="color:var(--g7);margin:0 0 1rem;font-size:1rem">Deskripsi</h3>
      <p style="color:var(--g9);line-height:1.75;margin:0">{!! nl2br(e($item->deskripsi)) !!}</p>
    </div>
    @endif

    {{-- GALERI FOTO --}}
    @if($item->media->count() > 1)
    <div style="margin-bottom:2rem">
      <h3 style="color:var(--g7);margin-bottom:1.25rem">Galeri Foto</h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1rem">
        @foreach($item->media->skip(1) as $m)
        <div style="border-radius:14px;overflow:hidden;aspect-ratio:4/3;background:var(--g1)">
          <img src="{{ Storage::url($m->path) }}" alt="{{ $item->nama }}"
            style="width:100%;height:100%;object-fit:cover" loading="lazy">
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- LAINNYA --}}
    @if($lainnya->count())
    <div>
      <h3 style="color:var(--g7);margin-bottom:1.25rem">Potensi Lainnya</h3>
      <div class="grid-3">
        @foreach($lainnya as $l)
        <a href="{{ route('potensi.show', $l->slug) }}" class="card reveal" style="text-decoration:none">
          @if($l->thumbnail)
          <img class="card-img" src="{{ Storage::url($l->thumbnail->path) }}" alt="{{ $l->nama }}" loading="lazy">
          @else
          <div class="card-img" style="background:var(--g2);display:grid;place-items:center">
            <svg class="ic" viewBox="0 0 24 24" style="width:36px;height:36px;color:var(--g5)">{!! config('icons.landmark','') !!}</svg>
          </div>
          @endif
          <div class="card-body">
            @if($l->tipe)<div style="font-size:.75rem;color:var(--g7);font-weight:600;margin-bottom:.3rem">{{ ucfirst($l->tipe) }}</div>@endif
            <div class="card-title">{{ $l->nama }}</div>
          </div>
        </a>
        @endforeach
      </div>
    </div>
    @endif

  </div>
</section>

@endsection
