@extends('layouts.app')
@section('title', 'Galeri')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Galeri Desa</h2></div>

        <x-galeri-kolase />

        @if($galeri->count())
        <h3 class="galeri-sub">Dokumentasi Kegiatan</h3>
        <x-galeri-grid :items="$galeri" />
        <div style="margin-top:1.5rem">{{ $galeri->links() }}</div>
        @endif
    </div>
</section>
@endsection
