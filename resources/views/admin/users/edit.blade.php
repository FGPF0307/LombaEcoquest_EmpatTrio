@extends('layouts.admin')
@section('title', 'Edit Admin User')
@section('content')
<div class="page-header">
    <h1>Edit Admin User</h1>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card" style="max-width:480px">
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="form-group">
            <label>Password Baru (kosongkan jika tidak diganti)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
