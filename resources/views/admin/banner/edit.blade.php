@extends('layouts.admin')
@section('title', 'Edit Banner')
@section('content')
<div class="page-header">
    <h1>Edit Banner</h1>
    <a href="{{ route('admin.banner.index') }}" class="btn btn-outline">Kembali</a>
</div>

@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<div class="admin-card">
    <form method="POST" action="{{ route('admin.banner.update', $banner->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul', $banner->judul) }}" required>
        </div>
        <div class="form-group">
            <label for="subjudul">Subjudul</label>
            <input type="text" id="subjudul" name="subjudul" class="form-control" value="{{ old('subjudul', $banner->subjudul) }}">
        </div>
        <div class="form-group">
            <label for="url_tujuan">URL Tujuan</label>
            <input type="url" id="url_tujuan" name="url_tujuan" class="form-control" value="{{ old('url_tujuan', $banner->url_tujuan) }}" placeholder="https://...">
        </div>
        <div class="form-group">
            <label for="gambar">Ganti Foto (kosongkan jika tidak diganti)</label>
            <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
            @if($banner->path_gambar)
                <img src="{{ Storage::url($banner->path_gambar) }}" alt="{{ $banner->judul }}" style="height:60px;margin-top:8px">
            @endif
        </div>
        <div class="form-group">
            <label for="urutan">Urutan</label>
            <input type="number" id="urutan" name="urutan" class="form-control" value="{{ old('urutan', $banner->urutan) }}">
        </div>
        <div class="form-group">
            <label>
                <input type="hidden" name="is_aktif" value="0">
                <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $banner->is_aktif))> Aktif
            </label>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection