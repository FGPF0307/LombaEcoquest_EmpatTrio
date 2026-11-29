@extends('layouts.admin')
@section('title', 'Agenda')
@section('content')
<div class="page-header">
    <h1>Agenda & Kegiatan Rutin</h1>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap">
        <a href="{{ route('admin.agenda.create') }}" class="btn btn-primary">+ Agenda</a>
        <a href="{{ route('admin.agenda.create', ['rutin' => 1]) }}" class="btn btn-outline">+ Kegiatan Rutin</a>
    </div>
</div>
<div class="admin-card">
    <div class="table-wrap">
    <table>
        <thead><tr><th>Judul</th><th>Jenis</th><th>Jadwal</th><th>Lokasi</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($agenda as $a)
        <tr>
            <td>{{ Str::limit($a->judul, 40) }}@if($a->penyelenggara)<br><small style="color:#6b7c74">{{ $a->penyelenggara }}</small>@endif</td>
            <td>
                @if($a->is_rutin)
                    <span style="font-size:.75rem;font-weight:700;color:#b45309;background:#fff4e0;border-radius:6px;padding:.15rem .5rem">Rutin</span>
                @else
                    <span style="font-size:.75rem;font-weight:700;color:var(--g7);background:var(--g1);border-radius:6px;padding:.15rem .5rem">Agenda</span>
                @endif
            </td>
            <td>
                {{ $a->is_rutin ? ($a->pola_rutin ?: '-') : tgl_id($a->tanggal_mulai) }}
                @if(!$a->is_rutin && $a->tanggal_selesai && $a->tanggal_selesai->ne($a->tanggal_mulai)) – {{ tgl_id($a->tanggal_selesai) }}@endif
                @if($a->waktu)<br><small style="color:#6b7c74">{{ substr($a->waktu, 0, 5) }} WIB</small>@endif
            </td>
            <td>{{ $a->lokasi }}</td>
            <td style="white-space:nowrap">
                <div class="table-actions">
                    <a href="{{ route('admin.agenda.edit', $a->id) }}" class="btn btn-sm btn-outline">Edit</a>
                    <form method="POST" action="{{ route('admin.agenda.destroy', $a->id) }}" style="margin:0" data-confirm="Hapus &quot;{{ $a->judul }}&quot;?">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $agenda->links() }}
</div>
@endsection
