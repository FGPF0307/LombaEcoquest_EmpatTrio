@extends('layouts.app')
@section('title', 'Pengaduan')
@section('content')
<section class="section">
    <div class="container" style="max-width:760px">
        <div class="section-title"><h2>Pengaduan Masyarakat</h2></div>
        <div class="admin-card">
            <h3 style="margin-bottom:1.5rem">Buat Pengaduan Baru</h3>
            @if(session('sukses'))
            <div class="alert alert-sukses">{{ session('sukses') }}</div>
            @endif
            @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Nama Pelapor</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                </div>
                <div class="form-group">
                    <label>No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control" required>
                        <option value="">Pilih kategori...</option>
                        <option value="infrastruktur" {{ old('kategori')=='infrastruktur'?'selected':'' }}>Infrastruktur</option>
                        <option value="pelayanan" {{ old('kategori')=='pelayanan'?'selected':'' }}>Pelayanan Publik</option>
                        <option value="lingkungan" {{ old('kategori')=='lingkungan'?'selected':'' }}>Lingkungan</option>
                        <option value="keamanan" {{ old('kategori')=='keamanan'?'selected':'' }}>Keamanan</option>
                        <option value="lainnya" {{ old('kategori')=='lainnya'?'selected':'' }}>Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Judul Pengaduan</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                </div>
                <div class="form-group">
                    <label>Isi Pengaduan</label>
                    <textarea name="isi" rows="5" class="form-control" required>{{ old('isi') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Lampiran (opsional)</label>
                    <input type="file" name="lampiran" class="form-control" accept="image/*,.pdf">
                </div>
                <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
            </form>
        </div>
        <div style="margin-top:2rem;text-align:center">
            <a href="{{ route('pengaduan.cek') }}" class="btn btn-outline">Cek Status Pengaduan</a>
        </div>
    </div>
</section>
@endsection
