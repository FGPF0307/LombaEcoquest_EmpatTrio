@extends('layouts.app')
@section('title', $umkm->nama)
@section('content')
<section class="section">
    <div class="container" style="max-width:860px">
        <a href="{{ route('umkm.index') }}" class="card-meta">← Semua UMKM</a>
        <h1 style="margin:1rem 0">{{ $umkm->nama }}</h1>
        <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-bottom:1.5rem">
            <span class="badge badge-green">{{ $umkm->kategori }}</span>
            @if($umkm->pemilik)<span class="badge badge-gray">👤 {{ $umkm->pemilik }}</span>@endif
            @if($umkm->telp)<span class="badge badge-gray">📞 {{ $umkm->telp }}</span>@endif
        </div>
        @if($umkm->media->first())
        <img src="{{ Storage::url($umkm->media->first()->path) }}" style="width:100%;border-radius:var(--radius);margin-bottom:1.5rem" alt="">
        @endif
        <div style="line-height:1.8;margin-bottom:2rem">{!! nl2br(e($umkm->deskripsi)) !!}</div>
        @if($umkm->alamat)<p><strong>Alamat:</strong> {{ $umkm->alamat }}</p>@endif
        @if($umkm->media->count() > 1)
        <h3 style="margin:2rem 0 1rem;color:var(--g7)">Foto Produk</h3>
        <div class="galeri-grid">
            @foreach($umkm->media->skip(1) as $m)
            <img src="{{ Storage::url($m->path) }}" alt="">
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection
