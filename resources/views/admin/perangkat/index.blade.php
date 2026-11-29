@extends('layouts.admin')
@section('title', 'Perangkat Desa')
@section('content')
<div class="page-header">
    <h1>Perangkat Desa</h1>
    <a href="{{ route('admin.perangkat.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<div class="admin-card">
    <table>
        <thead><tr><th>Nama</th><th>Jabatan</th><th>Urutan</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($perangkat as $p)
        <tr>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->jabatan }}</td>
            <td>{{ $p->urutan }}</td>
            <td>
                <a href="{{ route('admin.perangkat.edit', $p->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.perangkat.destroy', $p->id) }}" style="display:inline" data-confirm="Hapus?">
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
</div>
@endsection
