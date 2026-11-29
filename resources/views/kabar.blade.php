@extends('layouts.app')
@section('title', 'Kabar & Agenda — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

<x-page-hero title="Kabar & Agenda" sub="Jadwal kegiatan, berita terkini, dan transparansi dana Desa {{ $desa->nama_desa ?? '' }}" icon="news" />

{{-- STICKY SUBNAV --}}
<div style="background:#fff;border-bottom:2px solid var(--line);position:sticky;top:var(--hdr);z-index:50">
  <div class="container">
    <nav style="display:flex;gap:0;overflow-x:auto;white-space:nowrap">
      <a href="#agenda"       style="padding:.85rem 1.5rem;font-size:.88rem;font-weight:600;color:var(--g7);text-decoration:none;border-bottom:2px solid var(--g7);margin-bottom:-2px">Agenda</a>
      @if($organisasi->count() || $rutin->count())
      <a href="#organisasi"   style="padding:.85rem 1.5rem;font-size:.88rem;font-weight:600;color:var(--mut);text-decoration:none;border-bottom:2px solid transparent;margin-bottom:-2px">Organisasi &amp; Kegiatan Rutin</a>
      @endif
      <a href="#berita"       style="padding:.85rem 1.5rem;font-size:.88rem;font-weight:600;color:var(--mut);text-decoration:none;border-bottom:2px solid transparent;margin-bottom:-2px">Berita Desa</a>
      <a href="#transparansi" style="padding:.85rem 1.5rem;font-size:.88rem;font-weight:600;color:var(--mut);text-decoration:none;border-bottom:2px solid transparent;margin-bottom:-2px">Transparansi Dana</a>
    </nav>
  </div>
</div>

{{-- ===================== AGENDA ===================== --}}
<section id="agenda" class="section">
  <div class="container">
    <div style="margin-bottom:2rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Kegiatan Desa</span>
      <h2 style="margin:4px 0 0">Agenda</h2>
    </div>
    @forelse($agenda as $a)
    <div class="card reveal" style="display:flex;gap:1.25rem;align-items:flex-start;margin-bottom:1rem;padding:1.25rem">
      <div style="flex:none;background:var(--g7);color:#fff;border-radius:12px;padding:.6rem .8rem;text-align:center;min-width:52px">
        <div style="font-family:'Fraunces',serif;font-size:1.4rem;font-weight:700;line-height:1">{{ $a->tanggal_mulai->format('d') }}</div>
        <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.04em">{{ $a->tanggal_mulai->format('M') }}</div>
      </div>
      <div style="flex:1;min-width:0">
        <h3 style="margin:0 0 .3rem;color:var(--g9);font-size:1rem">{{ $a->judul }}</h3>
        @if($a->penyelenggara)
        <div style="font-size:.8rem;color:var(--g7);font-weight:600;margin-bottom:.3rem">{{ $a->penyelenggara }}</div>
        @endif
        <div style="display:flex;gap:1rem;flex-wrap:wrap">
          @if($a->waktu)
          <span style="font-size:.8rem;color:var(--mut)">
            <svg class="ic" viewBox="0 0 24 24" style="width:12px;height:12px;vertical-align:-.1em;margin-right:.2rem">{!! config('icons.clock','') !!}</svg>
            {{ $a->waktu }}
          </span>
          @endif
          @if($a->lokasi)
          <span style="font-size:.8rem;color:var(--mut)">
            <svg class="ic" viewBox="0 0 24 24" style="width:12px;height:12px;vertical-align:-.1em;margin-right:.2rem">{!! config('icons.pin','') !!}</svg>
            {{ $a->lokasi }}
          </span>
          @endif
          @if($a->tanggal_selesai && $a->tanggal_selesai->ne($a->tanggal_mulai))
          <span style="font-size:.8rem;color:var(--mut)">s/d {{ tgl_id($a->tanggal_selesai) }}</span>
          @endif
        </div>
        @if($a->deskripsi)
        <p style="font-size:.85rem;color:var(--mut);margin:.5rem 0 0">{{ Str::limit($a->deskripsi, 120) }}</p>
        @endif
      </div>
    </div>
    @empty
    <div style="text-align:center;padding:3rem 0;color:var(--mut)">Belum ada agenda kegiatan.</div>
    @endforelse
  </div>
</section>

{{-- ===================== ORGANISASI & KEGIATAN RUTIN ===================== --}}
@if($organisasi->count() || $rutin->count())
@php
  $jenisOrg = [
    'pemerintahan'   => ['Pemerintahan',   'landmark'],
    'kemasyarakatan' => ['Kemasyarakatan', 'users'],
    'perempuan'      => ['Perempuan',      'heart'],
    'pemuda'         => ['Kepemudaan',     'zap'],
    'keagamaan'      => ['Keagamaan',      'book'],
    'ekonomi'        => ['Ekonomi',        'briefcase'],
    'keamanan'       => ['Keamanan',       'shield'],
  ];
@endphp
<section id="organisasi" class="section" style="background:#f3f8f5;scroll-margin-top:110px">
  <style>
  .org-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem}
  .org-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:1.15rem 1.2rem;display:flex;flex-direction:column;gap:.45rem;transition:transform .25s,box-shadow .25s}
  .org-card:hover{transform:translateY(-3px);box-shadow:var(--sh)}
  .org-top{display:flex;gap:.75rem;align-items:center}
  .org-ic{width:42px;height:42px;border-radius:12px;background:var(--g1);color:var(--g7);display:grid;place-items:center;flex:none}
  .org-ic .ic{width:20px;height:20px}
  .org-nama{font-size:.96rem;font-weight:700;color:var(--g9);line-height:1.3;margin:0;overflow-wrap:anywhere}
  .org-jenis{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gold2)}
  .org-desc{font-size:.82rem;color:var(--mut);line-height:1.55;margin:0}
  .org-meta{display:flex;flex-wrap:wrap;gap:.35rem .9rem;font-size:.78rem;color:var(--g8);margin-top:auto;padding-top:.5rem;border-top:1px dashed var(--line)}
  .org-meta b{font-weight:600;color:var(--g7)}
  .rutin-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:.85rem}
  .rutin-item{background:#fff;border:1px solid var(--line);border-left:4px solid var(--gold);border-radius:12px;padding:.95rem 1.1rem}
  .rutin-pola{display:inline-block;font-size:.72rem;font-weight:700;color:var(--g7);background:var(--g1);border-radius:6px;padding:.2rem .55rem;margin-bottom:.4rem}
  .rutin-judul{font-size:.95rem;font-weight:700;color:var(--g9);margin:0 0 .3rem}
  .rutin-info{display:flex;flex-wrap:wrap;gap:.3rem .9rem;font-size:.78rem;color:var(--mut)}
  .rutin-info .ic{width:12px;height:12px;vertical-align:-.1em;margin-right:.2rem}
  </style>
  <div class="container">
    <div style="margin-bottom:1.75rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Kelembagaan Desa</span>
      <h2 style="margin:4px 0 0">Organisasi &amp; Kegiatan Rutin</h2>
    </div>

    @if($organisasi->count())
    <h3 style="font-size:1.05rem;color:var(--g8);margin:0 0 1rem">Organisasi Kemasyarakatan</h3>
    <div class="org-grid" style="margin-bottom:2.5rem">
      @foreach($organisasi as $o)
      @php [$jenisLabel, $ikon] = $jenisOrg[$o->jenis] ?? [ucfirst($o->jenis), 'users']; @endphp
      <article class="org-card reveal">
        <div class="org-top">
          <span class="org-ic"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.' . $ikon, '') !!}</svg></span>
          <div style="min-width:0">
            <span class="org-jenis">{{ $jenisLabel }}</span>
            <h4 class="org-nama">{{ $o->nama }}@if($o->singkatan && $o->singkatan !== $o->nama) <span style="font-weight:500;color:var(--mut)">({{ $o->singkatan }})</span>@endif</h4>
          </div>
        </div>
        @if($o->deskripsi)<p class="org-desc">{{ $o->deskripsi }}</p>@endif
        <div class="org-meta">
          @if($o->ketua)<span>Ketua: <b>{{ $o->ketua }}</b></span>@endif
          @if($o->jumlah_anggota)<span>Anggota: <b>{{ number_format($o->jumlah_anggota, 0, ',', '.') }}</b></span>@endif
          @if($o->kegiatan_rutin)<span style="flex-basis:100%">🗓 {{ $o->kegiatan_rutin }}</span>@endif
        </div>
      </article>
      @endforeach
    </div>
    @endif

    @if($rutin->count())
    <h3 style="font-size:1.05rem;color:var(--g8);margin:0 0 1rem">Kegiatan Rutin</h3>
    <div class="rutin-list">
      @foreach($rutin as $r)
      <div class="rutin-item reveal">
        @if($r->pola_rutin)<span class="rutin-pola">{{ $r->pola_rutin }}</span>@endif
        <h4 class="rutin-judul">{{ $r->judul }}</h4>
        <div class="rutin-info">
          @if($r->waktu)<span><svg class="ic" viewBox="0 0 24 24">{!! config('icons.clock','') !!}</svg>{{ \Illuminate\Support\Str::of($r->waktu)->limit(5, '') }} WIB</span>@endif
          @if($r->lokasi)<span><svg class="ic" viewBox="0 0 24 24">{!! config('icons.pin','') !!}</svg>{{ $r->lokasi }}</span>@endif
          @if($r->penyelenggara)<span><svg class="ic" viewBox="0 0 24 24">{!! config('icons.users','') !!}</svg>{{ $r->penyelenggara }}</span>@endif
        </div>
        @if($r->deskripsi)<p style="font-size:.82rem;color:var(--mut);margin:.45rem 0 0">{{ $r->deskripsi }}</p>@endif
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>
@endif

{{-- ===================== BERITA TERBARU ===================== --}}
<section id="berita" class="section" style="background:#fff">
  <div class="container">
    <div style="margin-bottom:2rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Informasi Terkini</span>
      <h2 style="margin:4px 0 0">Berita Terbaru</h2>
    </div>
    <div class="grid-3">
      @forelse($berita as $b)
      <a href="{{ route('kabar.show', $b->slug) }}" class="card reveal" style="text-decoration:none;color:inherit">
        @if($b->thumbnail)
          <img class="card-img" src="{{ Storage::url($b->thumbnail->path) }}" alt="{{ $b->judul }}" loading="lazy">
        @else
          <div class="card-img" style="background:var(--g2);display:grid;place-items:center">
            <svg class="ic" viewBox="0 0 24 24" style="width:40px;height:40px;color:var(--g5)">{!! config('icons.news','') !!}</svg>
          </div>
        @endif
        <div class="card-body">
          <div class="card-meta" style="font-size:.78rem">{{ tgl_id($b->published_at ?? $b->created_at) }}</div>
          @if($b->kategori)
          <div style="font-size:.75rem;font-weight:600;color:var(--g7);margin-bottom:.3rem">{{ $b->kategori }}</div>
          @endif
          <div class="card-title">{{ $b->judul }}</div>
          @if($b->ringkasan)
          <p class="card-text" style="color:var(--mut);font-size:.85rem;margin-top:.5rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
            {{ $b->ringkasan }}
          </p>
          @endif
        </div>
      </a>
      @empty
      <div style="grid-column:1/-1;text-align:center;padding:3rem 0;color:var(--mut)">Belum ada berita.</div>
      @endforelse
    </div>
  </div>
</section>

{{-- ===================== TRANSPARANSI DANA DESA ===================== --}}
<section id="transparansi" class="section">
  <div class="container">
    <div style="margin-bottom:2rem">
      <span style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em">Keterbukaan Informasi</span>
      <h2 style="margin:4px 0 0">Transparansi Dana Desa</h2>
    </div>

    {{-- APBDes --}}
    @if($apbdes->count())
    <div style="margin-bottom:3rem">
      <h3 style="color:var(--g7);margin-bottom:1.25rem;font-size:1.3rem">APBDes</h3>
      <div class="stack">
        @foreach($apbdes as $a)
        <details class="acc">
          <summary>
            <span>
              <svg class="ic" viewBox="0 0 24 24">{!! config('icons.file','') !!}</svg>
              APBDes {{ $a->tahun }}
            </span>
            @if($a->total_pendapatan)
            <span style="font-size:.82rem;color:var(--g7)">Total: Rp {{ rupiah_singkat($a->total_pendapatan) }}</span>
            @endif
          </summary>
          <div class="in-c">
            <div class="tbl-wrap" style="margin-top:.5rem">
              <table>
                <thead><tr><th>Uraian</th><th>Anggaran (Rp)</th><th>Realisasi (Rp)</th></tr></thead>
                <tbody>
                  @foreach($a->rincian as $r)
                  <tr>
                    <td>{{ $r->uraian }}</td>
                    <td>{{ number_format($r->anggaran, 0, ',', '.') }}</td>
                    <td>{{ $r->realisasi ? number_format($r->realisasi, 0, ',', '.') : '-' }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </details>
        @endforeach
      </div>
    </div>
    @endif

    {{-- Proyek --}}
    @if($proyek->count())
    <div style="margin-bottom:3rem">
      <h3 style="color:var(--g7);margin-bottom:1.25rem;font-size:1.3rem">Realisasi Proyek</h3>
      <div class="grid-3">
        @foreach($proyek as $pk)
        <div class="card reveal">
          @if($pk->media->first())
          <img class="card-img" src="{{ Storage::url($pk->media->first()->path) }}" alt="{{ $pk->nama }}" loading="lazy">
          @else
          <div class="card-img" style="background:var(--g1);display:grid;place-items:center">
            <svg class="ic" viewBox="0 0 24 24" style="width:36px;height:36px;color:var(--g5)">{!! config('icons.landmark','') !!}</svg>
          </div>
          @endif
          <div class="card-body">
            @if($pk->tahun)
            <div style="display:inline-flex;align-self:flex-start;width:fit-content;align-items:center;gap:.3rem;padding:.22rem .55rem;margin-bottom:.5rem;border-radius:7px;background:linear-gradient(135deg,var(--gold),var(--gold2));color:#fff;font-size:.68rem;font-weight:700;letter-spacing:.02em;box-shadow:0 2px 8px rgba(0,0,0,.12)">
              <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
              Tahun {{ $pk->tahun }}
            </div>
            @endif
            <span class="tag {{ $pk->status === 'selesai' ? '' : 'warn' }}">{{ ucfirst($pk->status) }}</span>
            <div class="card-title" style="margin-top:.5rem">{{ $pk->nama }}</div>
            @if($pk->tanggal_selesai)
            <p class="card-meta" style="margin-top:.25rem;font-size:.78rem">Tanggal selesai: {{ $pk->tanggal_selesai->locale('id')->translatedFormat('d F Y') }}</p>
            @endif
            @if($pk->nilai_kontrak)
            <p class="card-meta">Nilai: Rp {{ rupiah_singkat($pk->nilai_kontrak) }}</p>
            @endif
            @if($pk->getRelation('progres')->isNotEmpty())
            @php $prog = $pk->getRelation('progres')->last(); @endphp
            <div style="margin-top:.75rem">
              <div style="display:flex;justify-content:space-between;font-size:.78rem;margin-bottom:.3rem">
                <span style="color:var(--mut)">Progress</span>
                <span style="color:var(--g7);font-weight:600">{{ $prog->persen }}%</span>
              </div>
              <div class="bt"><div class="fill" style="--w:{{ $prog->persen }}%;width:{{ $prog->persen }}%"></div></div>
            </div>
            @endif
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    {{-- Dokumen Publik --}}
    @if($dokumen->count())
    <div>
      <h3 style="color:var(--g7);margin-bottom:1.25rem;font-size:1.3rem">Dokumen Publik</h3>
      <div class="stack">
        @foreach($dokumen as $d)
        <a href="{{ Storage::url($d->file) }}" target="_blank" class="dl">
          <div class="dl" style="display:flex;align-items:center;gap:14px;padding:0;border:0;background:none">
            <i style="font-style:normal;width:46px;height:46px;border-radius:12px;background:#fde4e0;color:#b3382a;display:grid;place-items:center;flex:none">
              <svg class="ic" viewBox="0 0 24 24">{!! config('icons.file','') !!}</svg>
            </i>
            <div>
              <b style="display:block;font-size:.9rem;color:var(--g9)">{{ $d->judul }}</b>
              <small style="color:var(--mut)">{{ $d->kategori ?? 'Dokumen' }} · {{ tgl_id($d->created_at) }}</small>
            </div>
          </div>
        </a>
        @endforeach
      </div>
    </div>
    @endif

    @if(!$apbdes->count() && !$proyek->count() && !$dokumen->count())
    <div style="text-align:center;padding:3rem 0;color:var(--mut)">Belum ada data transparansi.</div>
    @endif

  </div>
</section>

@endsection
