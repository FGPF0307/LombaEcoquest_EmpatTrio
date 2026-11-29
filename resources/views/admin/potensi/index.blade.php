@extends('layouts.admin')
@section('title', 'Potensi Desa')
@section('content')
<div class="page-header">
    <h1>Potensi Desa</h1>
    <a href="{{ route('admin.potensi.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Judul</th><th>Kategori</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($potensi as $p)
        <tr>
            <td>{{ Str::limit($p->nama, 50) }}</td>
            <td>{{ ucfirst($p->tipe) }}</td>
            <td>
                <a href="{{ route('admin.potensi.edit', $p->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.potensi.destroy', $p->id) }}" style="display:inline" data-confirm="Hapus?">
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
    {{ $potensi->links() }}
</div>
@endsection
