@extends('layouts.app')
@section('title', $berita->judul . ' — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

<x-page-hero :title="$berita->judul" :sub="tgl_id($berita->published_at ?? $berita->created_at)" icon="news" />

<section class="section">
  <div class="container" style="max-width:860px">

    <a href="{{ route('kabar') }}"
      style="display:inline-flex;align-items:center;gap:.4rem;color:var(--g7);font-size:.88rem;font-weight:600;text-decoration:none;margin-bottom:2rem">
      <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px">{!! config('icons.arrow-left','<path d="M19 12H5m7-7-7 7 7 7"/>') !!}</svg>
      Kabar &amp; Agenda
    </a>

    @if($berita->kategori)
    <div style="margin-bottom:1rem">
      <span style="background:var(--g1);color:var(--g7);padding:.3rem .8rem;border-radius:99px;font-size:.8rem;font-weight:600">
        {{ $berita->kategori }}
      </span>
    </div>
    @endif

    @if($berita->media->first())
    <div style="border-radius:20px;overflow:hidden;margin-bottom:2rem;aspect-ratio:16/9;background:var(--g1)">
      <img src="{{ Storage::url($berita->media->first()->path) }}" alt="{{ $berita->judul }}"
        style="width:100%;height:100%;object-fit:cover">
    </div>
    @endif

    <div style="background:#fff;border-radius:20px;padding:2rem;border:1px solid var(--line);margin-bottom:2rem">
      <div style="line-height:1.8;color:var(--g9)">{!! nl2br(e($berita->isi)) !!}</div>
    </div>

    @if($lainnya->count())
    <h3 style="color:var(--g7);margin-bottom:1.25rem">Berita Lainnya</h3>
    <div class="grid-3">
      @foreach($lainnya as $l)
      <a href="{{ route('kabar.show', $l->slug) }}" class="card reveal" style="text-decoration:none;color:inherit">
        @if($l->thumbnail)
          <img class="card-img" src="{{ Storage::url($l->thumbnail->path) }}" alt="{{ $l->judul }}" loading="lazy">
        @else
          <div class="card-img" style="background:var(--g2);display:grid;place-items:center">
            <svg class="ic" viewBox="0 0 24 24" style="width:36px;height:36px;color:var(--g5)">{!! config('icons.news','') !!}</svg>
          </div>
        @endif
        <div class="card-body">
          <div class="card-meta">{{ tgl_id($l->published_at ?? $l->created_at) }}</div>
          <div class="card-title">{{ $l->judul }}</div>
        </div>
      </a>
      @endforeach
    </div>
    @endif

  </div>
</section>

@endsection
