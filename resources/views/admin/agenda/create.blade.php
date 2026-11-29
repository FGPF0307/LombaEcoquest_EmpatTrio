@extends('layouts.admin')
@section('title', 'Tambah Agenda')
@section('content')
<div class="page-header">
    <h1>Tambah Agenda</h1>
    <a href="{{ route('admin.agenda.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <form method="POST" action="{{ route('admin.agenda.store') }}">
        @csrf
        @include('admin.agenda._form')
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
