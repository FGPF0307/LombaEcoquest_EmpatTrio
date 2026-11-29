@extends('layouts.admin')
@section('title', 'Tambah Perangkat')
@section('content')
<div class="page-header">
    <h1>Tambah Perangkat Desa</h1>
    <a href="{{ route('admin.perangkat.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.perangkat.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}" required>
        </div>
        <div class="form-group">
            <label>Urutan Tampil</label>
            <input type="number" name="urutan" class="form-control" value="{{ old('urutan', 1) }}">
        </div>
        <div class="form-group">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
