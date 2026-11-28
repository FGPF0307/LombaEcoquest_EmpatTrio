@extends('layouts.admin')
@section('title', 'Galeri')
@section('content')
<div class="page-header">
    <h1>Galeri</h1>
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">+ Upload Foto</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <div class="galeri-grid" style="margin-bottom:1.5rem">
        @forelse($galeri as $g)
        <div style="position:relative">
            <img src="{{ Storage::url($g->path) }}" alt="{{ $g->keterangan }}">
            <form method="POST" action="{{ route('admin.galeri.destroy', $g->id) }}" data-confirm="Hapus foto ini?" style="position:absolute;top:4px;right:4px">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">×</button>
            </form>
        </div>
        @empty
        <p>Belum ada foto.</p>
        @endforelse
    </div>
    {{ $galeri->links() }}
</div>
@endsection
