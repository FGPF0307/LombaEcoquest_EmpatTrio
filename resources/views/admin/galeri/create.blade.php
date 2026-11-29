@extends('layouts.admin')
@section('title', 'Upload Galeri')
@section('content')
<div class="page-header">
    <h1>Upload Foto Galeri</h1>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Judul / Keterangan</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
        </div>
        <div class="form-group">
            <label>Foto (bisa pilih lebih dari 1)</label>
            <input type="file" name="foto[]" class="form-control" multiple accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>
@endsection
