@extends('layouts.app')
@section('title', 'Profil Desa — ' . ($profil->nama_desa ?? 'Desa Marga Mulya'))
@section('content')

{{-- PAGE HERO --}}
<section class="phero">
  <div class="container">
    <div class="crumb"><a href="{{ route('beranda') }}">Beranda</a> / <span>Profil Desa</span></div>
    <h1>Profil Desa</h1>
    <p>{{ $profil->nama_desa ?? 'Desa Marga Mulya' }} · {{ $profil->kecamatan ?? 'Kec. Toho' }}, {{ $profil->kabupaten ?? 'Kab. Mempawah' }}</p>
  </div>
  <div class="em" aria-hidden="true"><svg class="ic" viewBox="0 0 24 24">{!! config('icons.landmark','') !!}</svg></div>
</section>

{{-- SUBNAV --}}
<div class="subnav-bar">
  <div class="container">
    <nav class="subnav" aria-label="Navigasi profil desa">
      <a href="#tentang">Tentang Desa</a>
      <a href="#visi-misi">Visi &amp; Misi</a>
      <a href="#sejarah">Sejarah</a>
      <a href="#perangkat">Perangkat Desa</a>
      <a href="#wilayah">Batas Wilayah</a>
      @if($lahan->count())<a href="#lahan">Penggunaan Lahan</a>@endif
    </nav>
  </div>
</div>

{{-- TENTANG DESA --}}
<section id="tentang" class="section">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;margin-bottom:2rem">
      <div>
        <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Profil Desa</span>
        <h2 style="margin:4px 0 0">Tentang Desa</h2>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:2rem;align-items:start" class="reveal">
      <div>
        <h3 style="color:var(--g7);font-size:1.5rem;margin-bottom:.75rem">{{ $profil->nama_desa ?? 'Desa Marga Mulya' }}</h3>
        @if($profil->deskripsi_singkat ?? $profil->deskripsi ?? null)
          <p style="line-height:1.9;color:var(--ink)">{{ $profil->deskripsi_singkat ?? $profil->deskripsi }}</p>
        @endif
      </div>
      <div class="admin-card" style="border-left:4px solid var(--g7)">
        <table style="width:100%;border-collapse:collapse">
          <tbody>
            <tr><td style="padding:.5rem 0;width:130px;font-weight:600;color:var(--g9)">Nama Desa</td><td style="padding:.5rem 0">{{ $profil->nama_desa ?? '-' }}</td></tr>
            <tr style="border-top:1px solid var(--line)"><td style="padding:.5rem 0;font-weight:600;color:var(--g9)">Kecamatan</td><td style="padding:.5rem 0">{{ $profil->kecamatan ?? '-' }}</td></tr>
            <tr style="border-top:1px solid var(--line)"><td style="padding:.5rem 0;font-weight:600;color:var(--g9)">Kabupaten</td><td style="padding:.5rem 0">{{ $profil->kabupaten ?? '-' }}</td></tr>
            <tr style="border-top:1px solid var(--line)"><td style="padding:.5rem 0;font-weight:600;color:var(--g9)">Provinsi</td><td style="padding:.5rem 0">{{ $profil->provinsi ?? '-' }}</td></tr>
            @if($profil->kode_pos ?? null)<tr style="border-top:1px solid var(--line)"><td style="padding:.5rem 0;font-weight:600;color:var(--g9)">Kode Pos</td><td style="padding:.5rem 0">{{ $profil->kode_pos }}</td></tr>@endif
            @if($profil->luas_wilayah ?? null)<tr style="border-top:1px solid var(--line)"><td style="padding:.5rem 0;font-weight:600;color:var(--g9)">Luas Wilayah</td><td style="padding:.5rem 0">{{ number_format($profil->luas_wilayah, 2) }} Ha</td></tr>@endif
            @if($profil->jumlah_dusun ?? null)<tr style="border-top:1px solid var(--line)"><td style="padding:.5rem 0;font-weight:600;color:var(--g9)">Jumlah Dusun</td><td style="padding:.5rem 0">{{ $profil->jumlah_dusun }}</td></tr>@endif
            @if($profil->tahun_berdiri ?? null)<tr style="border-top:1px solid var(--line)"><td style="padding:.5rem 0;font-weight:600;color:var(--g9)">Tahun Berdiri</td><td style="padding:.5rem 0">{{ $profil->tahun_berdiri }}</td></tr>@endif
            @if($profil->telepon ?? null)<tr style="border-top:1px solid var(--line)"><td style="padding:.5rem 0;font-weight:600;color:var(--g9)">Telepon</td><td style="padding:.5rem 0">{{ $profil->telepon }}</td></tr>@endif
            @if($profil->email ?? null)<tr style="border-top:1px solid var(--line)"><td style="padding:.5rem 0;font-weight:600;color:var(--g9)">Email</td><td style="padding:.5rem 0">{{ $profil->email }}</td></tr>@endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

{{-- VISI & MISI --}}
<section id="visi-misi" class="section" style="background:#fff">
  <div class="container">
    <div style="margin-bottom:2rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Arah Pembangunan</span>
      <h2 style="margin:4px 0 0">Visi &amp; Misi</h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem" class="reveal">
      <div class="admin-card" style="border-top:4px solid var(--gold)">
        <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1rem">
          <span style="width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,var(--gold),var(--gold2));display:grid;place-items:center;flex:none">
            <svg class="ic" viewBox="0 0 24 24" style="color:#fff">{!! config('icons.target','') !!}</svg>
          </span>
          <h3 style="color:var(--gold2)">Visi</h3>
        </div>
        <p style="line-height:1.9;color:var(--ink);font-style:italic">"{{ $profil->visi ?? '-' }}"</p>
      </div>
      <div class="admin-card" style="border-top:4px solid var(--g7)">
        <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1rem">
          <span style="width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,var(--g5),var(--g9));display:grid;place-items:center;flex:none">
            <svg class="ic" viewBox="0 0 24 24" style="color:#fff">{!! config('icons.check','') !!}</svg>
          </span>
          <h3 style="color:var(--g7)">Misi</h3>
        </div>
        <div style="white-space:pre-line;line-height:1.9;color:var(--ink)">{{ $profil->misi ?? '-' }}</div>
      </div>
    </div>
  </div>
</section>

{{-- SEJARAH DESA --}}
<section id="sejarah" class="section">
  <div class="container" style="max-width:900px">
    <div style="margin-bottom:2rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Latar Belakang</span>
      <h2 style="margin:4px 0 0">Sejarah Desa</h2>
    </div>
    <div class="admin-card reveal" style="line-height:1.9;border-left:4px solid var(--gold)">
      {!! $profil->sejarah ?? '<p style="color:var(--mut)">Belum ada data sejarah desa.</p>' !!}
    </div>
  </div>
</section>

{{-- PERANGKAT DESA --}}
@if($aparat->count())
<section id="perangkat" class="section" style="background:#fff">
  <div class="container">
    <div style="margin-bottom:2rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Pemerintahan Desa</span>
      <h2 style="margin:4px 0 0">Perangkat Desa</h2>
    </div>
    <div class="grid-3 reveal">
      @foreach($aparat as $a)
      <div class="admin-card" style="text-align:center;padding:1.5rem 1rem">
        @if($a->foto)
          <img src="{{ Storage::url($a->foto) }}" alt="{{ $a->nama }}"
            style="width:80px;height:80px;border-radius:50%;object-fit:cover;margin:0 auto .75rem;border:3px solid var(--g1)">
        @else
          <div style="width:80px;height:80px;border-radius:50%;background:var(--g1);margin:0 auto .75rem;display:grid;place-items:center">
            <svg class="ic" viewBox="0 0 24 24" style="color:var(--g7);width:36px;height:36px">{!! config('icons.user','') !!}</svg>
          </div>
        @endif
        <h3 style="font-size:.95rem;margin-bottom:.4rem">{{ $a->nama }}</h3>
        <span class="badge badge-green" style="font-size:.78rem">{{ $a->jabatan }}</span>
        @if($a->nip)<p style="font-size:.77rem;color:var(--mut);margin-top:.4rem">NIP: {{ $a->nip }}</p>@endif
      </div>
      @endforeach
    </div>

    @if($rtrw->count())
    <div style="margin-top:3rem">
      <h3 style="color:var(--g7);margin-bottom:1.25rem;font-size:1.3rem">Daftar RT / RW</h3>
      <div class="admin-card reveal">
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>RW</th><th>RT</th><th>Ketua RT</th><th>Ketua RW</th></tr>
            </thead>
            <tbody>
              @foreach($rtrw as $r)
              <tr>
                <td>RW {{ $r->rw }}</td>
                <td>RT {{ $r->rt }}</td>
                <td>{{ $r->ketua_rt ?? '-' }}</td>
                <td>{{ $r->ketua_rw ?? '-' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    @endif
  </div>
</section>
@endif

{{-- BATAS WILAYAH --}}
<section id="wilayah" class="section">
  <div class="container">
    <div style="margin-bottom:2rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Geografis</span>
      <h2 style="margin:4px 0 0">Batas Wilayah</h2>
    </div>
    @if($batas->count())
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.25rem" class="reveal">
      @foreach($batas as $b)
      <div class="admin-card" style="text-align:center;border-top:3px solid var(--g7)">
        <div style="width:48px;height:48px;border-radius:14px;background:var(--g1);color:var(--g7);display:grid;place-items:center;margin:0 auto .75rem">
          <svg class="ic" viewBox="0 0 24 24">{!! config('icons.map','') !!}</svg>
        </div>
        <p style="font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--mut);margin-bottom:.3rem">{{ $b->arah ?? 'Batas' }}</p>
        <h3 style="font-size:1.05rem;color:var(--g9)">{{ $b->berbatasan_dengan ?? '-' }}</h3>
        @if($b->keterangan ?? null)<p style="font-size:.8rem;color:var(--mut);margin-top:.3rem">{{ $b->keterangan }}</p>@endif
      </div>
      @endforeach
    </div>
    @else
    <p style="color:var(--mut)">Belum ada data batas wilayah.</p>
    @endif

    @if($profil->alamat_kantor ?? null)
    <div class="admin-card reveal" style="margin-top:2rem;border-left:4px solid var(--gold)">
      <p style="font-size:.88rem;font-weight:600;color:var(--g9);margin-bottom:.3rem">Alamat Kantor Desa</p>
      <p>{{ $profil->alamat_kantor }}</p>
    </div>
    @endif
  </div>
</section>

{{-- PENGGUNAAN LAHAN --}}
@if($lahan->count())
<section id="lahan" class="section" style="background:#fff">
  <div class="container">
    <div style="margin-bottom:2rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Data Wilayah</span>
      <h2 style="margin:4px 0 0">Penggunaan Lahan</h2>
    </div>
    <div class="admin-card reveal">
      <div class="table-wrap">
        <table>
          <thead><tr><th>Jenis Penggunaan</th><th>Luas (Ha)</th><th>Keterangan</th></tr></thead>
          <tbody>
            @foreach($lahan as $l)
            <tr>
              <td>{{ $l->jenis }}</td>
              <td>{{ number_format($l->luas_ha, 2) }}</td>
              <td>{{ $l->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
@endif

@endsection
