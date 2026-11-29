@extends('layouts.app')
@section('title', 'Berita')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Berita Desa</h2></div>
        <div class="grid-3">
            @forelse($berita as $b)
            <a href="{{ route('berita.show', $b->slug) }}" class="card">
                @if($b->media->first())
                <img class="card-img" src="{{ Storage::url($b->media->first()->path) }}" alt="{{ $b->judul }}">
                @else
                <div class="card-img" style="background:var(--g2);display:flex;align-items:center;justify-content:center;color:var(--g7);font-size:.9rem">Tanpa Foto</div>
                @endif
                <div class="card-body">
                    <div class="card-meta">{{ tgl_id($b->created_at) }} &bull; {{ $b->kategori }}</div>
                    <div class="card-title">{{ $b->judul }}</div>
                    <p class="card-text">{{ Str::limit(strip_tags($b->isi), 100) }}</p>
                </div>
            </a>
            @empty
            <p>Belum ada berita.</p>
            @endforelse
        </div>
        {{ $berita->links() }}
    </div>
</section>
@endsection
