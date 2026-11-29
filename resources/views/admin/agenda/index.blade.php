@extends('layouts.admin')
@section('title', 'Agenda')
@section('content')
<div class="page-header">
    <h1>Agenda</h1>
    <a href="{{ route('admin.agenda.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Judul</th><th>Tanggal</th><th>Lokasi</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($agenda as $a)
        <tr>
            <td>{{ Str::limit($a->judul, 40) }}</td>
            <td>{{ tgl_id($a->tanggal_mulai) }}</td>
            <td>{{ $a->lokasi }}</td>
            <td>
                <a href="{{ route('admin.agenda.edit', $a->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.agenda.destroy', $a->id) }}" style="display:inline" data-confirm="Hapus agenda ini?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" style="text-align:center">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $agenda->links() }}
</div>
@endsection
