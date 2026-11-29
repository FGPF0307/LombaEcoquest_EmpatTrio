@extends('layouts.app')
@section('title', 'UMKM Desa')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>UMKM Desa</h2></div>
        <div class="grid-3">
            @forelse($umkm as $u)
            <a href="{{ route('umkm.show', $u->slug) }}" class="card reveal" style="text-decoration:none;color:inherit">
                <x-thumb folder="umkm" :slug="$u->slug" :db="$u->media->first() ? Storage::url($u->media->first()->path) : null" icon="bag" :alt="$u->nama" />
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
