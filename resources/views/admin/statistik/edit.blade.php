@extends('layouts.admin')
@section('title', 'Edit Statistik')
@section('content')
<div class="page-header">
    <h1>Edit Data Statistik</h1>
    <a href="{{ route('admin.statistik.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.statistik.update', $statistik->id) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Label</label>
            <input type="text" name="label" class="form-control" value="{{ old('label', $statistik->label) }}" required>
        </div>
        <div class="form-group">
            <label>Nilai</label>
            <input type="number" name="nilai" class="form-control" value="{{ old('nilai', $statistik->nilai) }}" required>
        </div>
        <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" class="form-control" value="{{ old('satuan', $statistik->satuan) }}">
        </div>
        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $statistik->tahun) }}">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
