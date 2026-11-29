@php
    $pengumuman = \App\Models\Berita::where('kategori','pengumuman')
        ->where('status','terbit')->orderByDesc('created_at')->take(4)->get();
@endphp
@if($pengumuman->isNotEmpty())
<div class="ticker" aria-hidden="true">
    <div>
        @foreach($pengumuman as $p)<span>📣 {{ $p->judul }}</span>@endforeach
        @foreach($pengumuman as $p)<span>📣 {{ $p->judul }}</span>@endforeach
    </div>
</div>
@else
<div class="ticker" aria-hidden="true">
    <div>
        <span>🌿 Selamat datang di website resmi <b>{{ $desa->nama_desa ?? 'Desa' }}</b></span>
        <span>📍 {{ $desa->kecamatan ?? '' }}, {{ $desa->kabupaten ?? '' }}</span>
        <span>Layanan online tersedia 24 jam untuk seluruh warga</span>
        <span>🌿 Selamat datang di website resmi <b>{{ $desa->nama_desa ?? 'Desa' }}</b></span>
        <span>📍 {{ $desa->kecamatan ?? '' }}, {{ $desa->kabupaten ?? '' }}</span>
        <span>Layanan online tersedia 24 jam untuk seluruh warga</span>
    </div>
</div>
@endif

<header class="hdr" id="hdr">
  <div class="container hdr-in">

    {{-- Brand --}}
    <a class="brand" href="{{ route('beranda') }}">
      @php $logoDesa = img_first('logo'); @endphp
      @if($logoDesa)
      <img class="logo-img" src="{{ $logoDesa }}" alt="Logo {{ $desa->nama_desa ?? 'Desa' }}">
      @else
      <div class="logo">
        <svg viewBox="0 0 24 24"><path d="M12 2C8.5 2 5 5.5 5 9.5c0 5.5 7 12.5 7 12.5s7-7 7-12.5C19 5.5 15.5 2 12 2z"/><circle cx="12" cy="9" r="2.5"/></svg>
      </div>
      @endif
      <div>
        <b>{{ $desa->nama_desa ?? 'Desa' }}</b>
        <small>{{ $desa->kecamatan ?? '' }}</small>
      </div>
    </a>

    {{-- Desktop nav --}}
    <nav class="nav" id="nav" aria-label="Menu utama">

      <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>

      <div class="dd">
        <button class="{{ request()->routeIs('profil.*') || request()->routeIs('pemerintahan') ? 'active' : '' }}" aria-haspopup="true">
          Profil Desa
          <svg class="arr" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="dd-menu">
          <a href="{{ route('profil.index') }}">
            <span class="ic-wrap">
              <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </span>
            <div><b>Tentang Desa</b><small>Geografis &amp; batas wilayah desa</small></div>
          </a>
          <a href="{{ route('pemerintahan') }}">
            <span class="ic-wrap">
              <svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            </span>
            <div><b>Pemerintahan Desa</b><small>Aparat, RT/RW &amp; Layanan</small></div>
          </a>
        </div>
      </div>

      <div class="dd">
        <button class="{{ request()->routeIs('infografis.*') || request()->routeIs('kabar*') ? 'active' : '' }}" aria-haspopup="true">
          Informasi Desa
          <svg class="arr" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="dd-menu">
          <a href="{{ route('infografis.index') }}">
            <span class="ic-wrap">
              <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </span>
            <div><b>Infografis</b><small>Data &amp; statistik desa</small></div>
          </a>
          <a href="{{ route('kabar') }}">
            <span class="ic-wrap">
              <svg viewBox="0 0 24 24"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </span>
            <div><b>Kabar &amp; Agenda</b><small>Berita, agenda &amp; transparansi desa</small></div>
          </a>
        </div>
      </div>

      <div class="dd">
        <button class="{{ request()->routeIs('potensi.*') || request()->routeIs('umkm.*') ? 'active' : '' }}" aria-haspopup="true">
          Potensi Desa
          <svg class="arr" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="dd-menu">
          <a href="{{ route('potensi.index') }}">
            <span class="ic-wrap">
              <svg viewBox="0 0 24 24"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
            </span>
            <div><b>Wisata &amp; Budaya</b><small>Destinasi wisata &amp; seni lokal</small></div>
          </a>
          <a href="{{ route('umkm.index') }}">
            <span class="ic-wrap">
              <svg viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </span>
            <div><b>UMKM &amp; Produk Lokal</b><small>Karya &amp; produk warga desa</small></div>
          </a>
        </div>
      </div>

      <a href="{{ route('galeri') }}" class="{{ request()->routeIs('galeri') ? 'active' : '' }}">Galeri</a>

      <a href="{{ route('pengaduan.index') }}" class="{{ request()->routeIs('kontak') || request()->routeIs('pengaduan.*') ? 'active' : '' }}">Pengaduan &amp; Kontak</a>

    </nav>

    <a class="btn btn-sm" href="{{ route('kontak') }}">Hubungi Kami</a>

    <button class="burger" id="burger" aria-expanded="false" aria-label="Buka menu">
      <i></i><i></i><i></i>
    </button>

  </div>
</header>
<div class="ovl" id="ovl"></div>

<button class="totop" id="totop" aria-label="Kembali ke atas" onclick="window.scrollTo({top:0,behavior:'smooth'})">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
</button>

