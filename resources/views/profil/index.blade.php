@extends('layouts.app')
@section('title', 'Profil Desa — ' . ($profil->nama_desa ?? 'Desa Marga Mulya'))
@section('content')

{{-- PAGE HERO --}}
<section class="phero">
  <div class="container">
    <div class="crumb"><a href="{{ route('beranda') }}">Beranda</a> / <span>Profil Desa</span></div>
    <h1>Profil Desa</h1>
    <p>{{ $profil->nama_desa ?? 'Desa Marga Mulya' }} · {{ $profil->kecamatan ?? 'Kec. Mauk' }}, {{ $profil->kabupaten ?? 'Kab. Tangerang' }}</p>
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
      @if($fasilitas->count())<a href="#fasilitas">Fasilitas Desa</a>@endif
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
        <table style="width:100%;border-collapse:collapse;min-width:0">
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

{{-- FASILITAS DESA --}}
@if($fasilitas->count())
@php
  $katFas = [
    'pendidikan' => ['label' => 'Pendidikan', 'icon' => 'grad'],
    'kesehatan'  => ['label' => 'Kesehatan',  'icon' => 'heart'],
    'ibadah'     => ['label' => 'Ibadah',     'icon' => 'building'],
    'olahraga'     => ['label' => 'Olahraga',     'icon' => 'target'],
    'pemerintahan' => ['label' => 'Pemerintahan', 'icon' => 'landmark'],
    'umum'         => ['label' => 'Umum',         'icon' => 'home'],
    'lainnya'      => ['label' => 'Lainnya',      'icon' => 'building'],
  ];
  $perKat = $fasilitas->groupBy('kategori');
@endphp
<section id="fasilitas" class="section">
  <style>
  .fas-filter{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.5rem}
  .fas-filter button{border:1.5px solid var(--line);background:#fff;color:var(--g8);border-radius:999px;padding:.4rem .95rem;font-size:.82rem;font-weight:600;cursor:pointer;font-family:inherit;transition:.2s}
  .fas-filter button span{display:inline-block;min-width:1.4em;margin-left:.3rem;padding:0 .35rem;border-radius:999px;background:var(--g1);color:var(--g7);font-size:.72rem}
  .fas-filter button.active{background:var(--g7);border-color:var(--g7);color:#fff}
  .fas-filter button.active span{background:rgba(255,255,255,.2);color:#fff}
  .fas-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1rem}
  .fas-card{background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden;display:flex;flex-direction:column;transition:transform .25s,box-shadow .25s}
  .fas-card:hover{transform:translateY(-3px);box-shadow:var(--sh)}
  .fas-card[hidden]{display:none}
  .fas-img{aspect-ratio:16/9;background:var(--g1);display:grid;place-items:center;color:var(--g7)}
  .fas-img img{width:100%;height:100%;object-fit:cover;display:block}
  .fas-img .ic{width:38px;height:38px;opacity:.75}
  .fas-body{padding:1rem 1.1rem 1.1rem;display:flex;flex-direction:column;gap:.35rem;flex:1}
  .fas-kat{align-self:flex-start;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gold2)}
  .fas-nama{font-size:.98rem;font-weight:700;color:var(--g9);line-height:1.35;overflow-wrap:anywhere}
  .fas-jenis{font-size:.8rem;color:var(--g7);font-weight:600}
  .fas-info{list-style:none;margin:.3rem 0 0;padding:0;display:grid;gap:.25rem;font-size:.78rem;color:var(--mut)}
  .fas-info li{overflow-wrap:anywhere}
  </style>
  <div class="container">
    <div style="margin-bottom:1.5rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Sarana &amp; Prasarana</span>
      <h2 style="margin:4px 0 0">Fasilitas Desa</h2>
    </div>

    <div class="fas-filter" role="group" aria-label="Filter kategori fasilitas">
      <button type="button" class="active" data-kat="">Semua <span>{{ $fasilitas->count() }}</span></button>
      @foreach($perKat as $kat => $rows)
      <button type="button" data-kat="{{ $kat }}">{{ $katFas[$kat]['label'] ?? ucfirst($kat) }} <span>{{ $rows->count() }}</span></button>
      @endforeach
    </div>

    <div class="fas-grid">
      @foreach($fasilitas as $f)
      @php $foto = $f->media->first(); $ik = $katFas[$f->kategori]['icon'] ?? 'building'; @endphp
      <article class="fas-card reveal" data-kat="{{ $f->kategori }}">
        <div class="fas-img">
          @if($foto)
            <img src="{{ $foto->url() }}" alt="{{ $f->nama }}" loading="lazy">
          @else
            <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.' . $ik, '') !!}</svg>
          @endif
        </div>
        <div class="fas-body">
          <span class="fas-kat">{{ $katFas[$f->kategori]['label'] ?? ucfirst($f->kategori) }}</span>
          <h3 class="fas-nama">{{ $f->nama }}</h3>
          <span class="fas-jenis">{{ $f->jenis }}@if($f->jumlah > 1) · {{ $f->jumlah }} unit @endif</span>
          @if($f->kondisi || $f->alamat || $f->jam_operasional)
          <ul class="fas-info">
            @if($f->kondisi)<li>Kondisi: {{ ucfirst($f->kondisi) }}</li>@endif
            @if($f->alamat)<li>📍 {{ $f->alamat }}</li>@endif
            @if($f->jam_operasional)<li>🕒 {{ $f->jam_operasional }}</li>@endif
          </ul>
          @endif
        </div>
      </article>
      @endforeach
    </div>
  </div>
  <script>
  document.querySelectorAll('.fas-filter button').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('.fas-filter button').forEach(b => b.classList.toggle('active', b === btn));
    document.querySelectorAll('.fas-card').forEach(c => { c.hidden = !!btn.dataset.kat && c.dataset.kat !== btn.dataset.kat; });
  }));
  </script>
</section>
@endif

{{-- BATAS WILAYAH --}}
<section id="wilayah" class="section" style="background:#fff">
  <div class="container">
    <div style="margin-bottom:2rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Geografis</span>
      <h2 style="margin:4px 0 0">Batas Wilayah</h2>
    </div>
    @if($batas->count())
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(165px,1fr));gap:1.25rem" class="reveal">{{-- 165px: 4 arah muat satu baris di layar sedang --}}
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
<section id="lahan" class="section">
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
