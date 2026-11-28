@extends('layouts.admin')
@section('title', 'Tambah UMKM')
@section('content')
<div class="page-header">
    <h1>Tambah UMKM</h1>
    <a href="{{ route('admin.umkm.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.umkm.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Nama Usaha</label>
            <input type="text" name="nama_usaha" class="form-control" value="{{ old('nama_usaha') }}" required>
        </div>
        <div class="form-group">
            <label>Pemilik</label>
            <input type="text" name="pemilik" class="form-control" value="{{ old('pemilik') }}">
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                <option value="kuliner">Kuliner</option>
                <option value="kerajinan">Kerajinan</option>
                <option value="pertanian">Pertanian</option>
                <option value="perdagangan">Perdagangan</option>
                <option value="jasa">Jasa</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="form-group">
            <label>No. Telp / WA</label>
            <input type="text" name="no_wa" class="form-control" value="{{ old('no_wa') }}">
        </div>
        <div class="form-group">
            <label>Foto Produk</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
