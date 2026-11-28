@extends('layouts.admin')
@section('title', 'Edit Potensi')
@section('content')
<div class="page-header">
    <h1>Edit Potensi Desa</h1>
    <a href="{{ route('admin.potensi.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.potensi.update', $potensi->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $potensi->nama) }}" required>
        </div>
        <div class="form-group">
            <label>Tipe</label>
            <select name="tipe" class="form-control">
                @foreach(['wisata','budaya'] as $t)
                <option value="{{ $t }}" @selected(old('tipe', $potensi->tipe)==$t)>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="form-control">{{ old('deskripsi', $potensi->deskripsi) }}</textarea>
        </div>
        <div class="form-group">
            <label>Tambah Foto</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
