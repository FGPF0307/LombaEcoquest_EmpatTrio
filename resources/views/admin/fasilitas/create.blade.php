@extends('layouts.admin')
@section('title', 'Tambah Fasilitas')
@section('content')
<div class="page-header">
    <h1>Tambah Fasilitas</h1>
    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.fasilitas.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Nama Fasilitas</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                <option value="pendidikan">Pendidikan</option>
                <option value="kesehatan">Kesehatan</option>
                <option value="ibadah">Ibadah</option>
                <option value="olahraga">Olahraga</option>
                <option value="pemerintahan">Pemerintahan</option>
                <option value="umum">Umum</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>
        <div class="form-group">
            <label>Jenis</label>
            <input type="text" name="jenis" class="form-control" value="{{ old('jenis') }}" placeholder="cth: Sekolah Dasar, Puskesmas, Masjid">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}">
        </div>
        <div class="form-group">
            <label>Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="form-group">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
