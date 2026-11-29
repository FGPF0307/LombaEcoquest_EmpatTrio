@extends('layouts.admin')
@section('title', 'Banner')
@section('content')
<div class="page-header">
    <h1>Banner / Slider</h1>
    <a href="{{ route('admin.banner.create') }}" class="btn btn-primary">+ Tambah</a>
</div>


<div class="admin-card">
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Urutan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($banner as $b)
            <tr>
                <td>{{ $b->judul }}</td>
                <td>{{ $b->urutan }}</td>
                <td>
                    <span class="badge badge-{{ $b->is_aktif ? 'green' : 'gray' }}">
                        {{ $b->is_aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.banner.edit', $b->id) }}" class="btn btn-sm btn-outline">Edit</a>
                    <form method="POST" action="{{ route('admin.banner.destroy', $b->id) }}" style="display:inline" data-confirm="Hapus banner ini?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align:center">Belum ada data</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection