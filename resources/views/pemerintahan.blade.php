@extends('layouts.app')
@section('title', 'Pemerintahan Desa — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

<x-page-hero title="Pemerintahan Desa" sub="Struktur aparat, RT/RW, dan layanan administrasi {{ $desa->nama_desa ?? '' }}" icon="landmark" />

{{-- SUB-NAV --}}
<nav style="background:#fff;border-bottom:2px solid var(--line);position:sticky;top:0;z-index:50">
  <div class="container">
    <div style="display:flex;gap:0;overflow-x:auto">
      @foreach([['aparat','Aparat Desa'],['rtrw','RT / RW'],['layanan','Layanan']] as [$id,$label])
      <a href="#{{ $id }}" style="padding:.85rem 1.25rem;font-size:.88rem;font-weight:600;color:var(--g7);text-decoration:none;white-space:nowrap;border-bottom:2px solid transparent;margin-bottom:-2px">
        {{ $label }}
      </a>
      @endforeach
    </div>
  </div>
</nav>

{{-- APARAT --}}
<section class="section" id="aparat">
  <div class="container">
    <div style="margin-bottom:2rem">
      <p style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem">Struktur Organisasi</p>
      <h2 style="margin:0">Aparat Desa</h2>
    </div>

    @if($aparat->count())
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1.25rem">
      @foreach($aparat as $a)
      <div class="card reveal" style="text-align:center;padding:1.5rem 1.25rem">
        <div style="width:80px;height:80px;border-radius:50%;background:var(--g2);margin:0 auto 1rem;overflow:hidden;border:3px solid var(--g3)">
          @if($a->foto)
            <img src="{{ Storage::url($a->foto) }}" alt="{{ $a->nama }}" style="width:100%;height:100%;object-fit:cover">
          @else
            <svg class="ic" viewBox="0 0 24 24" style="width:40px;height:40px;color:var(--g5);margin:20px auto;display:block">{!! config('icons.user','') !!}</svg>
          @endif
        </div>
        <div style="font-weight:700;color:var(--g9);font-size:.95rem;margin-bottom:.25rem">{{ $a->nama }}</div>
        <div style="font-size:.8rem;color:var(--g7);font-weight:600">{{ $a->jabatan }}</div>
        @if($a->status && $a->status !== 'aktif')
        <div style="font-size:.75rem;color:var(--mut);margin-top:.25rem">{{ ucfirst($a->status) }}</div>
        @endif
      </div>
      @endforeach
    </div>
    @else
    <p style="color:var(--mut)">Data aparat belum tersedia.</p>
    @endif
  </div>
</section>

{{-- RT/RW --}}
<section class="section" id="rtrw" style="background:var(--cream)">
  <div class="container">
    <div style="margin-bottom:2rem">
      <p style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem">Kepengurusan Wilayah</p>
      <h2 style="margin:0">RT / RW</h2>
    </div>

    @if($rtrw->count())
    @php $perRw = $rtrw->groupBy('rw'); @endphp
    @foreach($perRw as $rw => $items)
    <div style="margin-bottom:2rem">
      <h3 style="color:var(--g7);font-size:.95rem;margin-bottom:1rem;border-left:3px solid var(--g7);padding-left:.75rem">RW {{ $rw }}</h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:.75rem">
        @foreach($items as $r)
        <div class="reveal" style="background:#fff;border-radius:14px;padding:1rem 1.25rem;border:1px solid var(--line)">
          <div style="font-size:.75rem;color:var(--mut);margin-bottom:.25rem">RT {{ $r->rt }}@if($r->dusun) · {{ $r->dusun }}@endif</div>
          <div style="font-weight:600;color:var(--g9)">{{ $r->nama_ketua }}</div>
          @if($r->no_hp)<div style="font-size:.8rem;color:var(--g7);margin-top:.25rem">{{ $r->no_hp }}</div>@endif
        </div>
        @endforeach
      </div>
    </div>
    @endforeach
    @else
    <p style="color:var(--mut)">Data RT/RW belum tersedia.</p>
    @endif
  </div>
</section>

{{-- LAYANAN --}}
<section class="section" id="layanan">
  <div class="container">
    <div style="margin-bottom:2rem">
      <p style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem">Administrasi</p>
      <h2 style="margin:0">Layanan Desa</h2>
    </div>

    @if($layanan->count())
    <x-layanan-grid :items="$layanan" />
    @else
    <p style="color:var(--mut)">Belum ada layanan tersedia.</p>
    @endif
  </div>
</section>

@endsection
