@extends('layouts.app')
@section('title', 'Batas Wilayah')
@section('content')
<section class="section">
    <div class="container" style="max-width:700px">
        <div class="section-title"><h2>Batas Wilayah</h2></div>
        <div class="admin-card">
            <table>
                <thead><tr><th>Arah</th><th>Berbatasan Dengan</th></tr></thead>
                <tbody>
                @forelse($batas as $b)
                <tr><td>{{ ucfirst($b->arah) }}</td><td>{{ $b->berbatasan_dengan }}</td></tr>
                @empty
                <tr><td colspan="2" style="text-align:center;color:var(--gray)">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
