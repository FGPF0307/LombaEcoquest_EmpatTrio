@extends('layouts.admin')
@section('title', 'Tambah Banner')
@section('content')
<div class="page-header">
    <h1>Tambah Banner</h1>
    <a href="{{ route('admin.banner.index') }}" class="btn btn-outline">Kembali</a>
</div>

@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<div class="admin-card">
    <form method="POST" action="{{ route('admin.banner.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul') }}" required>
        </div>
        <div class="form-group">
            <label for="subjudul">Subjudul</label>
            <input type="text" id="subjudul" name="subjudul" class="form-control" value="{{ old('subjudul') }}">
        </div>
        <div class="form-group">
            <label for="url_tujuan">URL Tujuan</label>
            <input type="url" id="url_tujuan" name="url_tujuan" class="form-control" value="{{ old('url_tujuan') }}" placeholder="https://...">
        </div>
        <div class="form-group">
            <label for="gambar">Foto Banner</label>
            <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*" required>
        </div>
        <div class="form-group">
            <label for="urutan">Urutan</label>
            <input type="number" id="urutan" name="urutan" class="form-control" value="{{ old('urutan', 1) }}">
        </div>
        <div class="form-group">
            <label>
                <input type="hidden" name="is_aktif" value="0">
                <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', true))> Aktif
            </label>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection