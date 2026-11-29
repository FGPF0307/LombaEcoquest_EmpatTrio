<footer class="ftr">
  <div class="container">
    <div class="ftr-grid">

      <div>
        <a class="brand" href="{{ route('beranda') }}" style="margin-bottom:16px;display:inline-flex">
          @php $logoDesa = img_first('logo'); @endphp
          @if($logoDesa)
          <img class="logo-img" src="{{ $logoDesa }}" alt="Logo {{ $desa->nama_desa ?? 'Desa' }}">
          @else
          <div class="logo">
            <svg viewBox="0 0 24 24" style="width:22px;height:22px;stroke:#e8a838;stroke-width:2;fill:none;stroke-linecap:round;stroke-linejoin:round"><path d="M12 2C8.5 2 5 5.5 5 9.5c0 5.5 7 12.5 7 12.5s7-7 7-12.5C19 5.5 15.5 2 12 2z"/><circle cx="12" cy="9" r="2.5"/></svg>
          </div>
          @endif
          <div>
            <b>{{ $desa->nama_desa ?? 'Desa' }}</b>
            <small>{{ $desa->kecamatan ?? '' }}</small>
          </div>
        </a>
        <p style="margin-top:12px">{{ $desa->kabupaten ?? '' }}, {{ $desa->provinsi ?? '' }}</p>
        <p style="margin-top:6px">{{ $desa->alamat ?? '' }}</p>
        @if($desa->telepon ?? null)
        <p style="margin-top:6px">📞 {{ $desa->telepon }}</p>
        @endif
        @if($desa->email ?? null)
        <p style="margin-top:4px">✉️ {{ $desa->email }}</p>
        @endif
      </div>

      <div>
        <h4>Navigasi</h4>
        <ul>
          <li><a href="{{ route('beranda') }}">Beranda</a></li>
          <li><a href="{{ route('profil.index') }}">Profil Desa</a></li>
          <li><a href="{{ route('kabar') }}">Kabar &amp; Agenda</a></li>
          <li><a href="{{ route('transparansi') }}">Transparansi Dana</a></li>
          <li><a href="{{ route('galeri') }}">Galeri</a></li>
        </ul>
      </div>

      <div>
        <h4>Layanan &amp; Pengajuan</h4>
        <ul>
          <li><a href="{{ route('layanan.index') }}">Layanan Desa</a></li>
          <li><a href="{{ route('pengaduan.index') }}">Pengaduan</a></li>
          <li><a href="{{ route('potensi.index') }}">Wisata &amp; Budaya</a></li>
          <li><a href="{{ route('umkm.index') }}">UMKM &amp; Produk</a></li>
          <li><a href="{{ route('kontak') }}">Hubungi Kami</a></li>
        </ul>
      </div>

    </div>

    <div class="ftr-bot">
      <span>&copy; {{ date('Y') }} {{ $desa->nama_desa ?? 'Desa' }}. Hak Cipta Dilindungi.</span>
      <span>Dibangun dengan ❤️ untuk kemajuan desa</span>
    </div>
  </div>
</footer>
