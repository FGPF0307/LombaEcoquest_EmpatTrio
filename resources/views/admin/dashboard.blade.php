@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="page-header"><h1>Dashboard</h1></div>

<div class="grid-4" style="margin-bottom:2rem">
    <div class="stat-card">
        <div class="stat-number">{{ $counts['berita'] }}</div>
        <div class="stat-label">Berita</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $counts['pengaduan'] }}</div>
        <div class="stat-label">Pengaduan</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $counts['pesan'] }}</div>
        <div class="stat-label">Pesan Masuk</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $counts['pengunjung'] }}</div>
        <div class="stat-label">Pengunjung Hari Ini</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
    <div class="admin-card">
        <h3 style="margin-bottom:1rem">Pengaduan Terbaru</h3>
        @foreach($pengaduan_terbaru as $p)
        <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #eee">
            <span>{{ Str::limit($p->judul, 40) }}</span>
            <span class="badge badge-{{ $p->status == 'selesai' ? 'green' : 'gold' }}">{{ $p->status }}</span>
        </div>
        @endforeach
        <a href="{{ route('admin.pengaduan.index') }}" class="card-meta" style="display:block;margin-top:.8rem">Lihat semua →</a>
    </div>
    <div class="admin-card">
        <h3 style="margin-bottom:1rem">Pesan Terbaru</h3>
        @foreach($pesan_terbaru as $p)
        <div style="padding:.5rem 0;border-bottom:1px solid #eee">
            <div style="font-weight:600">{{ $p->nama }}</div>
            <div class="card-meta">{{ Str::limit($p->subjek, 50) }}</div>
        </div>
        @endforeach
        <a href="{{ route('admin.pesan.index') }}" class="card-meta" style="display:block;margin-top:.8rem">Lihat semua →</a>
    </div>
</div>
@endsection
