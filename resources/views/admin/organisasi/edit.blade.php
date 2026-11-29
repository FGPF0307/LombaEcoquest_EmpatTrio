@extends('layouts.admin')
@section('title', 'Edit Organisasi')
@section('content')
<div class="page-header">
    <h1>Edit Organisasi</h1>
    <a href="{{ route('admin.organisasi.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.organisasi.update', $organisasi->id) }}">
        @csrf @method('PUT')
        @include('admin.organisasi._form')
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
