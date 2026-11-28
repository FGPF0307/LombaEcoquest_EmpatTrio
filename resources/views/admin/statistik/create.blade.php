@extends('layouts.admin')
@section('title', 'Tambah Statistik')
@section('content')
<div class="page-header">
    <h1>Tambah Data Statistik</h1>
    <a href="{{ route('admin.statistik.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.statistik.store') }}">
        @csrf
        <div class="form-group">
            <label>Label</label>
            <input type="text" name="label" class="form-control" value="{{ old('label') }}" required placeholder="cth: Jumlah Penduduk">
        </div>
        <div class="form-group">
            <label>Nilai</label>
            <input type="number" name="nilai" class="form-control" value="{{ old('nilai') }}" required>
        </div>
        <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control" value="{{ old('satuan') }}" placeholder="cth: jiwa, KK, Ha">
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
