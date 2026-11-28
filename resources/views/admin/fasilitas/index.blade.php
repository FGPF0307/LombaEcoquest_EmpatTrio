@extends('layouts.admin')
@section('title', 'Fasilitas')
@section('content')
<div class="page-header">
    <h1>Fasilitas Desa</h1>
    <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Nama</th><th>Kategori</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($fasilitas as $f)
        <tr>
            <td>{{ $f->nama }}</td>
            <td>{{ $f->kategori }}</td>
            <td>
                <a href="{{ route('admin.fasilitas.edit', $f->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.fasilitas.destroy', $f->id) }}" style="display:inline" data-confirm="Hapus?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="3" style="text-align:center">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $fasilitas->links() }}
</div>
@endsection
