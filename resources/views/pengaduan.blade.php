@extends('layouts.app')
@section('title', 'Pengaduan & Kontak — ' . ($desa->nama_desa ?? 'Desa'))

@section('content')

{{-- HERO --}}
<section class="section" style="background:var(--g9);padding-block:60px 50px">
  <div class="container" style="text-align:center;max-width:680px">
    <p style="color:var(--gold);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.5rem">Layanan Aspirasi</p>
    <h1 style="margin-bottom:1rem">Pengaduan &amp; Kontak</h1>
    <p style="color:var(--mut)">Sampaikan aspirasi, laporan, atau pertanyaan Anda. Kami berkomitmen merespons setiap pengaduan dengan transparan.</p>
  </div>
</section>

{{-- TABS: Kirim / Lacak --}}
<section class="section" style="background:var(--cream)">
  <div class="container" style="max-width:760px">

    @if(session('sukses'))
    <div style="background:#d1fae5;border:1px solid #6ee7b7;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;color:#065f46;font-size:.9rem">
      <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px;vertical-align:-.2em;margin-right:.4rem;stroke:#059669;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><polyline points="20 6 9 17 4 12"/></svg>
      {{ session('sukses') }}
    </div>
    @endif

    <div style="display:flex;border-bottom:2px solid var(--g2);margin-bottom:2rem;gap:.25rem">
      <button class="tab-btn active" data-tab="kirim" style="padding:.6rem 1.25rem;font-weight:600;font-size:.9rem;background:none;border:none;cursor:pointer;color:var(--g7);border-bottom:3px solid var(--g7);margin-bottom:-2px;border-radius:4px 4px 0 0">
        <svg class="ic" viewBox="0 0 24 24" style="width:14px;height:14px;vertical-align:-.15em;margin-right:.3rem">{!! config('icons.mail','') !!}</svg>
        Kirim Aduan
      </button>
      <button class="tab-btn" data-tab="lacak" style="padding:.6rem 1.25rem;font-weight:600;font-size:.9rem;background:none;border:none;cursor:pointer;color:var(--mut);border-bottom:3px solid transparent;margin-bottom:-2px;border-radius:4px 4px 0 0">
        <svg class="ic" viewBox="0 0 24 24" style="width:14px;height:14px;vertical-align:-.15em;margin-right:.3rem">{!! config('icons.search','') !!}</svg>
        Lacak Aduan
      </button>
    </div>

    {{-- TAB: KIRIM ADUAN --}}
    <div id="panel-kirim" class="tab-panel">
      <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        {{-- Honeypot --}}
        <input type="text" name="honeypot" style="display:none" tabindex="-1" autocomplete="off">

        @if($errors->any())
        <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;color:#991b1b;font-size:.85rem">
          <ul style="margin:0;padding-left:1.25rem">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
        @endif

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
          <div>
            <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.4rem">Nama Lengkap <span style="color:var(--gold)">*</span></label>
            <input type="text" name="nama" value="{{ old('nama') }}"
              style="width:100%;padding:.65rem .9rem;border:1.5px solid var(--g2);border-radius:10px;font-size:.9rem;background:#fff;outline:none;box-sizing:border-box"
              placeholder="Nama Anda" required>
          </div>
          <div>
            <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.4rem">Nomor HP <span style="color:var(--gold)">*</span></label>
            <input type="tel" name="no_hp" value="{{ old('no_hp') }}"
              style="width:100%;padding:.65rem .9rem;border:1.5px solid var(--g2);border-radius:10px;font-size:.9rem;background:#fff;outline:none;box-sizing:border-box"
              placeholder="08xxxxxxxx" required>
          </div>
        </div>

        <div style="margin-top:1rem">
          <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.4rem">Email</label>
          <input type="email" name="email" value="{{ old('email') }}"
            style="width:100%;padding:.65rem .9rem;border:1.5px solid var(--g2);border-radius:10px;font-size:.9rem;background:#fff;outline:none;box-sizing:border-box"
            placeholder="email@contoh.com (opsional)">
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1rem">
          <div>
            <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.4rem">Kategori <span style="color:var(--gold)">*</span></label>
            <select name="kategori" required
              style="width:100%;padding:.65rem .9rem;border:1.5px solid var(--g2);border-radius:10px;font-size:.9rem;background:#fff;outline:none;box-sizing:border-box">
              <option value="">— Pilih Kategori —</option>
              @foreach(config('desa.kategori_pengaduan', []) as $key => $label)
              <option value="{{ $key }}" @selected(old('kategori') == $key)>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.4rem">Proyek Terkait</label>
            <select name="proyek_id"
              style="width:100%;padding:.65rem .9rem;border:1.5px solid var(--g2);border-radius:10px;font-size:.9rem;background:#fff;outline:none;box-sizing:border-box">
              <option value="">— Tidak ada —</option>
              @foreach($proyek as $pj)
              <option value="{{ $pj->id }}" @selected(old('proyek_id', request('proyek')) == $pj->id)>{{ $pj->nama }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div style="margin-top:1rem">
          <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.4rem">Judul Pengaduan <span style="color:var(--gold)">*</span></label>
          <input type="text" name="judul" value="{{ old('judul') }}"
            style="width:100%;padding:.65rem .9rem;border:1.5px solid var(--g2);border-radius:10px;font-size:.9rem;background:#fff;outline:none;box-sizing:border-box"
            placeholder="Ringkasan singkat pengaduan Anda" required>
        </div>

        <div style="margin-top:1rem">
          <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.4rem">Isi Pengaduan <span style="color:var(--gold)">*</span></label>
          <textarea name="isi" rows="5" required
            style="width:100%;padding:.65rem .9rem;border:1.5px solid var(--g2);border-radius:10px;font-size:.9rem;background:#fff;outline:none;resize:vertical;box-sizing:border-box"
            placeholder="Jelaskan pengaduan Anda secara detail...">{{ old('isi') }}</textarea>
        </div>

        <div style="margin-top:1rem">
          <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.4rem">Lokasi Kejadian</label>
          <input type="text" name="lokasi" value="{{ old('lokasi') }}"
            style="width:100%;padding:.65rem .9rem;border:1.5px solid var(--g2);border-radius:10px;font-size:.9rem;background:#fff;outline:none;box-sizing:border-box"
            placeholder="Contoh: RT 02 RW 05, Dusun Sari (opsional)">
        </div>

        <div style="margin-top:1rem">
          <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.4rem">Foto Pendukung</label>
          <input type="file" name="foto[]" accept="image/jpeg,image/png" multiple
            style="width:100%;padding:.5rem;border:1.5px dashed var(--g2);border-radius:10px;font-size:.85rem;background:#fff;box-sizing:border-box">
          <small style="color:var(--mut);font-size:.78rem">Maks. 3 foto, format JPG/PNG, ukuran maks. 2 MB per foto.</small>
        </div>

        <div style="margin-top:1rem">
          <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;font-size:.85rem">
            <input type="checkbox" name="is_anonim" value="1" @checked(old('is_anonim'))
              style="width:16px;height:16px;accent-color:var(--g7)">
            Sembunyikan nama saya (pengaduan akan ditampilkan sebagai "Anonim")
          </label>
        </div>

        <div style="margin-top:1.5rem;display:flex;gap:.75rem;flex-wrap:wrap">
          <button type="submit" class="btn btn-gold" style="flex:1;min-width:160px;justify-content:center">
            <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            Kirim Pengaduan
          </button>
        </div>
      </form>
    </div>

    {{-- TAB: LACAK ADUAN --}}
    <div id="panel-lacak" class="tab-panel" style="display:none">
      <form method="GET" action="{{ route('pengaduan.index') }}#lacak" style="display:flex;gap:.75rem;flex-wrap:wrap;margin-bottom:1.5rem">
        <input type="text" name="kode" value="{{ request('kode') }}"
          style="flex:1;min-width:200px;padding:.65rem .9rem;border:1.5px solid var(--g2);border-radius:10px;font-size:.9rem;background:#fff;outline:none"
          placeholder="Masukkan kode tiket (ADU-YYMMDD-NNNN)">
        <button type="submit" class="btn btn-gold">Cek Status</button>
      </form>

      @if(request('kode'))
        @if($lacak)
        <div style="background:#fff;border:1.5px solid var(--g2);border-radius:16px;padding:1.5rem">
          <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:.5rem;margin-bottom:1rem">
            <div>
              <p style="font-size:.8rem;color:var(--mut);margin-bottom:.2rem">Kode Tiket</p>
              <code style="font-size:1rem;font-weight:700;color:var(--g7)">{{ $lacak->kode_tiket }}</code>
            </div>
            <span style="padding:.3rem .75rem;border-radius:20px;font-size:.78rem;font-weight:600;
              background:{{ match($lacak->status) { 'diterima'=>'#fef3c7','diproses'=>'#dbeafe','selesai'=>'#d1fae5','ditolak'=>'#fee2e2',default=>'#f3f4f6'} }};
              color:{{ match($lacak->status) { 'diterima'=>'#92400e','diproses'=>'#1e40af','selesai'=>'#065f46','ditolak'=>'#991b1b',default=>'#374151'} }}">
              {{ ucfirst($lacak->status) }}
            </span>
          </div>
          <h3 style="margin-bottom:.4rem">{{ $lacak->judul }}</h3>
          <p style="color:var(--mut);font-size:.85rem;margin-bottom:1rem">{{ $lacak->kategori }} • {{ tgl_id($lacak->created_at) }}</p>
          <p style="font-size:.9rem;line-height:1.6">{{ $lacak->isi }}</p>

          @if($lacak->tanggapan->count())
          <div style="margin-top:1.5rem;border-top:1px solid var(--g2);padding-top:1.25rem">
            <h4 style="font-size:.9rem;margin-bottom:1rem">Riwayat Tanggapan</h4>
            @foreach($lacak->tanggapan as $t)
            <div style="display:flex;gap:.75rem;margin-bottom:1rem">
              <div style="width:32px;height:32px;border-radius:50%;background:var(--g7);display:grid;place-items:center;flex-shrink:0">
                <svg class="ic" viewBox="0 0 24 24" style="width:14px;height:14px;stroke:#fff;fill:none;stroke-width:2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </div>
              <div style="flex:1">
                <p style="font-size:.8rem;font-weight:600;margin-bottom:.2rem">{{ $t->admin->name ?? 'Petugas Desa' }} <span style="color:var(--mut);font-weight:400">· {{ tgl_id($t->created_at) }}</span></p>
                <p style="font-size:.88rem;line-height:1.5">{{ $t->isi }}</p>
              </div>
            </div>
            @endforeach
          </div>
          @endif
        </div>
        @else
        <div style="text-align:center;padding:2rem;background:#fff;border:1.5px solid var(--g2);border-radius:16px">
          <svg class="ic" viewBox="0 0 24 24" style="width:40px;height:40px;stroke:var(--mut);fill:none;stroke-width:1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <p style="color:var(--mut);margin-top:.75rem">Kode tiket <strong>{{ request('kode') }}</strong> tidak ditemukan.</p>
        </div>
        @endif
      @else
      <div style="text-align:center;padding:2.5rem;background:#fff;border:1.5px dashed var(--g2);border-radius:16px">
        <svg class="ic" viewBox="0 0 24 24" style="width:40px;height:40px;stroke:var(--g5);fill:none;stroke-width:1.5"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
        <p style="color:var(--mut);margin-top:.75rem;font-size:.88rem">Masukkan kode tiket yang Anda terima saat mengirim pengaduan.</p>
      </div>
      @endif
    </div>

  </div>
</section>

{{-- KONTAK KANTOR DESA --}}
<section id="kontak" class="section" style="background:var(--g9)">
  <div class="container">
    <div style="text-align:center;margin-bottom:2.5rem">
      <p style="color:var(--gold);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem">Lokasi Kami</p>
      <h2>Kantor Desa</h2>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;align-items:start">
      <div>
        <div style="display:flex;flex-direction:column;gap:1rem">
          @if($desa->alamat ?? null)
          <div style="display:flex;gap:.75rem">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--g7);display:grid;place-items:center;flex-shrink:0">
              <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M12 2C8.5 2 5 5.5 5 9.5c0 5.5 7 12.5 7 12.5s7-7 7-12.5C19 5.5 15.5 2 12 2z"/><circle cx="12" cy="9" r="2.5"/></svg>
            </div>
            <div>
              <p style="font-weight:600;font-size:.85rem;margin-bottom:.1rem">Alamat</p>
              <p style="color:var(--mut);font-size:.85rem;line-height:1.5">{{ $desa->alamat }}<br>{{ $desa->kecamatan }}, {{ $desa->kabupaten }}<br>{{ $desa->provinsi }}</p>
            </div>
          </div>
          @endif
          @if($desa->telepon ?? null)
          <div style="display:flex;gap:.75rem">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--g7);display:grid;place-items:center;flex-shrink:0">
              <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.42 2 2 0 0 1 3.6 1.26h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6 6l.94-.93a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7 2 2 0 0 1 1.72 2z"/></svg>
            </div>
            <div>
              <p style="font-weight:600;font-size:.85rem;margin-bottom:.1rem">Telepon</p>
              <p style="color:var(--mut);font-size:.85rem">{{ $desa->telepon }}</p>
            </div>
          </div>
          @endif
          @if($desa->email ?? null)
          <div style="display:flex;gap:.75rem">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--g7);display:grid;place-items:center;flex-shrink:0">
              <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div>
              <p style="font-weight:600;font-size:.85rem;margin-bottom:.1rem">Email</p>
              <p style="color:var(--mut);font-size:.85rem">{{ $desa->email }}</p>
            </div>
          </div>
          @endif
          @if($desa->jam_operasional ?? null)
          <div style="display:flex;gap:.75rem">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--g7);display:grid;place-items:center;flex-shrink:0">
              <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div>
              <p style="font-weight:600;font-size:.85rem;margin-bottom:.1rem">Jam Operasional</p>
              <p style="color:var(--mut);font-size:.85rem">{{ $desa->jam_operasional }}</p>
            </div>
          </div>
          @endif
        </div>

        {{-- Form pesan singkat --}}
        <div id="kirim-pesan" style="margin-top:2rem;background:#fff;border-radius:16px;padding:1.5rem;scroll-margin-top:100px">
          <style>
          .kp-form{display:grid;gap:.75rem}
          .kp-form input,.kp-form textarea{width:100%;box-sizing:border-box;padding:.6rem .85rem;border:1.5px solid #cfd8d3;border-radius:8px;font-size:.88rem;font-family:inherit;outline:none;background:#fff;color:var(--ink)}
          .kp-form input:focus,.kp-form textarea:focus{border-color:var(--g7)}
          .kp-form .kp-err{border-color:#ef4444}
          .kp-form textarea{resize:vertical}
          .kp-note{font-size:.75rem;color:var(--mut);margin-top:-.4rem}
          .kp-msg{font-size:.78rem;color:#b91c1c;margin-top:-.45rem}
          </style>
          <h3 style="font-size:1rem;margin-bottom:1rem">Kirim Pesan</h3>
          @if(session('sukses_pesan'))
          <p role="status" style="color:#065f46;background:#d1fae5;padding:.6rem .9rem;border-radius:8px;font-size:.85rem;margin-bottom:1rem">{{ session('sukses_pesan') }}</p>
          @endif
          @php $ep = $errors->pesan; @endphp
          @if($ep->any())
          <div role="alert" style="color:#991b1b;background:#fee2e2;padding:.6rem .9rem;border-radius:8px;font-size:.82rem;margin-bottom:1rem">
            Pesan belum terkirim. Periksa isian yang ditandai merah.
          </div>
          @endif
          <form method="POST" action="{{ route('kontak.store') }}" class="kp-form" id="form-pesan" novalidate>
            @csrf
            <input type="text" name="nama" placeholder="Nama *" required maxlength="100" value="{{ old('nama') }}" aria-label="Nama" class="{{ $ep->has('nama') ? 'kp-err' : '' }}">
            @if($ep->has('nama'))<p class="kp-msg">{{ $ep->first('nama') }}</p>@endif

            <input type="email" name="email" placeholder="Email *" required maxlength="150" value="{{ old('email') }}" aria-label="Email" class="{{ $ep->has('email') ? 'kp-err' : '' }}">
            @if($ep->has('email'))<p class="kp-msg">{{ $ep->first('email') }}</p>@endif

            <input type="tel" name="telepon" placeholder="No. Telepon / WhatsApp (opsional)" maxlength="20" inputmode="tel" value="{{ old('telepon') }}" aria-label="Nomor telepon (opsional)" class="{{ $ep->has('telepon') ? 'kp-err' : '' }}">
            @if($ep->has('telepon'))<p class="kp-msg">{{ $ep->first('telepon') }}</p>@else<p class="kp-note">Boleh dikosongkan. Diisi jika ingin dihubungi lewat telepon/WA.</p>@endif

            <input type="text" name="subjek" placeholder="Subjek *" required maxlength="200" value="{{ old('subjek') }}" aria-label="Subjek" class="{{ $ep->has('subjek') ? 'kp-err' : '' }}">
            @if($ep->has('subjek'))<p class="kp-msg">{{ $ep->first('subjek') }}</p>@endif

            <textarea name="isi" rows="4" placeholder="Pesan Anda *" required maxlength="5000" aria-label="Pesan" class="{{ $ep->has('isi') ? 'kp-err' : '' }}">{{ old('isi') }}</textarea>
            @if($ep->has('isi'))<p class="kp-msg">{{ $ep->first('isi') }}</p>@endif

            <button type="submit" class="btn btn-gold" style="justify-content:center">Kirim Pesan</button>
          </form>
          <script>
          // Cek di browser dulu supaya pesan kosong / hanya spasi tidak terkirim
          document.getElementById('form-pesan').addEventListener('submit', function (e) {
            const f = this, cek = [
              ['nama',   v => v.trim() !== '',                               'Nama wajib diisi.'],
              ['email',  v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()),    'Format email tidak valid.'],
              ['telepon',v => v.trim() === '' || /^[0-9+\-\s()]{6,20}$/.test(v.trim()), 'Nomor telepon hanya boleh berisi angka (boleh diawali +), 6–20 digit.'],
              ['subjek', v => v.trim() !== '',                               'Subjek wajib diisi.'],
              ['isi',    v => v.trim().length >= 3,                          'Pesan tidak boleh kosong.'],
            ];
            f.querySelectorAll('.kp-msg.js').forEach(m => m.remove());
            let pertama = null;
            cek.forEach(([nama, ok, pesan]) => {
              const el = f.elements[nama];
              const valid = ok(el.value);
              el.classList.toggle('kp-err', !valid);
              if (!valid) {
                const p = document.createElement('p'); p.className = 'kp-msg js'; p.textContent = pesan;
                const note = el.nextElementSibling;
                (note && note.classList.contains('kp-note') ? note : el).insertAdjacentElement('afterend', p);
                pertama = pertama || el;
              }
            });
            if (pertama) { e.preventDefault(); pertama.focus(); }
          });
          </script>
        </div>
      </div>

      <div>
        @if($desa->maps_embed ?? null)
        <div style="border-radius:16px;overflow:hidden;height:420px;background:var(--g2)">
          {!! $desa->maps_embed !!}
        </div>
        @else
        <div style="border-radius:16px;overflow:hidden;height:420px;background:var(--g2);display:grid;place-items:center">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d18873.788870649154!2d106.5310942323055!3d-6.03238043618416!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e41fd87c551928b%3A0xb4c361b8439d29ad!2sMarga%20Mulya%2C%20Mauk%2C%20Tangerang%20Regency%2C%20Banten!5e0!3m2!1sen!2sid!4v1795947270028!5m2!1sen!2sid"
            width="100%" height="420" style="border:0" loading="lazy" title="Peta Lokasi Desa"></iframe>
        </div>
        @endif
      </div>
    </div>
  </div>
</section>

{{-- KONTAK PENTING --}}
@if($kontak->count())
<section class="section" style="background:var(--cream)">
  <div class="container">
    <div style="text-align:center;margin-bottom:2rem">
      <p style="color:var(--g7);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-bottom:.3rem">Hubungi Langsung</p>
      <h2>Kontak Penting</h2>
    </div>
    <div class="grid-3" style="margin-top:1.5rem">
      @foreach($kontak as $k)
      <div class="reveal" style="background:#fff;border:1.5px solid var(--g2);border-radius:16px;padding:1.25rem;display:flex;gap:.75rem;align-items:flex-start">
        <div style="width:40px;height:40px;border-radius:12px;background:var(--g9);display:grid;place-items:center;flex-shrink:0">
          <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px;stroke:var(--g7);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.42 2 2 0 0 1 3.6 1.26h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.91a16 16 0 0 0 6 6l.94-.93a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7 2 2 0 0 1 1.72 2z"/></svg>
        </div>
        <div>
          <p style="font-weight:700;font-size:.9rem;margin-bottom:.1rem">{{ $k->nama }}</p>
          @if($k->kategori)<p style="color:var(--gold);font-size:.75rem;font-weight:600;text-transform:uppercase;margin-bottom:.3rem">{{ $k->kategori }}</p>@endif
          <p style="color:var(--g7);font-size:.9rem;font-weight:600">{{ $k->nomor }}</p>
          @if($k->keterangan)<p style="color:var(--mut);font-size:.78rem;margin-top:.2rem">{{ $k->keterangan }}</p>@endif
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@endsection

@push('scripts')
<script>
(function(){
  const btns = document.querySelectorAll('.tab-btn');
  const panels = document.querySelectorAll('.tab-panel');
  btns.forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;
      btns.forEach(b => {
        const on = b.dataset.tab === target;
        b.classList.toggle('active', on);
        b.style.color = on ? 'var(--g7)' : 'var(--mut)';
        b.style.borderBottomColor = on ? 'var(--g7)' : 'transparent';
      });
      panels.forEach(p => p.style.display = p.id === 'panel-' + target ? '' : 'none');
    });
  });
  // auto-switch ke tab lacak jika ada ?kode=
  if (new URLSearchParams(location.search).has('kode')) {
    document.querySelector('[data-tab="lacak"]')?.click();
  }
})();
</script>
@endpush
