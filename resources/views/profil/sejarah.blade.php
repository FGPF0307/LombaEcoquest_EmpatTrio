@extends('layouts.app')
@section('title', 'Sejarah Desa')
@section('content')
<section class="section">
    <div class="container" style="max-width:800px">
        <div class="section-title"><h2>Sejarah Desa</h2></div>
        <div class="admin-card">
            <div style="line-height:1.9">{!! $profil->sejarah ?? '<p>Belum ada data sejarah.</p>' !!}</div>
        </div>
    </div>
</section>
@endsection
