@extends('layouts.admin')
@section('title', 'Pengaduan')
@section('content')
<div class="page-header"><h1>Pengaduan Masyarakat</h1></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="admin-card">
    <table>
        <thead><tr><th>Tiket</th><th>Nama</th><th>Subjek</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($pengaduan as $p)
        <tr>
            <td style="font-size:.8rem;font-family:monospace">{{ $p->kode_tiket }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ Str::limit($p->subjek, 35) }}</td>
            <td><span class="badge badge-{{ $p->status == 'selesai' ? 'green' : 'gold' }}">{{ ucfirst($p->status) }}</span></td>
            <td>{{ tgl_id($p->created_at) }}</td>
            <td><a href="{{ route('admin.pengaduan.show', $p->id) }}" class="btn btn-sm btn-outline">Detail</a></td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $pengaduan->links() }}
</div>
@endsection
