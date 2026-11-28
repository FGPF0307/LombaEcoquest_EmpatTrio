@extends('layouts.app')
@section('title', 'Visi & Misi')
@section('content')
<section class="section">
    <div class="container" style="max-width:800px">
        <div class="section-title"><h2>Visi &amp; Misi</h2></div>
        <div class="admin-card" style="border-top:4px solid var(--gold);margin-bottom:1.5rem">
            <h3 style="color:var(--gold);margin-bottom:.8rem">Visi</h3>
            <p>{{ ($profil ?? $desa)->visi ?? '-' }}</p>
        </div>
        <div class="admin-card" style="border-top:4px solid var(--g7)">
            <h3 style="color:var(--g7);margin-bottom:.8rem">Misi</h3>
            <div style="white-space:pre-line">{{ ($profil ?? $desa)->misi ?? '-' }}</div>
        </div>
    </div>
</section>
@endsection
