@extends('layouts.admin')
@section('title', 'Statistik')
@section('content')
<div class="page-header">
    <h1>Statistik Desa</h1>
    <a href="{{ route('admin.statistik.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Label</th><th>Nilai</th><th>Satuan</th><th>Tahun</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($statistik as $s)
        <tr>
            <td>{{ $s->label }}</td>
            <td>{{ angka($s->nilai) }}</td>
            <td>{{ $s->satuan }}</td>
            <td>{{ $s->tahun }}</td>
            <td>
                <a href="{{ route('admin.statistik.edit', $s->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.statistik.destroy', $s->id) }}" style="display:inline" data-confirm="Hapus?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
