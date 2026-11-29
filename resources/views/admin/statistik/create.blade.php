@extends('layouts.admin')
@section('title', 'Tambah Statistik')
@section('content')
<div class="page-header">
    <h1>Tambah Data Statistik</h1>
    <a href="{{ route('admin.statistik.index') }}" class="btn btn-outline">Kembali</a>
</div>
@if($errors->any())
<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif
<div class="admin-card">
    <form method="POST" action="{{ route('admin.statistik.store') }}">
        @csrf
        <div class="form-group">
            <label>Kategori</label>
            <select name="grup" class="form-control" required>
                @foreach($daftarGrup as $key => $g)
                <option value="{{ $key }}" @selected(old('grup', $grupKey) === $key)>{{ $g['judul'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Label</label>
            <input type="text" name="label" class="form-control" value="{{ old('label') }}" required maxlength="150" placeholder="cth: Kristen, 80+ tahun, Nelayan">
        </div>
        <div class="form-group">
            <label>Nilai</label>
            <input type="number" name="nilai" class="form-control" value="{{ old('nilai') }}" min="0" step="any" required>
        </div>
        <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control" value="{{ old('satuan', ($grup['kolom'] ?? '') === 'jumlah' ? 'jiwa' : '') }}" maxlength="50" placeholder="cth: jiwa, KK, Ha">
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}" min="1900" max="2100" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
