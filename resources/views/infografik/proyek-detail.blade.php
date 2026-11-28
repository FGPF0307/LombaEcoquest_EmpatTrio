@extends('layouts.app')
@section('title', $proyek->nama . ' — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

<x-page-hero
  :title="$proyek->nama"
  sub="Detail dan progres proyek pembangunan desa"
  icon="road"
/>

<section class="section">
  <div class="container" style="max-width:860px">

    {{-- BACK LINK --}}
    <a href="{{ route('infografis.proyek') }}"
      style="display:inline-flex;align-items:center;gap:.4rem;color:var(--g7);font-size:.88rem;font-weight:600;text-decoration:none;margin-bottom:2rem">
      <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px">{!! config('icons.arrow-left','<path d="M19 12H5m7-7-7 7 7 7"/>') !!}</svg>
      Semua Proyek
    </a>

    {{-- META BADGES --}}
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-bottom:1.75rem">
      @php
        $statusColor = match($proyek->status ?? '') {
          'selesai'     => ['bg'=>'var(--g1)',    'txt'=>'var(--g7)'],
          'berjalan'    => ['bg'=>'#fff9e6',       'txt'=>'#8a6500'],
          default       => ['bg'=>'var(--line)',   'txt'=>'var(--mut)'],
        };
      @endphp
      <span style="background:{{ $statusColor['bg'] }};color:{{ $statusColor['txt'] }};padding:.35rem .9rem;border-radius:99px;font-size:.8rem;font-weight:600">
        {{ ucfirst($proyek->status ?? 'perencanaan') }}
      </span>
      @if($proyek->kategori)
      <span style="background:var(--line);color:var(--mut);padding:.35rem .9rem;border-radius:99px;font-size:.8rem">
        {{ $proyek->kategori }}
      </span>
      @endif
      @if($proyek->tahun)
      <span style="background:var(--line);color:var(--mut);padding:.35rem .9rem;border-radius:99px;font-size:.8rem">
        <svg class="ic" viewBox="0 0 24 24" style="width:12px;height:12px;vertical-align:-.1em;margin-right:.2rem">{!! config('icons.calendar','') !!}</svg>
        {{ $proyek->tahun }}
      </span>
      @endif
      @if($proyek->anggaran)
      <span style="background:var(--g1);color:var(--g7);padding:.35rem .9rem;border-radius:99px;font-size:.8rem;font-weight:600">
        <svg class="ic" viewBox="0 0 24 24" style="width:12px;height:12px;vertical-align:-.1em;margin-right:.2rem">{!! config('icons.wallet','') !!}</svg>
        {{ rupiah_singkat($proyek->anggaran) }}
      </span>
      @endif
    </div>

    {{-- GAMBAR UTAMA --}}
    @if($proyek->media->first())
    <div style="border-radius:20px;overflow:hidden;margin-bottom:2rem;aspect-ratio:16/9;background:var(--g1)">
      <img src="{{ Storage::url($proyek->media->first()->path) }}" alt="{{ $proyek->nama }}"
        style="width:100%;height:100%;object-fit:cover">
    </div>
    @endif

    {{-- DESKRIPSI --}}
    @if($proyek->deskripsi)
    <div style="background:#fff;border-radius:20px;padding:1.75rem;border:1px solid var(--line);margin-bottom:2rem">
      <h3 style="color:var(--g7);margin:0 0 1rem;font-size:1rem">Deskripsi Proyek</h3>
      <p style="color:var(--g9);line-height:1.75;margin:0">{!! nl2br(e($proyek->deskripsi)) !!}</p>
    </div>
    @endif

    {{-- PROGRESS BAR RINGKASAN --}}
    @php $realisasi = $proyek->progres->last()?->persen ?? 0; @endphp
    @if($proyek->progres->count())
    <div class="reveal" style="background:var(--cream);border-radius:20px;padding:1.75rem;margin-bottom:2rem">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem">
        <h3 style="color:var(--g7);margin:0;font-size:1rem">Realisasi Pekerjaan</h3>
        <span style="font-family:'Fraunces',serif;font-weight:700;color:var(--g7);font-size:1.3rem">{{ $realisasi }}%</span>
      </div>
      <div class="bt" style="height:10px"><div class="fill" style="--w:{{ $realisasi }}%"></div></div>
    </div>

    {{-- TIMELINE PROGRES --}}
    <div style="margin-bottom:2rem">
      <h3 style="color:var(--g7);margin-bottom:1.25rem">Riwayat Progres</h3>
      <div style="position:relative;padding-left:1.75rem">
        {{-- vertical line --}}
        <div style="position:absolute;left:.45rem;top:.5rem;bottom:.5rem;width:2px;background:var(--line)"></div>
        @foreach($proyek->progres as $pr)
        <div class="reveal" style="position:relative;padding-bottom:1.5rem">
          {{-- dot --}}
          <div style="position:absolute;left:-1.3rem;top:.3rem;width:10px;height:10px;border-radius:50%;
            background:{{ $loop->last ? 'var(--g7)' : 'var(--g3)' }};
            border:2px solid {{ $loop->last ? 'var(--g7)' : 'var(--g3)' }}"></div>
          <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;margin-bottom:.3rem">
            <span style="font-size:.78rem;color:var(--gold);font-weight:600">
              {{ tgl_id($pr->tanggal) }}
            </span>
            <span style="font-size:.8rem;font-weight:700;color:var(--g7)">{{ $pr->persen }}%</span>
          </div>
          @if($pr->deskripsi)
          <p style="font-size:.88rem;color:var(--g9);margin:0">{{ $pr->deskripsi }}</p>
          @endif
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- DOKUMENTASI (sisa foto) --}}
    @if($proyek->media->count() > 1)
    <div>
      <h3 style="color:var(--g7);margin-bottom:1.25rem">Dokumentasi</h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1rem">
        @foreach($proyek->media->skip(1) as $m)
        <div style="border-radius:14px;overflow:hidden;aspect-ratio:4/3;background:var(--g1)">
          <img src="{{ Storage::url($m->path) }}" alt="{{ $proyek->nama }}"
            style="width:100%;height:100%;object-fit:cover" loading="lazy">
        </div>
        @endforeach
      </div>
    </div>
    @endif

  </div>
</section>

@endsection
