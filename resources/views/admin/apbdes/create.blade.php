@extends('layouts.admin')
@section('title', 'Tambah APBDes')
@section('content')
<div class="page-header">
    <h1>Tambah Data APBDes</h1>
    <a href="{{ route('admin.apbdes.index') }}" class="btn btn-outline">Kembali</a>
</div>

@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<div class="admin-card">
    <form method="POST" action="{{ route('admin.apbdes.store') }}">
        @csrf

        <div class="form-group">
            <label for="tahun">Tahun</label>
            <input type="number" id="tahun" name="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}" required>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="2" class="form-control">{{ old('keterangan') }}</textarea>
        </div>

        <h3>Rincian Pertama</h3>
        <div class="form-group">
            <label>Jenis</label>
            <select name="rincian[0][jenis]" class="form-control" required>
                <option value="pendapatan">Pendapatan</option>
                <option value="belanja">Belanja</option>
            </select>
        </div>
        <div class="form-group">
            <label>Uraian</label>
            <input type="text" name="rincian[0][uraian]" class="form-control" value="{{ old('rincian.0.uraian') }}" required>
        </div>
        <div class="form-group">
            <label>Anggaran (Rp)</label>
            <input type="number" name="rincian[0][anggaran]" class="form-control" value="{{ old('rincian.0.anggaran') }}" min="0" required>
        </div>
        <div class="form-group">
            <label>Realisasi (Rp)</label>
            <input type="number" name="rincian[0][realisasi]" class="form-control" value="{{ old('rincian.0.realisasi', 0) }}" min="0">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection