@extends('layouts.admin')
@section('title', 'Edit Dokumen')
@section('content')
<div class="page-header">
    <h1>Edit Dokumen</h1>
    <a href="{{ route('admin.dokumen.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.dokumen.update', $dokumen->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Judul Dokumen</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $dokumen->judul) }}" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                @foreach(['peraturan'=>'Peraturan Desa','laporan'=>'Laporan','sk'=>'Surat Keputusan','lainnya'=>'Lainnya'] as $v=>$l)
                <option value="{{ $v }}" @selected(old('kategori', $dokumen->kategori)==$v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $dokumen->tahun) }}">
        </div>
        <div class="form-group">
            <label>Ganti File (kosongkan jika tidak diganti)</label>
            <input type="file" name="file" class="form-control">
            @if($dokumen->file)
            <small>File saat ini: {{ basename($dokumen->file) }}</small>
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
