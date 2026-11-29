@extends('layouts.admin')
@section('title', 'Edit Layanan')
@section('content')
<div class="page-header">
    <h1>Edit Layanan</h1>
    <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.layanan.update', $layanan->id) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nama Layanan</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $layanan->nama) }}" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
        </div>
        <div class="form-group">
            <label>Syarat</label>
            <textarea name="syarat" rows="5" class="form-control">{{ old('syarat', $layanan->syarat) }}</textarea>
        </div>
        <div class="form-group">
            <label>Prosedur</label>
            <textarea name="prosedur" rows="5" class="form-control">{{ old('prosedur', $layanan->prosedur) }}</textarea>
        </div>
        <div class="form-group">
            <label>Waktu Penyelesaian</label>
            <input type="text" name="waktu" class="form-control" value="{{ old('waktu', $layanan->waktu) }}">
        </div>
        <div class="form-group">
            <label>Biaya</label>
            <input type="text" name="biaya" class="form-control" value="{{ old('biaya', $layanan->biaya) }}">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
