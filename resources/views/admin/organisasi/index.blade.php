@extends('layouts.admin')
@section('title', 'Organisasi Desa')
@section('content')
<div class="page-header">
    <h1>Organisasi Desa</h1>
    <a href="{{ route('admin.organisasi.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<p style="color:#6b7c74;font-size:.88rem;margin:-.5rem 0 1rem">Tampil di halaman Kabar &amp; Agenda → Organisasi &amp; Kegiatan Rutin. Kegiatan rutin diatur di menu <a href="{{ route('admin.agenda.index') }}">Agenda</a>.</p>
<div class="admin-card">
    <div class="table-wrap">
    <table>
        <thead><tr><th>Nama</th><th>Jenis</th><th>Ketua</th><th>Anggota</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($organisasi as $o)
        <tr>
            <td>{{ $o->nama }}@if($o->singkatan) <small style="color:#6b7c74">({{ $o->singkatan }})</small>@endif</td>
            <td>{{ $jenis[$o->jenis] ?? ucfirst($o->jenis) }}</td>
            <td>{{ $o->ketua ?: '-' }}</td>
            <td>{{ $o->jumlah_anggota !== null ? number_format($o->jumlah_anggota, 0, ',', '.') : '-' }}</td>
            <td style="white-space:nowrap">
                <div class="table-actions">
                    <a href="{{ route('admin.organisasi.edit', $o->id) }}" class="btn btn-sm btn-outline">Edit</a>
                    <form method="POST" action="{{ route('admin.organisasi.destroy', $o->id) }}" style="margin:0" data-confirm="Hapus organisasi &quot;{{ $o->nama }}&quot;?">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center">Belum ada organisasi</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $organisasi->links() }}
</div>
@endsection
