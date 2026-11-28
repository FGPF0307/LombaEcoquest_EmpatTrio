@extends('layouts.app')
@section('title', ($desa->nama_desa ?? 'Desa') . ' — Beranda')

@section('content')

{{-- HERO --}}
<section class="hero">
  <div class="hero-bg" aria-hidden="true">
    @forelse($banner as $i => $b)
      <div class="slide {{ $i === 0 ? 'active' : '' }}" style="background-image:url('{{ Storage::url($b->path_gambar) }}')"></div>
    @empty
      <div class="slide active" style="background:var(--g9)"></div>
    @endforelse
  </div>
  <div class="container">
    <div class="hero-grid">
      <div style="position:relative;z-index:2">
        <p style="color:var(--gold);font-size:.85rem;font-weight:600;letter-spacing:.08em;margin-bottom:.75rem;text-transform:uppercase">
          {{ $desa->kecamatan ?? '' }}, {{ $desa->kabupaten ?? '' }}
        </p>
        <h1>{{ $desa->tagline ?? 'Selamat Datang di ' . ($desa->nama_desa ?? 'Desa Kami') }}</h1>
        <p style="max-width:540px">{{ $desa->deskripsi_singkat ?? 'Website resmi pemerintahan desa yang transparan, informatif, dan melayani masyarakat.' }}</p>

        <form action="{{ route('kabar') }}" method="GET" style="margin:1.25rem 0;display:flex;gap:.5rem;max-width:420px">
          <input type="search" name="q" placeholder="Cari berita &amp; kabar desa…"
            style="flex:1;padding:.65rem 1rem;border-radius:50px;border:none;font-size:.88rem;background:rgba(255,255,255,.92);outline:none">
          <button type="submit" class="btn btn-gold" style="border-radius:50px;padding:.65rem 1.2rem;white-space:nowrap">Cari</button>
        </form>

        <div class="hero-btns">
          <a href="{{ route('profil.index') }}" class="btn btn-gold">Profil Desa</a>
          <a href="{{ route('pengaduan.index') }}" class="btn" style="background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.3)">Laporkan Pengaduan</a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- UBIN AKSES CEPAT --}}
<section class="section" style="background:var(--cream);padding-block:2rem 2.5rem">
  <div class="container">
    <div class="g4 reveal" style="display:grid;gap:1rem">
      @php $tiles = [
        ['icon'=>'landmark','label'=>'Profil Desa',    'href'=>route('profil.index')],
        ['icon'=>'users',   'label'=>'Pemerintahan',   'href'=>route('pemerintahan')],
        ['icon'=>'chart',   'label'=>'Infografis',     'href'=>route('infografis.index')],
        ['icon'=>'wallet',  'label'=>'Transparansi',   'href'=>route('transparansi')],
        ['icon'=>'news',    'label'=>'Berita',          'href'=>route('kabar')],
        ['icon'=>'map',     'label'=>'Fasilitas',       'href'=>route('fasilitas')],
        ['icon'=>'bag',     'label'=>'UMKM',            'href'=>route('umkm.index')],
        ['icon'=>'chat',    'label'=>'Pengaduan',       'href'=>route('pengaduan.index')],
      ] @endphp
      @foreach($tiles as $t)
      <a href="{{ $t['href'] }}" class="tile">
        <i><svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.'.$t['icon'],'') !!}</svg></i>
        <b>{{ $t['label'] }}</b>
      </a>
      @endforeach
    </div>
  </div>
</section>

{{-- BAND STATISTIK --}}
<section style="background:var(--g9);padding-block:2.5rem" class="reveal">
  <div class="container">
    <div class="stats" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px">
      <div class="stat">
        <i><svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.users','') !!}</svg></i>
        <b data-count="{{ $totalPenduduk }}">0</b>
        <span>Jiwa Penduduk</span>
      </div>
      <div class="stat">
        <i><svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.home','') !!}</svg></i>
        <b data-count="{{ $jumlahKk }}">0</b>
        <span>Kepala Keluarga</span>
      </div>
      <div class="stat">
        <i><svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.map','') !!}</svg></i>
        <b data-count="{{ (float)($desa->luas_wilayah ?? 0) }}" data-dec="2">0</b>
        <span>Ha Luas Wilayah</span>
      </div>
      <div class="stat">
        <i><svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.pin','') !!}</svg></i>
        <b data-count="{{ $jumlahRw }}">0</b>
        <span>RW &middot; {{ $jumlahRt }} RT</span>
      </div>
    </div>
  </div>
</section>

{{-- SAMBUTAN KEPALA DESA --}}
<section class="section reveal">
  <div class="container">
    <div class="split">
      <div style="text-align:center">
        @if($desa->foto_kades)
        <img src="{{ Storage::url($desa->foto_kades) }}" alt="{{ $desa->nama_kades }}"
          style="width:100%;max-width:260px;aspect-ratio:3/4;object-fit:cover;border-radius:20px;border:4px solid var(--g2)">
        @else
        <div style="width:100%;max-width:260px;aspect-ratio:3/4;border-radius:20px;background:var(--g2);display:grid;place-items:center;margin:auto">
          <svg class="ic" viewBox="0 0 24 24" style="width:60px;height:60px;opacity:.3" aria-hidden="true">{!! config('icons.user','') !!}</svg>
        </div>
        @endif
        <p style="font-weight:700;margin-top:.75rem;font-size:.95rem">{{ $desa->nama_kades ?? '-' }}</p>
        <p style="font-size:.8rem;color:var(--mut)">Kepala Desa {{ $desa->nama_desa ?? '' }}</p>
      </div>
      <div>
        <p style="color:var(--gold);font-size:.82rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;margin-bottom:.4rem">Sambutan</p>
        <h2 style="margin-bottom:1rem">Kepala Desa<br><em>{{ $desa->nama_desa ?? '' }}</em></h2>
        <p style="line-height:1.9;color:var(--g6);font-size:.93rem">{{ $desa->sambutan_kades ?? 'Selamat datang di website resmi desa kami. Kami berkomitmen untuk melayani masyarakat dengan sepenuh hati.' }}</p>
      </div>
    </div>
  </div>
</section>

{{-- POTENSI UNGGULAN --}}
@if($potensi->count())
<section class="section reveal" style="background:var(--cream)">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;margin-bottom:1.75rem">
      <div>
        <p style="color:var(--gold);font-size:.8rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;margin-bottom:.3rem">Unggulan Desa</p>
        <h2 style="margin:0">Potensi &amp; Produk</h2>
      </div>
      <a href="{{ route('potensi.index') }}" class="btn btn-outline">Lihat Semua →</a>
    </div>
    <div class="grid-3" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
      @foreach($potensi as $p)
      <a href="{{ route('potensi.show', $p->slug) }}" class="card reveal" style="text-decoration:none">
        @if($p->thumbnail)
        <div class="card-img" style="background-image:url('{{ Storage::url($p->thumbnail->path) }}')"></div>
        @else
        <div class="card-img" style="background:var(--g2);display:grid;place-items:center">
          <svg class="ic" viewBox="0 0 24 24" style="width:40px;height:40px;color:var(--g5)" aria-hidden="true">{!! config('icons.mountain','') !!}</svg>
        </div>
        @endif
        <div class="card-body">
          <div class="card-meta" style="text-transform:uppercase;letter-spacing:.06em;color:var(--gold)">{{ $p->tipe }}</div>
          <div class="card-title">{{ $p->nama }}</div>
          <p class="card-text">{{ singkat($p->ringkasan ?? $p->deskripsi ?? '', 100) }}</p>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- KABAR & AGENDA --}}
<section class="section reveal">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 300px;gap:2.5rem;align-items:start">
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem">
          <h2 style="margin:0">Kabar Terkini</h2>
          <a href="{{ route('kabar') }}" class="btn btn-outline" style="font-size:.82rem">Lihat Semua →</a>
        </div>
        @forelse($berita as $b)
        <a href="{{ route('kabar.show', $b->slug) }}" style="display:flex;gap:1rem;padding:.9rem 0;border-bottom:1px solid var(--line);text-decoration:none;color:inherit;transition:.2s" class="reveal">
          @if($b->thumbnail)
          <img src="{{ Storage::url($b->thumbnail->path) }}" alt="{{ $b->judul }}"
            style="width:90px;height:70px;object-fit:cover;border-radius:10px;flex-shrink:0">
          @else
          <div style="width:90px;height:70px;border-radius:10px;background:var(--g2);flex-shrink:0;display:grid;place-items:center">
            <svg class="ic" viewBox="0 0 24 24" style="width:28px;height:28px;color:var(--g4)" aria-hidden="true">{!! config('icons.news','') !!}</svg>
          </div>
          @endif
          <div style="min-width:0">
            <span style="font-size:.72rem;color:var(--gold);font-weight:600;text-transform:uppercase">{{ $b->kategori }}</span>
            <h3 style="font-size:.93rem;margin:.2rem 0 .3rem;line-height:1.4;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical">{{ $b->judul }}</h3>
            <span style="font-size:.78rem;color:var(--mut)">{{ tgl_id($b->published_at) }}</span>
          </div>
        </a>
        @empty
        <p style="color:var(--mut);font-size:.9rem">Belum ada berita.</p>
        @endforelse
      </div>

      <div>
        @if($pengumuman->count())
        <div style="margin-bottom:1.5rem">
          <h3 style="font-size:.9rem;font-weight:700;margin-bottom:.75rem;color:var(--g7)">Pengumuman</h3>
          @foreach($pengumuman as $pn)
          <a href="{{ route('kabar.show', $pn->slug) }}" style="display:block;padding:.65rem .9rem;background:var(--cream);border-radius:10px;margin-bottom:.5rem;text-decoration:none;color:inherit;border-left:3px solid var(--gold)">
            <p style="font-size:.82rem;font-weight:600;margin-bottom:.2rem;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical">{{ $pn->judul }}</p>
            <span style="font-size:.74rem;color:var(--mut)">{{ tgl_id($pn->published_at) }}</span>
          </a>
          @endforeach
        </div>
        @endif

        <h3 style="font-size:.9rem;font-weight:700;margin-bottom:.75rem;color:var(--g7)">Agenda Mendatang</h3>
        @forelse($agenda as $ag)
        <div style="display:flex;gap:.75rem;margin-bottom:.75rem;align-items:flex-start" class="reveal">
          <div style="min-width:40px;text-align:center;background:var(--g7);border-radius:10px;padding:.4rem .3rem;color:#fff;flex-shrink:0">
            <div style="font-size:1.1rem;font-weight:700;line-height:1">{{ $ag->tanggal_mulai->format('d') }}</div>
            <div style="font-size:.65rem;text-transform:uppercase">{{ $ag->tanggal_mulai->translatedFormat('M') }}</div>
          </div>
          <div>
            <p style="font-size:.83rem;font-weight:600;margin-bottom:.15rem">{{ $ag->judul }}</p>
            @if($ag->lokasi)<p style="font-size:.76rem;color:var(--mut)">{{ $ag->lokasi }}</p>@endif
          </div>
        </div>
        @empty
        <p style="font-size:.82rem;color:var(--mut)">Tidak ada agenda mendatang.</p>
        @endforelse
        @if($agenda->count())
        <a href="{{ route('agenda') }}" style="font-size:.8rem;color:var(--g7);text-decoration:none">Lihat semua agenda →</a>
        @endif
      </div>
    </div>
  </div>
</section>

{{-- LAYANAN CEPAT --}}
@if($layanan->count())
<section class="section reveal" style="background:var(--cream)">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem">
      <div>
        <p style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem">Pelayanan Desa</p>
        <h2 style="margin:0">Layanan Administrasi</h2>
      </div>
      <a href="{{ route('layanan.index') }}" class="btn btn-outline">Semua Layanan →</a>
    </div>
    <div class="minis" style="grid-template-columns:repeat(auto-fill,minmax(220px,1fr))">
      @foreach($layanan as $l)
      <a href="{{ route('layanan.show', $l->slug) }}" class="mini reveal">
        <i><svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.file','') !!}</svg></i>
        <div>
          <b>{{ $l->nama }}</b>
          <small>{{ singkat($l->deskripsi ?? '', 50) }}</small>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- UMKM CAROUSEL --}}
@if($produkUmkm->count())
<section class="section reveal">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem">
      <div>
        <p style="color:var(--gold);font-size:.8rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;margin-bottom:.3rem">Produk Lokal</p>
        <h2 style="margin:0">UMKM Desa</h2>
      </div>
      <a href="{{ route('umkm.index') }}" class="btn btn-outline">Lihat Semua →</a>
    </div>
    <div class="car-wrap" style="position:relative;padding-inline:28px">
      <button data-dir="-1" aria-label="Geser kiri"
        style="position:absolute;left:0;top:50%;transform:translateY(-50%);z-index:2;width:36px;height:36px;border-radius:50%;border:1.5px solid var(--line);background:#fff;cursor:pointer;display:grid;place-items:center">
        <svg viewBox="0 0 24 24" style="width:16px;height:16px;fill:none;stroke:var(--g7);stroke-width:2" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
      </button>
      <div class="car" style="display:flex;gap:1rem;overflow-x:hidden;scroll-snap-type:x mandatory">
        @foreach($produkUmkm as $pk)
        <div class="card" style="min-width:220px;flex-shrink:0;scroll-snap-align:start">
          @if($pk->foto)
          <div class="card-img" style="background-image:url('{{ Storage::url($pk->foto->path) }}')"></div>
          @else
          <div class="card-img" style="background:var(--g2);display:grid;place-items:center">
            <svg class="ic" viewBox="0 0 24 24" style="width:36px;height:36px;color:var(--g4)" aria-hidden="true">{!! config('icons.bag','') !!}</svg>
          </div>
          @endif
          <div class="card-body">
            <div class="card-meta">{{ $pk->umkm->nama_usaha ?? '' }}</div>
            <div class="card-title">{{ $pk->nama }}</div>
            @if($pk->harga)
            <p class="card-text" style="font-weight:600;color:var(--g7)">{{ rupiah_singkat($pk->harga) }}</p>
            @endif
          </div>
        </div>
        @endforeach
      </div>
      <button data-dir="1" aria-label="Geser kanan"
        style="position:absolute;right:0;top:50%;transform:translateY(-50%);z-index:2;width:36px;height:36px;border-radius:50%;border:1.5px solid var(--line);background:#fff;cursor:pointer;display:grid;place-items:center">
        <svg viewBox="0 0 24 24" style="width:16px;height:16px;fill:none;stroke:var(--g7);stroke-width:2" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
      </button>
    </div>
  </div>
</section>
@endif

{{-- GALERI --}}
@if($galeri->count())
<section class="section reveal" style="background:var(--cream)">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem">
      <h2 style="margin:0">Galeri Desa</h2>
      <a href="{{ route('galeri') }}" class="btn btn-outline">Lihat Semua →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:.75rem">
      @foreach($galeri as $g)
      <div class="reveal" style="border-radius:12px;overflow:hidden;aspect-ratio:4/3;background:var(--g2)">
        <img src="{{ $g->url() }}" alt="{{ $g->caption ?? 'Galeri desa' }}"
          style="width:100%;height:100%;object-fit:cover;display:block" loading="lazy">
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- CTA PENGADUAN --}}
<section style="background:var(--g7);color:#fff;padding-block:4rem;text-align:center" class="reveal">
  <div class="container" style="max-width:600px">
    <p style="color:var(--gold);font-size:.82rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;margin-bottom:.5rem">Ada yang ingin Anda sampaikan?</p>
    <h2 style="color:#fff;margin-bottom:.75rem">Laporkan ke Kami</h2>
    <p style="color:rgba(255,255,255,.75);margin-bottom:1.75rem;font-size:.93rem">Aspirasi, pengaduan, atau laporan Anda sangat berarti bagi kemajuan desa. Kami siap mendengarkan dan menindaklanjuti.</p>
    <a href="{{ route('pengaduan.index') }}" class="btn btn-gold" style="padding:.85rem 2.5rem;font-size:1rem">Buat Pengaduan →</a>
  </div>
</section>

@endsection
