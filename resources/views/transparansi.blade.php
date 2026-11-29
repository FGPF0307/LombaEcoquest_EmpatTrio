@extends('layouts.app')
@section('title', 'Transparansi Dana Desa — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

<x-page-hero title="Transparansi Dana Desa" sub="APBDes, proyek pembangunan, dan dokumen publik {{ $desa->nama_desa ?? '' }}" icon="wallet" />

{{-- TAB NAV --}}
<div style="background:#fff;border-bottom:2px solid var(--line);position:sticky;top:0;z-index:50">
  <div class="container">
    <div style="display:flex;gap:0;overflow-x:auto">
      <button data-tab="tab-apbdes" data-panel="panel-apbdes"
        style="padding:.85rem 1.5rem;font-size:.88rem;font-weight:600;color:var(--g7);background:none;border:none;cursor:pointer;border-bottom:2px solid var(--g7);margin-bottom:-2px;white-space:nowrap">
        APBDes
      </button>
      <button data-tab="tab-proyek" data-panel="panel-proyek"
        style="padding:.85rem 1.5rem;font-size:.88rem;font-weight:600;color:var(--mut);background:none;border:none;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;white-space:nowrap">
        Proyek
      </button>
      <button data-tab="tab-dokumen" data-panel="panel-dokumen"
        style="padding:.85rem 1.5rem;font-size:.88rem;font-weight:600;color:var(--mut);background:none;border:none;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;white-space:nowrap">
        Dokumen
      </button>
    </div>
  </div>
</div>

{{-- PANEL APBDES --}}
<div id="panel-apbdes" class="section">
  <div class="container">
    @forelse($apbdes as $a)
    @php
      $pend   = $a->rincian->where('jenis','pendapatan')->sortByDesc('jumlah');
      $bel    = $a->rincian->where('jenis','belanja')->sortByDesc('jumlah');
      $totP   = $pend->sum('jumlah');
      $totB   = $bel->sum('jumlah');
    @endphp
    <div class="reveal" style="margin-bottom:2.5rem;background:#fff;border-radius:24px;padding:2rem;border:1px solid var(--line);box-shadow:var(--sh)">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid var(--line)">
        <div>
          <h2 style="color:var(--g7);margin:0">{{ $a->judul }}</h2>
          <p style="color:var(--mut);font-size:.85rem;margin:.2rem 0 0">Tahun Anggaran {{ $a->tahun }}</p>
        </div>
        @if($a->status)
        <span style="background:{{ $a->status==='final' ? 'var(--g1)' : '#fff9e6' }};color:{{ $a->status==='final' ? 'var(--g7)' : '#8a6500' }};padding:.3rem .8rem;border-radius:99px;font-size:.8rem;font-weight:600">
          {{ ucfirst($a->status) }}
        </span>
        @endif
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:2rem">
        @if($pend->count())
        <div>
          <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1rem">
            <div style="width:12px;height:12px;border-radius:3px;background:var(--g7)"></div>
            <h3 style="font-size:1rem;margin:0;color:var(--g7)">Pendapatan</h3>
            <span style="margin-left:auto;font-family:'Fraunces',serif;font-weight:600;color:var(--g7)">{{ rupiah_singkat($totP) }}</span>
          </div>
          <div class="bars">
            @foreach($pend as $r)
            <div class="bar">
              <span>{{ $r->uraian }}</span>
              <div class="bt"><div class="fill" style="--w:{{ $totP > 0 ? round($r->jumlah/$totP*100,1) : 0 }}%"></div></div>
              <span>{{ rupiah_singkat($r->jumlah) }}</span>
            </div>
            @endforeach
          </div>
        </div>
        @endif
        @if($bel->count())
        <div>
          <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1rem">
            <div style="width:12px;height:12px;border-radius:3px;background:var(--gold)"></div>
            <h3 style="font-size:1rem;margin:0;color:var(--g9)">Belanja</h3>
            <span style="margin-left:auto;font-family:'Fraunces',serif;font-weight:600;color:var(--g9)">{{ rupiah_singkat($totB) }}</span>
          </div>
          <div class="bars gold">
            @foreach($bel as $r)
            <div class="bar">
              <span>{{ $r->uraian }}</span>
              <div class="bt"><div class="fill" style="--w:{{ $totB > 0 ? round($r->jumlah/$totB*100,1) : 0 }}%"></div></div>
              <span>{{ rupiah_singkat($r->jumlah) }}</span>
            </div>
            @endforeach
          </div>
        </div>
        @endif
      </div>
    </div>
    @empty
    <div style="text-align:center;padding:3rem 0;color:var(--mut)">Belum ada data APBDes.</div>
    @endforelse
  </div>
</div>

{{-- PANEL PROYEK --}}
<div id="panel-proyek" class="section" style="display:none">
  <div class="container">
    @forelse($proyek as $p)
    @php $realisasi = $p->progres->last()?->persen ?? 0; @endphp
    <div class="card reveal" style="display:flex;gap:1.25rem;align-items:flex-start;margin-bottom:1.25rem">
      @if($p->media->first())
        <img src="{{ Storage::url($p->media->first()->path) }}" alt="{{ $p->nama }}"
          style="width:130px;height:90px;object-fit:cover;border-radius:12px;flex:none" loading="lazy">
      @else
        <div style="width:130px;height:90px;border-radius:12px;background:var(--g1);display:grid;place-items:center;flex:none">
          <svg class="ic" viewBox="0 0 24 24" style="width:28px;height:28px;color:var(--g5)">{!! config('icons.road','') !!}</svg>
        </div>
      @endif
      <div style="flex:1;min-width:0">
        <div style="display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.4rem">
          <span style="font-size:.73rem;font-weight:600;padding:.2rem .6rem;border-radius:99px;
            background:{{ $p->status==='selesai' ? 'var(--g1)' : ($p->status==='berjalan' ? '#fff9e6' : 'var(--line)') }};
            color:{{ $p->status==='selesai' ? 'var(--g7)' : ($p->status==='berjalan' ? '#8a6500' : 'var(--mut)') }}">
            {{ ucfirst($p->status ?? 'perencanaan') }}
          </span>
          @if($p->kategori)<span style="font-size:.73rem;color:var(--mut)">{{ $p->kategori }}</span>@endif
          @if($p->tahun)<span style="font-size:.73rem;color:var(--mut)">{{ $p->tahun }}</span>@endif
        </div>
        <h3 style="font-size:.95rem;margin:0 0 .4rem;color:var(--g9)">{{ $p->nama }}</h3>
        @if($p->anggaran)
        <div style="font-size:.82rem;color:var(--g7);font-weight:600;margin-bottom:.4rem">{{ rupiah_singkat($p->anggaran) }}</div>
        @endif
        @if($p->progres->count())
        <div>
          <div style="display:flex;justify-content:space-between;font-size:.73rem;color:var(--mut);margin-bottom:.2rem">
            <span>Realisasi</span><span>{{ $realisasi }}%</span>
          </div>
          <div class="bt" style="height:5px"><div class="fill" style="--w:{{ $realisasi }}%"></div></div>
        </div>
        @endif
      </div>
      <a href="{{ route('infografis.proyek.detail', $p->slug) }}"
        style="flex:none;align-self:center;font-size:.8rem;color:var(--g7);font-weight:600;text-decoration:none">
        Detail →
      </a>
    </div>
    @empty
    <div style="text-align:center;padding:3rem 0;color:var(--mut)">Belum ada data proyek.</div>
    @endforelse
  </div>
</div>

{{-- PANEL DOKUMEN --}}
<div id="panel-dokumen" class="section" style="display:none">
  <div class="container">
    @forelse($dokumen as $d)
    <div class="reveal" style="background:#fff;border-radius:16px;padding:1.25rem 1.5rem;margin-bottom:.75rem;border:1px solid var(--line);display:flex;align-items:center;gap:1rem;flex-wrap:wrap">
      <div style="width:40px;height:40px;border-radius:10px;background:var(--g1);display:grid;place-items:center;flex:none">
        <svg class="ic" viewBox="0 0 24 24" style="width:20px;height:20px;color:var(--g7)">{!! config('icons.file','') !!}</svg>
      </div>
      <div style="flex:1;min-width:0">
        <div style="font-weight:600;color:var(--g9)">{{ $d->judul }}</div>
        <div style="font-size:.8rem;color:var(--mut)">
          {{ $d->kategori ?? '' }}
          @if($d->nomor) · No. {{ $d->nomor }}@endif
          @if($d->tahun) · {{ $d->tahun }}@endif
        </div>
      </div>
      @if($d->path_file)
      <a href="{{ route('dokumen.unduh', $d->id) }}"
        style="flex:none;padding:.5rem 1rem;border-radius:99px;background:var(--g7);color:#fff;font-size:.8rem;font-weight:600;text-decoration:none">
        Unduh
      </a>
      @endif
    </div>
    @empty
    <div style="text-align:center;padding:3rem 0;color:var(--mut)">Belum ada dokumen publik.</div>
    @endforelse
  </div>
</div>

@endsection
