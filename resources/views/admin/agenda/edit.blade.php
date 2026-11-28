@extends('layouts.admin')
@section('title', 'Edit Agenda')
@section('content')
<div class="page-header">
    <h1>Edit Agenda</h1>
    <a href="{{ route('admin.agenda.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.agenda.update', $agenda->id) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Judul Acara</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $agenda->judul) }}" required>
        </div>
        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $agenda->tanggal) }}" required>
        </div>
        <div class="form-group">
            <label>Waktu</label>
            <input type="time" name="waktu" class="form-control" value="{{ old('waktu', $agenda->waktu) }}">
        </div>
        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $agenda->lokasi) }}">
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="form-control">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
