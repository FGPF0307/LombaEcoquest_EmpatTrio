@extends('layouts.admin')
@section('title', 'APBDes')
@section('content')
<div class="page-header">
    <h1>APBDes</h1>
    <a href="{{ route('admin.apbdes.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

<div class="admin-card">
    <table>
        <thead>
            <tr>
                <th>Tahun</th>
                <th>Keterangan</th>
                <th>Total Anggaran</th>
                <th>Total Realisasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($apbdes as $a)
            @php
                $totalAnggaran = $a->rincian ? $a->rincian->sum('anggaran') : 0;
                $totalRealisasi = $a->rincian ? $a->rincian->sum('realisasi') : 0;
            @endphp
            <tr>
                <td>{{ $a->tahun }}</td>
                <td>{{ $a->keterangan ?: '-' }}</td>
                <td>Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('admin.apbdes.edit', $a->id) }}" class="btn btn-sm btn-outline">Edit</a>
                    <form method="POST" action="{{ route('admin.apbdes.destroy', $a->id) }}" style="display:inline" data-confirm="Hapus data APBDes tahun {{ $a->tahun }}?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center">Belum ada data</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection