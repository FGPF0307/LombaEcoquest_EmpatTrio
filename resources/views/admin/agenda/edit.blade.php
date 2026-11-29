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
        @include('admin.agenda._form')
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
