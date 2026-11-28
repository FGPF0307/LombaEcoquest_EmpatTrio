@extends('layouts.admin')
@section('title', 'Tambah Admin User')
@section('content')
<div class="page-header">
    <h1>Tambah Admin User</h1>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card" style="max-width:480px">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Buat Akun</button>
    </form>
</div>
@endsection
