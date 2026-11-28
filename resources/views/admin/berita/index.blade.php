@extends('layouts.admin')
@section('title', 'Berita')
@section('content')
<div class="page-header">
    <h1>Berita</h1>
    <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($berita as $b)
        <tr>
            <td>{{ Str::limit($b->judul, 50) }}</td>
            <td>{{ $b->kategori }}</td>
            <td>{{ tgl_id($b->created_at) }}</td>
            <td>
                <a href="{{ route('admin.berita.edit', $b->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.berita.destroy', $b->id) }}" style="display:inline" data-confirm="Hapus berita ini?">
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
    {{ $berita->links() }}
</div>
@endsection
