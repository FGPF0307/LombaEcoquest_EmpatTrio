@extends('layouts.admin')
@section('title', 'Edit Proyek')
@section('content')
<div class="page-header">
    <h1>Edit Proyek Desa</h1>
    <a href="{{ route('admin.proyek.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.proyek.update', $proyek->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nama Proyek</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $proyek->nama) }}" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="form-control">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
        </div>
        <div class="form-group">
            <label>Anggaran (Rp)</label>
            <input type="number" name="anggaran" class="form-control" value="{{ old('anggaran', $proyek->anggaran) }}">
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" min="1900" max="2100" step="1" value="{{ old('tahun', $proyek->tahun) }}">
        </div>
        <div class="form-group">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', $proyek->tanggal_selesai?->format('Y-m-d')) }}">
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                @foreach(['perencanaan','berjalan','selesai'] as $s)
                <option value="{{ $s }}" @selected(old('status', $proyek->status)==$s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Tambah Foto</label>
            <input type="file" name="foto[]" class="form-control" multiple accept="image/*">
        </div>
        @if($proyek->media->count())
        <div class="form-group">
            <label>Foto Saat Ini</label>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                @foreach($proyek->media as $m)
                <img src="{{ Storage::url($m->path) }}" style="height:60px;border-radius:4px">
                @endforeach
            </div>
        </div>
        @endif
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
