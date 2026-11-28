@extends('layouts.admin')
@section('title', 'Profil Desa')
@section('content')
<div class="page-header"><h1>Edit Profil Desa</h1></div>

@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<div class="admin-card">
    <form method="POST" action="{{ route('admin.profil.update') }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Desa</label>
            <input type="text" name="nama_desa" class="form-control" value="{{ old('nama_desa', $profil->nama_desa ?? '') }}" required>
        </div>
        <div class="form-group">
    <label>Kecamatan</label>
    <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan', $profil->kecamatan ?? '') }}">
    </div>
        <div class="form-group">
            <label>Kabupaten</label>
            <input type="text" name="kabupaten" class="form-control" value="{{ old('kabupaten', $profil->kabupaten ?? '') }}">
        </div>
        <div class="form-group">
            <label>Provinsi</label>
            <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi', $profil->provinsi ?? '') }}">
        </div>
        <div class="form-group">
            <label>Kode Pos</label>
            <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos', $profil->kode_pos ?? '') }}">
        </div>
        <div class="form-group">
            <label>Alamat Kantor</label>
            <textarea name="alamat_kantor" rows="3" class="form-control">{{ old('alamat_kantor', $profil->alamat_kantor ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $profil->telepon ?? '') }}">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $profil->email ?? '') }}">
        </div>
        <div class="form-group">
            <label>Website</label>
            <input type="url" name="website" class="form-control" value="{{ old('website', $profil->website ?? '') }}">
        </div>
        <div class="form-group">
            <label>Visi</label>
            <textarea name="visi" rows="4" class="form-control">{{ old('visi', $profil->visi ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label>Misi</label>
            <textarea name="misi" rows="6" class="form-control">{{ old('misi', $profil->misi ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label>Sejarah</label>
            <textarea name="sejarah" rows="8" class="form-control">{{ old('sejarah', $profil->sejarah ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label>Luas Wilayah (km²)</label>
            <input type="number" step="any" name="luas_wilayah" class="form-control" value="{{ old('luas_wilayah', $profil->luas_wilayah ?? '') }}">
        </div>
        <div class="form-group">
            <label>Tahun Berdiri</label>
            <input type="number" name="tahun_berdiri" class="form-control" value="{{ old('tahun_berdiri', $profil->tahun_berdiri ?? '') }}">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection