@extends('layouts.admin')
@section('title', 'Pesan Masuk')
@section('content')
<div class="page-header"><h1>Pesan Masuk</h1></div>
<div class="admin-card">
    <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Subjek</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($pesan as $p)
        <tr>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->email }}</td>
            <td>{{ Str::limit($p->subjek, 40) }}</td>
            <td>{{ tgl_id($p->created_at) }}</td>
            <td><a href="{{ route('admin.pesan.show', $p->id) }}" class="btn btn-sm btn-outline">Baca</a></td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center">Belum ada pesan</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $pesan->links() }}
</div>
@endsection
