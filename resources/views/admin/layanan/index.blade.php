@extends('layouts.admin')
@section('title', 'Layanan')
@section('content')
<div class="page-header">
    <h1>Layanan Desa</h1>
    <a href="{{ route('admin.layanan.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Nama Layanan</th><th>Waktu</th><th>Biaya</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($layanan as $l)
        <tr>
            <td>{{ $l->nama }}</td>
            <td>{{ $l->estimasi_waktu }}</td>
            <td>{{ $l->biaya ?: 'Gratis' }}</td>
            <td>
                <a href="{{ route('admin.layanan.edit', $l->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.layanan.destroy', $l->id) }}" style="display:inline" data-confirm="Hapus?">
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
