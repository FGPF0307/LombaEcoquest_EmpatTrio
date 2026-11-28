@extends('layouts.app')
@section('title', $item->nama)
@section('content')
<section class="section">
    <div class="container" style="max-width:860px">
        <a href="{{ route('layanan.index') }}" class="card-meta">← Semua Layanan</a>
        <h1 style="margin:1rem 0">{{ $item->nama }}</h1>
        <div style="line-height:1.8;margin-bottom:2rem">{{ $item->deskripsi }}</div>

        @if($item->syarat)
        <div class="admin-card" style="border-left:4px solid var(--g7);margin-bottom:1.5rem">
            <h3 style="color:var(--g7);margin-bottom:1rem">Persyaratan</h3>
            <div>{!! nl2br(e($item->syarat)) !!}</div>
        </div>
        @endif

        @if($item->prosedur)
        <div class="admin-card" style="border-left:4px solid var(--gold);margin-bottom:1.5rem">
            <h3 style="color:var(--gold);margin-bottom:1rem">Prosedur / Alur</h3>
            <div>{!! nl2br(e($item->prosedur)) !!}</div>
        </div>
        @endif

        @if($item->waktu || $item->biaya)
        <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2rem">
            @if($item->waktu)
            <div class="stat-card" style="flex:1;min-width:140px">
                <div class="stat-number" style="font-size:1.5rem">⏱</div>
                <div class="stat-label">{{ $item->waktu }}</div>
            </div>
            @endif
            @if($item->biaya)
            <div class="stat-card" style="flex:1;min-width:140px">
                <div class="stat-number" style="font-size:1.5rem">💰</div>
                <div class="stat-label">{{ $item->biaya }}</div>
            </div>
            @endif
        </div>
        @endif

        <a href="{{ route('layanan.ajukan', $item->slug) }}" class="btn btn-primary">Ajukan Layanan Ini</a>
    </div>
</section>
@endsection
