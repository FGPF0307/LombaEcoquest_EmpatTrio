@extends('layouts.admin')
@section('title', 'Detail Pesan')
@section('content')
<div class="page-header">
    <h1>Detail Pesan</h1>
    <a href="{{ route('admin.pesan.index') }}" class="btn btn-outline">Kembali</a>
</div>
<div class="admin-card">
    <table style="width:100%;margin-bottom:1.5rem">
        <tr><td style="width:120px;font-weight:600;padding:.5rem 0">Nama</td><td>{{ $pesan->nama }}</td></tr>
        <tr><td style="font-weight:600;padding:.5rem 0">Email</td><td>{{ $pesan->email }}</td></tr>
        <tr><td style="font-weight:600;padding:.5rem 0">Telp</td><td>{{ $pesan->telepon ?: '-' }}</td></tr>
        <tr><td style="font-weight:600;padding:.5rem 0">Subjek</td><td>{{ $pesan->subjek }}</td></tr>
        <tr><td style="font-weight:600;padding:.5rem 0">Tanggal</td><td>{{ tgl_id($pesan->created_at) }}</td></tr>
    </table>
    <div style="background:#f9f9f9;padding:1rem;border-radius:6px;border-left:3px solid var(--g7)">
        <strong>Pesan:</strong>
        <p style="margin:.5rem 0 0;white-space:pre-wrap">{{ $pesan->isi }}</p>
    </div>
    <div style="margin-top:1.5rem">
        <a href="mailto:{{ $pesan->email }}" class="btn btn-primary">Balas via Email</a>
    </div>
</div>
@endsection
