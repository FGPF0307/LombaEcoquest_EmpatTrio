@extends('layouts.admin')
@section('title', 'Edit Fasilitas')
@section('content')
<div class="page-header">
    <h1>Edit Fasilitas</h1>
    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.fasilitas.update', $fasilitas->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nama Fasilitas</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $fasilitas->nama) }}" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                @foreach(['pendidikan','kesehatan','ibadah','olahraga','pemerintahan','umum','lainnya'] as $k)
                <option value="{{ $k }}" @selected(old('kategori', $fasilitas->kategori)==$k)>{{ ucfirst($k) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Jenis</label>
            <input type="text" name="jenis" class="form-control" value="{{ old('jenis', $fasilitas->jenis) }}" placeholder="cth: Sekolah Dasar, Puskesmas, Masjid">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $fasilitas->alamat) }}">
        </div>
        <div class="form-group">
            <label>Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
        </div>
        <div class="form-group">
            <label>Tambah Foto</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
