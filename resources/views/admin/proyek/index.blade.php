@extends('layouts.admin')
@section('title', 'Proyek')
@section('content')
<div class="page-header">
    <h1>Proyek Desa</h1>
    <a href="{{ route('admin.proyek.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Nama</th><th>Tahun</th><th>Anggaran</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($proyek as $p)
        <tr>
            <td>{{ Str::limit($p->nama, 40) }}</td>
            <td>{{ $p->tahun }}</td>
            <td>Rp {{ singkat($p->anggaran) }}</td>
            <td><span class="badge badge-{{ $p->status == 'selesai' ? 'green' : 'gold' }}">{{ ucfirst($p->status) }}</span></td>
            <td>
                <a href="{{ route('admin.proyek.edit', $p->id) }}" class="btn btn-sm btn-outline">Edit</a>
                <form method="POST" action="{{ route('admin.proyek.destroy', $p->id) }}" style="display:inline" data-confirm="Hapus?">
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
    {{ $proyek->links() }}
</div>
@endsection
