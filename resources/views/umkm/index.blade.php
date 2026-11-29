@extends('layouts.app')
@section('title', 'UMKM Desa')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>UMKM Desa</h2></div>
        <div class="grid-3">
            @forelse($umkm as $u)
            <a href="{{ route('umkm.show', $u->slug) }}" class="card reveal" style="text-decoration:none;color:inherit">
                @if($u->media->first())
                <img class="card-img" src="{{ Storage::url($u->media->first()->path) }}" alt="{{ $u->nama }}" loading="lazy">
                @else
                <div class="card-img" style="background:var(--g1);display:grid;place-items:center">
                  <svg class="ic" viewBox="0 0 24 24" style="width:40px;height:40px;color:var(--g5)">{!! config('icons.bag','') !!}</svg>
                </div>
                @endif
                <div class="card-body">
                    <span class="badge badge-green">{{ $u->kategori }}</span>
                    <div class="card-title" style="margin-top:.5rem">{{ $u->nama }}</div>
                    <p class="card-text">{{ Str::limit($u->deskripsi, 80) }}</p>
                    @if($u->pemilik)<p class="card-meta">{{ $u->pemilik }}</p>@endif
                </div>
            </a>
            @empty
            <p style="grid-column:1/-1;text-align:center;color:var(--mut)">Belum ada data UMKM.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
