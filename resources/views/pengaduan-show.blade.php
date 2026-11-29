@extends('layouts.app')
@section('title', 'Detail Pengaduan ' . $item->kode_tiket)

@section('content')
<section class="section" style="background:var(--cream);min-height:70vh">
  <div class="container" style="max-width:720px">

    @if(session('sukses'))
    <div style="background:#d1fae5;border:1px solid #6ee7b7;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;color:#065f46;font-size:.9rem">
      <svg class="ic" viewBox="0 0 24 24" style="width:16px;height:16px;vertical-align:-.2em;margin-right:.4rem;stroke:#059669;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><polyline points="20 6 9 17 4 12"/></svg>
      {{ session('sukses') }}
    </div>
    @endif

    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem">
      <a href="{{ route('pengaduan.index') }}" style="color:var(--g7);font-size:.85rem;text-decoration:none;display:flex;align-items:center;gap:.3rem">
        <svg class="ic" viewBox="0 0 24 24" style="width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><polyline points="15 18 9 12 15 6"/></svg>
        Kembali
      </a>
      <span style="color:var(--g3)">|</span>
      <span style="font-size:.85rem;color:var(--mut)">Detail Pengaduan</span>
    </div>

    <div style="background:#fff;border:1.5px solid var(--g2);border-radius:20px;padding:2rem">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:.5rem;margin-bottom:1.5rem">
        <div>
          <p style="font-size:.78rem;color:var(--mut);margin-bottom:.2rem">Kode Tiket</p>
          <code style="font-size:1.1rem;font-weight:700;color:var(--g7)">{{ $item->kode_tiket }}</code>
        </div>
        <span style="padding:.35rem .85rem;border-radius:20px;font-size:.78rem;font-weight:600;
          background:{{ match($item->status) { 'diterima'=>'#fef3c7','diproses'=>'#dbeafe','selesai'=>'#d1fae5','ditolak'=>'#fee2e2',default=>'#f3f4f6'} }};
          color:{{ match($item->status) { 'diterima'=>'#92400e','diproses'=>'#1e40af','selesai'=>'#065f46','ditolak'=>'#991b1b',default=>'#374151'} }}">
          {{ ucfirst($item->status) }}
        </span>
      </div>

      <h2 style="font-size:1.2rem;margin-bottom:.5rem">{{ $item->judul }}</h2>
      <div style="display:flex;flex-wrap:wrap;gap:.5rem 1rem;font-size:.8rem;color:var(--mut);margin-bottom:1.25rem">
        <span>{{ $item->kategori }}</span>
        <span>•</span>
        <span>{{ tgl_id($item->created_at) }}</span>
        @if($item->lokasi)<span>• {{ $item->lokasi }}</span>@endif
        @if($item->proyek)<span>• Proyek: {{ $item->proyek->nama }}</span>@endif
      </div>

      <p style="line-height:1.75;font-size:.92rem">{{ $item->isi }}</p>

      @if($item->media->count())
      <div style="margin-top:1.25rem;display:flex;flex-wrap:wrap;gap:.5rem">
        @foreach($item->media as $m)
        <a href="{{ Storage::url($m->path) }}" target="_blank" style="border-radius:10px;overflow:hidden;display:block">
          <img src="{{ Storage::url($m->path) }}" alt="Foto pengaduan" style="width:100px;height:80px;object-fit:cover">
        </a>
        @endforeach
      </div>
      @endif
    </div>

    @if($item->tanggapan->count())
    <div style="margin-top:1.5rem">
      <h3 style="font-size:.95rem;margin-bottom:1rem;color:var(--g7)">Riwayat Tanggapan</h3>
      @foreach($item->tanggapan as $t)
      <div style="display:flex;gap:.75rem;margin-bottom:1.25rem">
        <div style="width:36px;height:36px;border-radius:50%;background:var(--g7);display:grid;place-items:center;flex-shrink:0">
          <svg class="ic" viewBox="0 0 24 24" style="width:15px;height:15px;stroke:#fff;fill:none;stroke-width:2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div style="flex:1;background:#fff;border:1.5px solid var(--g2);border-radius:14px;padding:1rem">
          <p style="font-size:.8rem;font-weight:600;margin-bottom:.4rem">{{ $t->admin->name ?? 'Petugas Desa' }}
            <span style="color:var(--mut);font-weight:400">· {{ tgl_id($t->created_at) }}</span>
          </p>
          <p style="font-size:.88rem;line-height:1.6">{{ $t->isi }}</p>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div style="text-align:center;padding:1.5rem;color:var(--mut);font-size:.85rem">
      Belum ada tanggapan. Kami akan merespons secepatnya.
    </div>
    @endif

  </div>
</section>
@endsection
