@extends('layouts.admin')
@section('title', 'Tambah Layanan')
@section('content')
<div class="page-header">
    <h1>Tambah Layanan</h1>
    <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.layanan.store') }}">
        @csrf
        <div class="form-group">
            <label>Nama Layanan</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>
        <div class="form-group">
            <label>Syarat (pisahkan dengan baris baru)</label>
            <textarea name="syarat" rows="5" class="form-control">{{ old('syarat') }}</textarea>
        </div>
        <div class="form-group">
            <label>Prosedur (pisahkan dengan baris baru)</label>
            <textarea name="prosedur" rows="5" class="form-control">{{ old('prosedur') }}</textarea>
        </div>
        <div class="form-group">
            <label>Waktu Penyelesaian</label>
            <input type="text" name="waktu" class="form-control" value="{{ old('waktu') }}" placeholder="cth: 3 hari kerja">
        </div>
        <div class="form-group">
            <label>Biaya</label>
            <input type="text" name="biaya" class="form-control" value="{{ old('biaya') }}" placeholder="Kosongkan jika gratis">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
