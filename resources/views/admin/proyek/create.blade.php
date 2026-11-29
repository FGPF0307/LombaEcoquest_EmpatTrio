@extends('layouts.admin')
@section('title', 'Tambah Proyek')
@section('content')
<div class="page-header">
    <h1>Tambah Proyek Desa</h1>
    <a href="{{ route('admin.proyek.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.proyek.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Nama Proyek</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="form-group">
            <label>Anggaran (Rp)</label>
            <input type="number" name="anggaran" class="form-control" value="{{ old('anggaran') }}">
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" min="1900" max="2100" step="1" value="{{ old('tahun', date('Y')) }}">
        </div>
        <div class="form-group">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai') }}">
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="perencanaan">Perencanaan</option>
                <option value="berjalan">Berjalan</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
        <div class="form-group">
            <label>Foto Proyek</label>
            <input type="file" name="foto[]" class="form-control" multiple accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
