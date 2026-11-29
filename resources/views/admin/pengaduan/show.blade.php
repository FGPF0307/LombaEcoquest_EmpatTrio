@extends('layouts.admin')
@section('title', 'Detail Pengaduan')
@section('content')
<div class="page-header">
    <h1>Detail Pengaduan</h1>
    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <table style="width:100%;margin-bottom:1rem">
        <tr><td style="width:140px;font-weight:600">No. Tiket</td><td>{{ $pengaduan->kode_tiket }}</td></tr>
        <tr><td style="font-weight:600">Nama</td><td>{{ $pengaduan->is_anonim ? 'Anonim' : $pengaduan->nama }}</td></tr>
        <tr><td style="font-weight:600">Kontak</td><td>{{ $pengaduan->no_hp }}{{ $pengaduan->email ? ' · ' . $pengaduan->email : '' }}</td></tr>
        <tr><td style="font-weight:600">Kategori</td><td>{{ ucfirst($pengaduan->kategori) }}</td></tr>
        <tr><td style="font-weight:600">Judul</td><td>{{ $pengaduan->judul }}</td></tr>
        <tr><td style="font-weight:600">Isi</td><td style="white-space:pre-wrap">{{ $pengaduan->isi }}</td></tr>
        @if($pengaduan->lokasi)<tr><td style="font-weight:600">Lokasi</td><td>{{ $pengaduan->lokasi }}</td></tr>@endif
        <tr><td style="font-weight:600">Status</td><td><span class="badge badge-{{ $pengaduan->status=='selesai'?'green':($pengaduan->status=='ditolak'?'gray':'gold') }}">{{ ucfirst($pengaduan->status) }}</span></td></tr>
        <tr><td style="font-weight:600">Tanggal</td><td>{{ tgl_id($pengaduan->created_at) }}</td></tr>
    </table>

    @if($pengaduan->media->count())
    <div style="margin-bottom:1.5rem">
        <strong>Lampiran:</strong><br>
        @foreach($pengaduan->media as $m)
        <a href="{{ Storage::url($m->path) }}" target="_blank">
            <img src="{{ Storage::url($m->path) }}" style="height:80px;margin:4px;border-radius:4px">
        </a>
        @endforeach
    </div>
    @endif

    <h3 style="margin-bottom:1rem">Tanggapan</h3>
    @foreach($pengaduan->tanggapan as $t)
    <div style="background:#f5f5f5;padding:.75rem;border-radius:6px;margin-bottom:.75rem">
        <small style="color:#666">{{ tgl_id($t->created_at) }}</small>
        <p style="margin:.25rem 0 0">{{ $t->isi }}</p>
    </div>
    @endforeach

    <form method="POST" action="{{ route('admin.pengaduan.tanggapan', $pengaduan->id) }}" style="margin-top:1rem">
        @csrf
        <div class="form-group">
            <label>Tambah Tanggapan</label>
            <textarea name="isi" rows="4" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Ubah Status Pengaduan</label>
            <select name="status" class="form-control">
                @foreach(['diterima','diproses','selesai','ditolak'] as $s)
                <option value="{{ $s }}" @selected($pengaduan->status==$s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Tanggapan</button>
    </form>
</div>
@endsection
