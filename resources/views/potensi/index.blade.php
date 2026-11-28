@extends('layouts.app')
@section('title', 'Wisata & Budaya — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

<x-page-hero title="Wisata &amp; Budaya" sub="Potensi wisata, budaya, dan alam Desa {{ $desa->nama_desa ?? '' }}" icon="landmark" />

{{-- FILTER TIPE --}}
<section style="background:var(--cream);padding:1.25rem 0;border-bottom:1px solid var(--line)">
  <div class="container">
    <div style="display:flex;gap:.5rem;flex-wrap:wrap">
      @php
        $tipeOptions = ['' => 'Semua', 'wisata' => 'Wisata', 'budaya' => 'Budaya', 'alam' => 'Alam', 'pertanian' => 'Pertanian'];
        $tipeAktif = request('tipe', '');
      @endphp
      @foreach($tipeOptions as $val => $label)
      <a href="{{ route('potensi.index', $val ? ['tipe' => $val] : []) }}"
        style="padding:.4rem 1rem;border-radius:99px;font-size:.82rem;font-weight:600;text-decoration:none;
          background:{{ $tipeAktif === $val ? 'var(--g7)' : '#fff' }};
          color:{{ $tipeAktif === $val ? '#fff' : 'var(--g7)' }};
          border:1px solid {{ $tipeAktif === $val ? 'var(--g7)' : 'var(--line)' }}">
        {{ $label }}
      </a>
      @endforeach
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      @forelse($potensi as $p)
      <a href="{{ route('potensi.show', $p->slug) }}" class="card reveal" style="text-decoration:none;color:inherit">
        @if($p->thumbnail)
          <img class="card-img" src="{{ Storage::url($p->thumbnail->path) }}" alt="{{ $p->nama }}" loading="lazy">
        @else
          <div class="card-img" style="background:var(--g1);display:grid;place-items:center">
            <svg class="ic" viewBox="0 0 24 24" style="width:40px;height:40px;color:var(--g5)">{!! config('icons.landmark','') !!}</svg>
          </div>
        @endif
        <div class="card-body">
          <div style="display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.4rem">
            @if($p->tipe)
            <span style="font-size:.72rem;font-weight:600;padding:.2rem .6rem;border-radius:99px;background:var(--g1);color:var(--g7)">{{ ucfirst($p->tipe) }}</span>
            @endif
            @if($p->is_featured)
            <span style="font-size:.72rem;font-weight:600;padding:.2rem .6rem;border-radius:99px;background:#fff9e6;color:#8a6500">Unggulan</span>
            @endif
          </div>
          <div class="card-title">{{ $p->nama }}</div>
          @if($p->ringkasan)
          <p class="card-text" style="color:var(--mut);font-size:.85rem;margin-top:.4rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $p->ringkasan }}</p>
          @endif
          @if($p->lokasi)
          <div style="font-size:.78rem;color:var(--g7);margin-top:.5rem">
            <svg class="ic" viewBox="0 0 24 24" style="width:12px;height:12px;vertical-align:-.1em;margin-right:.2rem">{!! config('icons.pin','') !!}</svg>
            {{ $p->lokasi }}
          </div>
          @endif
        </div>
      </a>
      @empty
      <div style="grid-column:1/-1;text-align:center;padding:4rem 0;color:var(--mut)">
        <svg class="ic" viewBox="0 0 24 24" style="width:48px;height:48px;margin-bottom:1rem">{!! config('icons.landmark','') !!}</svg>
        <p>Belum ada data potensi desa.</p>
      </div>
      @endforelse
    </div>
  </div>
</section>

@endsection
