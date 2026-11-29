@extends('layouts.app')
@section('title', 'Dokumen')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Dokumen Publik</h2></div>
        <div class="admin-card">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Unduh</th></tr></thead>
                    <tbody>
                    @forelse($dokumen as $d)
                    <tr>
                        <td>{{ $d->judul }}</td>
                        <td><span class="badge badge-green">{{ $d->kategori }}</span></td>
                        <td>{{ tgl_id($d->created_at) }}</td>
                        <td><a href="{{ Storage::url($d->path_file) }}" target="_blank" class="btn btn-sm btn-primary">Unduh</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:var(--gray)">Belum ada dokumen.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $dokumen->links() }}
        </div>
    </div>
</section>
@endsection
