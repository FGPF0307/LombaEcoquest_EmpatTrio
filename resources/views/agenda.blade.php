@extends('layouts.app')
@section('title', 'Agenda')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Agenda Desa</h2></div>
        <div class="grid-2">
            @forelse($agenda as $a)
            <div class="admin-card" style="border-left:4px solid var(--gold)">
                <div class="badge badge-gold">{{ tgl_id($a->tanggal_mulai) }}</div>
                <h3 style="margin:.6rem 0 .3rem">{{ $a->judul }}</h3>
                @if($a->lokasi)<p class="card-meta">📍 {{ $a->lokasi }}</p>@endif
                @if($a->penyelenggara)<p class="card-meta">👤 {{ $a->penyelenggara }}</p>@endif
                @if($a->deskripsi)<p class="card-text">{{ $a->deskripsi }}</p>@endif
            </div>
            @empty
            <p class="card-text">Belum ada agenda.</p>
            @endforelse
        </div>
        {{ $agenda->links() }}
    </div>
</section>
@endsection
