@extends('layouts.admin')
@section('title', 'Edit Berita')
@section('content')
<div class="page-header">
    <h1>Edit Berita</h1>
    <a href="{{ route('admin.berita.index') }}" class="btn btn-outline">← Kembali</a>
</div>
<div class="admin-card">
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('admin.berita.update', $berita->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul) }}" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="">— Pilih Kategori —</option>
                @foreach(['pengumuman'=>'Pengumuman','pemerintahan'=>'Pemerintahan','pembangunan'=>'Pembangunan','sosial'=>'Sosial & Kemasyarakatan','ekonomi'=>'Ekonomi','kesehatan'=>'Kesehatan','pendidikan'=>'Pendidikan','budaya'=>'Budaya & Pariwisata','lingkungan'=>'Lingkungan','kegiatan'=>'Kegiatan Desa','lainnya'=>'Lainnya'] as $v=>$l)
                <option value="{{ $v }}" @selected(old('kategori',$berita->kategori)==$v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="draft" {{ old('status',$berita->status)=='draft'?'selected':'' }}>Draft</option>
                <option value="terbit" {{ old('status',$berita->status)=='terbit'?'selected':'' }}>Terbit</option>
            </select>
        </div>
        <div class="form-group">
            <label>Tanggal Terbit</label>
            <input type="datetime-local" name="published_at" class="form-control"
                value="{{ old('published_at', $berita->published_at?->format('Y-m-d\TH:i')) }}">
        </div>
        <div class="form-group">
            <label>Isi Berita</label>
            <textarea name="isi" rows="10" class="form-control" required>{{ old('isi', $berita->isi) }}</textarea>
        </div>
        @if($berita->thumbnail)
        <div class="form-group">
            <label>Thumbnail Saat Ini</label>
            <img src="{{ Storage::url($berita->thumbnail->path) }}" style="height:80px;border-radius:4px;display:block">
        </div>
        @endif
        <div class="form-group">
            <label>Ganti Thumbnail</label>
            <input type="file" name="thumbnail" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
