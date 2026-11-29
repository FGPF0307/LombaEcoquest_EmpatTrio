@extends('layouts.app')
@section('title', 'Galeri')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Galeri Desa</h2></div>
        @if($galeri->count())
        <x-galeri-grid :items="$galeri" />
        <div style="margin-top:1.5rem">{{ $galeri->links() }}</div>
        @else
        <p style="text-align:center;color:var(--gray)">Belum ada foto galeri.</p>
        @endif
    </div>
</section>
@endsection
