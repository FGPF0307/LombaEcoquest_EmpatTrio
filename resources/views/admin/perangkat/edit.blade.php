@extends('layouts.admin')
@section('title', 'Edit Perangkat')
@section('content')
<div class="page-header">
    <h1>Edit Perangkat Desa</h1>
    <a href="{{ route('admin.perangkat.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.perangkat.update', $perangkat->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $perangkat->nama) }}" required>
        </div>
        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $perangkat->jabatan) }}" required>
        </div>
        <div class="form-group">
            <label>Urutan Tampil</label>
            <input type="number" name="urutan" class="form-control" value="{{ old('urutan', $perangkat->urutan) }}">
        </div>
        <div class="form-group">
            <label>Ganti Foto</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
            @if($perangkat->foto)
            <img src="{{ Storage::url($perangkat->foto) }}" style="height:60px;margin-top:8px;border-radius:4px">
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
