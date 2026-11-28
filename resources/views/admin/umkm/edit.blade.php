@extends('layouts.admin')
@section('title', 'Edit UMKM')
@section('content')
<div class="page-header">
    <h1>Edit UMKM</h1>
    <a href="{{ route('admin.umkm.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.umkm.update', $umkm->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nama Usaha</label>
            <input type="text" name="nama_usaha" class="form-control" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" required>
        </div>
        <div class="form-group">
            <label>Pemilik</label>
            <input type="text" name="pemilik" class="form-control" value="{{ old('pemilik', $umkm->pemilik) }}">
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                @foreach(['kuliner','kerajinan','pertanian','perdagangan','jasa','lainnya'] as $k)
                <option value="{{ $k }}" @selected(old('kategori', $umkm->kategori)==$k)>{{ ucfirst($k) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
        </div>
        <div class="form-group">
            <label>No. Telp / WA</label>
            <input type="text" name="no_wa" class="form-control" value="{{ old('no_wa', $umkm->no_wa) }}">
        </div>
        <div class="form-group">
            <label>Tambah Foto</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
