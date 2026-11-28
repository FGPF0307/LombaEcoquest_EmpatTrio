@extends('layouts.admin')
@section('title', 'Dokumen')
@section('content')
<div class="page-header">
    <h1>Dokumen</h1>
    <a href="{{ route('admin.dokumen.create') }}" class="btn btn-primary">+ Upload</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($dokumen as $d)
        <tr>
            <td>{{ Str::limit($d->judul, 50) }}</td>
            <td>{{ $d->kategori }}</td>
            <td>{{ tgl_id($d->created_at) }}</td>
            <td>
                <a href="{{ Storage::url($d->path_file) }}" target="_blank" class="btn btn-sm btn-outline">Lihat</a>
                <a href="{{ route('admin.dokumen.edit', $d->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.dokumen.destroy', $d->id) }}" style="display:inline" data-confirm="Hapus?">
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
    {{ $dokumen->links() }}
</div>
@endsection
