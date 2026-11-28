@extends('layouts.app')
@section('title', 'Galeri')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Galeri Desa</h2></div>
        @if($galeri->count())
        <div class="galeri-grid">
            @foreach($galeri as $g)
            <img src="{{ Storage::url($g->path) }}" alt="{{ $g->keterangan ?? '' }}">
            @endforeach
        </div>
        {{ $galeri->links() }}
        @else
        <p style="text-align:center;color:var(--gray)">Belum ada foto galeri.</p>
        @endif
    </div>
</section>
@endsection
