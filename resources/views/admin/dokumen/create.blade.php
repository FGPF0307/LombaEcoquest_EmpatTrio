@extends('layouts.admin')
@section('title', 'Tambah Dokumen')
@section('content')
<div class="page-header">
    <h1>Tambah Dokumen</h1>
    <a href="{{ route('admin.dokumen.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.dokumen.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Judul Dokumen</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                <option value="peraturan">Peraturan Desa</option>
                <option value="laporan">Laporan</option>
                <option value="sk">Surat Keputusan</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}">
        </div>
        <div class="form-group">
            <label>File (PDF/DOC)</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>
@endsection
