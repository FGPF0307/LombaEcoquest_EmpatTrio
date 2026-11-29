@extends('layouts.admin')
@section('title', 'Admin Users')
@section('content')
<div class="page-header">
    <h1>Admin Users</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>
                <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-outline">Edit</a>
                @if($u->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" style="display:inline" data-confirm="Hapus user ini?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="3" style="text-align:center">Belum ada user</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
