@extends('layouts.app')
@section('title', 'Perangkat Desa')
@section('content')
<section class="section">
    <div class="container">
        <div class="section-title"><h2>Perangkat Desa</h2></div>
        <div class="grid-3" style="margin-bottom:3rem">
            @foreach($aparat as $a)
            <div class="admin-card" style="text-align:center">
                @if($a->foto)<img src="{{ Storage::url($a->foto) }}" alt="{{ $a->nama }}"
                    style="width:80px;height:80px;border-radius:50%;object-fit:cover;margin:0 auto .8rem">@endif
                <h3 style="font-size:1rem">{{ $a->nama }}</h3>
                <div class="badge badge-green">{{ $a->jabatan }}</div>
                @if($a->nip)<p class="card-meta" style="margin-top:.4rem">NIP: {{ $a->nip }}</p>@endif
            </div>
            @endforeach
        </div>

        @if($rtrw->count())
        <h2 style="margin-bottom:1.5rem;color:var(--g7)">RT / RW</h2>
        <div class="admin-card">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>RT</th><th>RW</th><th>Ketua RT</th><th>Ketua RW</th></tr></thead>
                    <tbody>
                    @foreach($rtrw as $r)
                    <tr><td>{{ $r->rt }}</td><td>{{ $r->rw }}</td><td>{{ $r->ketua_rt ?? '-' }}</td><td>{{ $r->ketua_rw ?? '-' }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
