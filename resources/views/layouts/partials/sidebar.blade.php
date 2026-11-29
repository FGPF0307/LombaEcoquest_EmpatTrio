<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <span>Admin Desa</span>
    </div>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>

        <div class="nav-label">Profil Desa</div>
        <a href="{{ route('admin.profil.edit') }}" class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">Pengaturan Desa</a>
        <a href="{{ route('admin.banner.index') }}" class="{{ request()->routeIs('admin.banner.*') ? 'active' : '' }}">Banner</a>
        <a href="{{ route('admin.galeri.index') }}" class="{{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">Galeri</a>

        <div class="nav-label">Pemerintahan</div>
        <a href="{{ route('admin.perangkat.index') }}" class="{{ request()->routeIs('admin.perangkat.*') ? 'active' : '' }}">Aparat Desa</a>
        <a href="{{ route('admin.apbdes.index') }}" class="{{ request()->routeIs('admin.apbdes.*') ? 'active' : '' }}">APBDes</a>
        <a href="{{ route('admin.proyek.index') }}" class="{{ request()->routeIs('admin.proyek.*') ? 'active' : '' }}">Proyek & Pembangunan</a>

        <div class="nav-label">Informasi</div>
        <a href="{{ route('admin.berita.index') }}" class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">Berita & Pengumuman</a>
        <a href="{{ route('admin.agenda.index') }}" class="{{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">Agenda & Kegiatan Rutin</a>
        <a href="{{ route('admin.organisasi.index') }}" class="{{ request()->routeIs('admin.organisasi.*') ? 'active' : '' }}">Organisasi Desa</a>
        <a href="{{ route('admin.dokumen.index') }}" class="{{ request()->routeIs('admin.dokumen.*') ? 'active' : '' }}">Dokumen</a>
        <a href="{{ route('admin.statistik.index') }}" class="{{ request()->routeIs('admin.statistik.*') ? 'active' : '' }}">Statistik Data Desa</a>
        <a href="{{ route('admin.fasilitas.index') }}" class="{{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}">Fasilitas</a>

        <div class="nav-label">Potensi & Ekonomi</div>
        <a href="{{ route('admin.potensi.index') }}" class="{{ request()->routeIs('admin.potensi.*') ? 'active' : '' }}">Potensi Desa</a>
        <a href="{{ route('admin.umkm.index') }}" class="{{ request()->routeIs('admin.umkm.*') ? 'active' : '' }}">UMKM</a>

        <div class="nav-label">Layanan Warga</div>
        <a href="{{ route('admin.layanan.index') }}" class="{{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">Layanan</a>
        <a href="{{ route('admin.pengaduan.index') }}" class="{{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">Pengaduan</a>
        <a href="{{ route('admin.pesan.index') }}" class="{{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}">Pesan Masuk</a>

        <div class="nav-label">Sistem</div>
        <a href="{{ route('admin.pengunjung.index') }}" class="{{ request()->routeIs('admin.pengunjung.*') ? 'active' : '' }}">Statistik Pengunjung</a>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Pengguna</a>

        <div class="nav-label">Akun</div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Keluar</button>
        </form>
    </nav>
</aside>
