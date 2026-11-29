@extends('layouts.admin')
@section('title', 'Pengunjung')
@section('content')
<div class="page-header"><h1>Statistik Pengunjung</h1></div>
<div class="admin-card">
    <table>
        <thead><tr><th>IP</th><th>Halaman</th><th>Browser</th><th>Tanggal</th></tr></thead>
        <tbody>
        @forelse($pengunjung as $p)
        <tr>
            <td>{{ $p->ip }}</td>
            <td>{{ Str::limit($p->halaman, 50) }}</td>
            <td>{{ Str::limit($p->user_agent, 40) }}</td>
            <td>{{ tgl_id($p->created_at) }}</td>
        </tr>
        @empty
        <tr><td colspan="4" style="text-align:center">Belum ada data</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $pengunjung->links() }}
</div>
@endsection
