@extends('layouts.app')
@section('title', 'Layanan Desa')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Layanan Desa</h2></div>
        @if($layanan->count())
        <x-layanan-grid :items="$layanan" />
        @else
        <p style="text-align:center;color:var(--gray)">Belum ada layanan tersedia.</p>
        @endif
    </div>
</section>
@endsection
