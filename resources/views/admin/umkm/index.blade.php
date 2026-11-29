@extends('layouts.admin')
@section('title', 'UMKM')
@section('content')
<div class="page-header">
    <h1>UMKM Desa</h1>
    <a href="{{ route('admin.umkm.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Nama</th><th>Kategori</th><th>Pemilik</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($umkm as $u)
        <tr>
            <td>{{ Str::limit($u->nama_usaha, 40) }}</td>
            <td>{{ $u->kategori }}</td>
            <td>{{ $u->pemilik }}</td>
            <td>
                <a href="{{ route('admin.umkm.edit', $u->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.umkm.destroy', $u->id) }}" style="display:inline" data-confirm="Hapus?">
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
    {{ $umkm->links() }}
</div>
@endsection
