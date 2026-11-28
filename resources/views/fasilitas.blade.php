@extends('layouts.app')
@section('title', 'Fasilitas Desa')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Fasilitas Desa</h2><p>Sarana dan prasarana yang tersedia</p></div>
        <div class="grid-3">
            @foreach($fasilitas as $f)
            <div class="card">
                @if($f->media->first())
                <img class="card-img" src="{{ Storage::url($f->media->first()->path) }}" alt="{{ $f->nama }}">
                @endif
                <div class="card-body">
                    <div class="card-title">{{ $f->nama }}</div>
                    <div class="badge badge-green">{{ $f->kategori }}</div>
                    <p class="card-text" style="margin-top:.5rem">{{ Str::limit($f->deskripsi, 100) }}</p>
                    @if($f->lokasi)<p class="card-meta">📍 {{ $f->lokasi }}</p>@endif
                </div>
            </div>
            @endforeach
        </div>
        {{ $fasilitas->links() }}
    </div>
</section>
@endsection
