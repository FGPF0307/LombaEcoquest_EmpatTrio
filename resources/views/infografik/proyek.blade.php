@extends('layouts.app')
@section('title', 'Proyek — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

<x-page-hero title="Proyek Pembangunan" sub="Realisasi dan progres pembangunan desa tahun berjalan" icon="road" />

<section class="section">
  <div class="container">

    @forelse($proyek as $p)
    <a href="{{ route('infografis.proyek.detail', $p->slug) }}" class="card reveal" style="display:flex;gap:1.25rem;align-items:flex-start;margin-bottom:1.25rem;text-decoration:none;color:inherit">
      @if($p->media->first())
        <img src="{{ Storage::url($p->media->first()->path) }}" alt="{{ $p->nama }}"
          style="width:140px;height:100px;object-fit:cover;border-radius:12px;flex:none" loading="lazy">
      @else
        <div style="width:140px;height:100px;border-radius:12px;background:var(--g1);display:grid;place-items:center;flex:none">
          <svg class="ic" viewBox="0 0 24 24" style="width:32px;height:32px;color:var(--g5)">{!! config('icons.road','') !!}</svg>
        </div>
      @endif
      <div style="flex:1;min-width:0">
        <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;margin-bottom:.4rem">
          <span style="font-size:.75rem;font-weight:600;padding:.2rem .6rem;border-radius:99px;
            background:{{ $p->status === 'selesai' ? 'var(--g1)' : ($p->status === 'berjalan' ? '#fff9e6' : 'var(--line)') }};
            color:{{ $p->status === 'selesai' ? 'var(--g7)' : ($p->status === 'berjalan' ? '#8a6500' : 'var(--mut)') }}">
            {{ ucfirst($p->status ?? 'perencanaan') }}
          </span>
          @if($p->kategori)<span style="font-size:.75rem;color:var(--mut)">{{ $p->kategori }}</span>@endif
        </div>
        <h3 style="font-size:1rem;margin:0 0 .4rem;color:var(--g9)">{{ $p->nama }}</h3>
        <p style="font-size:.85rem;color:var(--mut);margin:0 0 .5rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
          {{ Str::limit(strip_tags($p->deskripsi), 120) }}
        </p>
        @if($p->anggaran)
        <div style="font-size:.82rem;color:var(--g7);font-weight:600">
          <svg class="ic" viewBox="0 0 24 24" style="width:13px;height:13px;vertical-align:-.1em;margin-right:.2rem">{!! config('icons.wallet','') !!}</svg>
          {{ rupiah_singkat($p->anggaran) }}
        </div>
        @endif
        @if($p->progres && $p->progres->count())
        @php $realisasi = $p->progres->last()?->persen ?? 0; @endphp
        <div style="margin-top:.6rem">
          <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--mut);margin-bottom:.25rem">
            <span>Realisasi</span><span>{{ $realisasi }}%</span>
          </div>
          <div class="bt" style="height:6px"><div class="fill" style="--w:{{ $realisasi }}%"></div></div>
        </div>
        @endif
      </div>
    </a>
    @empty
    <div style="text-align:center;padding:4rem 0;color:var(--mut)">
      <svg class="ic" viewBox="0 0 24 24" style="width:48px;height:48px;margin-bottom:1rem">{!! config('icons.road','') !!}</svg>
      <p>Belum ada data proyek.</p>
    </div>
    @endforelse

    @if($proyek->hasPages())
    <div style="margin-top:2rem;text-align:center">
      {{ $proyek->links() }}
    </div>
    @endif

  </div>
</section>

@endsection
