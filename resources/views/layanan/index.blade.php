@extends('layouts.app')
@section('title', 'Layanan Desa')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Layanan Desa</h2></div>
        <div class="grid-3">
            @forelse($layanan as $l)
            <a href="{{ route('layanan.show', $l->id) }}" class="card">
                <div class="card-body">
                    <div class="card-title">{{ $l->nama }}</div>
                    <p class="card-text">{{ Str::limit($l->deskripsi, 100) }}</p>
                    @if($l->syarat)<p class="card-meta" style="margin-top:.5rem">📋 Ada persyaratan</p>@endif
                </div>
            </a>
            @empty
            <p style="grid-column:1/-1;text-align:center;color:var(--gray)">Belum ada layanan tersedia.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
