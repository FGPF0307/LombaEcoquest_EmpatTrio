@extends('layouts.app')
@section('title', $berita->judul)
@section('content')
<section class="section">
    <div class="container" style="max-width:860px">
        <div class="card-meta">
            <a href="{{ route('berita.index') }}">← Semua Berita</a>
            &bull; {{ tgl_id($berita->created_at) }} &bull; {{ $berita->kategori }}
        </div>
        <h1 style="margin:1rem 0">{{ $berita->judul }}</h1>

        @if($berita->media->first())
        <img src="{{ Storage::url($berita->media->first()->path) }}" alt="{{ $berita->judul }}"
             style="width:100%;max-height:460px;object-fit:cover;border-radius:var(--radius);margin-bottom:2rem">
        @endif

        <div style="line-height:1.9;font-size:1rem">{!! $berita->isi !!}</div>

        @if($berita->media->count() > 1)
        <div class="galeri-grid" style="margin-top:2rem">
            @foreach($berita->media->slice(1) as $m)
            <img src="{{ Storage::url($m->path) }}" alt="">
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection
