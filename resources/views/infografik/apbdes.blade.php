@extends('layouts.app')
@section('title', 'APBDes — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

<x-page-hero title="APBDes" sub="Anggaran Pendapatan &amp; Belanja Desa — transparansi keuangan {{ $desa->nama_desa ?? '' }}" icon="wallet" />

<section class="section">
  <div class="container">

    @forelse($apbdes as $a)
    @php
      $pend = $a->rincian->where('jenis','pendapatan')->sortByDesc('jumlah');
      $bel  = $a->rincian->where('jenis','belanja')->sortByDesc('jumlah');
      $totPend = $pend->sum('jumlah');
      $totBel  = $bel->sum('jumlah');
    @endphp

    <div class="reveal" style="margin-bottom:3rem;background:#fff;border-radius:24px;padding:2rem;border:1px solid var(--line);box-shadow:var(--sh)">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;margin-bottom:1.75rem;padding-bottom:1.25rem;border-bottom:1px solid var(--line)">
        <div>
          <h2 style="color:var(--g7);margin:0">{{ $a->judul }}</h2>
          <p style="color:var(--mut);font-size:.85rem;margin:.25rem 0 0">Tahun Anggaran {{ $a->tahun }}</p>
        </div>
        @if($a->status)
        <span style="background:{{ $a->status === 'final' ? 'var(--g1)' : '#fff9e6' }};color:{{ $a->status === 'final' ? 'var(--g7)' : '#8a6500' }};padding:.35rem .9rem;border-radius:99px;font-size:.8rem;font-weight:600">
          {{ ucfirst($a->status) }}
        </span>
        @endif
      </div>

      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:2rem">

        {{-- PENDAPATAN --}}
        @if($pend->count())
        <div>
          <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1.25rem">
            <div style="width:12px;height:12px;border-radius:3px;background:var(--g7)"></div>
            <h3 style="font-size:1rem;margin:0;color:var(--g7)">Pendapatan</h3>
            <span style="margin-left:auto;font-family:'Fraunces',serif;font-weight:600;color:var(--g7)">{{ rupiah_singkat($totPend) }}</span>
          </div>
          <div class="bars">
            @foreach($pend as $r)
            <div class="bar">
              <span>{{ $r->uraian }}</span>
              <div class="bt"><div class="fill" style="--w:{{ $totPend > 0 ? round($r->jumlah/$totPend*100,1) : 0 }}%"></div></div>
              <span>{{ rupiah_singkat($r->jumlah) }}</span>
            </div>
            @endforeach
          </div>
        </div>
        @endif

        {{-- BELANJA --}}
        @if($bel->count())
        <div>
          <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1.25rem">
            <div style="width:12px;height:12px;border-radius:3px;background:var(--gold)"></div>
            <h3 style="font-size:1rem;margin:0;color:var(--g9)">Belanja</h3>
            <span style="margin-left:auto;font-family:'Fraunces',serif;font-weight:600;color:var(--g9)">{{ rupiah_singkat($totBel) }}</span>
          </div>
          <div class="bars gold">
            @foreach($bel as $r)
            <div class="bar">
              <span>{{ $r->uraian }}</span>
              <div class="bt"><div class="fill" style="--w:{{ $totBel > 0 ? round($r->jumlah/$totBel*100,1) : 0 }}%"></div></div>
              <span>{{ rupiah_singkat($r->jumlah) }}</span>
            </div>
            @endforeach
          </div>
        </div>
        @endif

      </div>

      {{-- RINGKASAN --}}
      @if($a->rincian->count())
      <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid var(--line);display:flex;gap:1rem;flex-wrap:wrap">
        @if($totPend)
        <div style="background:var(--g1);border-radius:12px;padding:.75rem 1.25rem;flex:1;min-width:140px">
          <div style="font-size:.75rem;color:var(--mut);margin-bottom:.2rem">Total Pendapatan</div>
          <div style="font-family:'Fraunces',serif;font-weight:700;color:var(--g7);font-size:1.1rem">{{ rupiah_singkat($totPend) }}</div>
        </div>
        @endif
        @if($totBel)
        <div style="background:#fffae6;border-radius:12px;padding:.75rem 1.25rem;flex:1;min-width:140px">
          <div style="font-size:.75rem;color:var(--mut);margin-bottom:.2rem">Total Belanja</div>
          <div style="font-family:'Fraunces',serif;font-weight:700;color:var(--g9);font-size:1.1rem">{{ rupiah_singkat($totBel) }}</div>
        </div>
        @endif
      </div>
      @endif

    </div>
    @empty
    <div style="text-align:center;padding:4rem 0;color:var(--mut)">
      <svg class="ic" viewBox="0 0 24 24" style="width:48px;height:48px;margin-bottom:1rem">{!! config('icons.wallet','') !!}</svg>
      <p>Belum ada data APBDes.</p>
    </div>
    @endforelse

  </div>
</section>

@endsection
