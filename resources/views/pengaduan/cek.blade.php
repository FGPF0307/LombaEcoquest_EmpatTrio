@extends('layouts.app')
@section('title', 'Cek Pengaduan')
@section('content')
<section class="section">
    <div class="container" style="max-width:600px">
        <div class="section-title"><h2>Cek Status Pengaduan</h2></div>
        <div class="admin-card">
            <form method="POST" action="{{ route('pengaduan.cek.post') }}">
                @csrf
                <div class="form-group">
                    <label>Nomor Tiket</label>
                    <input type="text" name="kode_tiket"
                        placeholder="ADU-YYMMDD-XXXX" required>
                </div>
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
            @if(isset($p))
            <hr style="margin:1.5rem 0">
            <div class="admin-card" style="background:var(--cream)">
                <p><strong>Tiket:</strong> {{ $p->kode_tiket }}</p>
                <p><strong>Judul:</strong> {{ $p->judul }}</p>
                <p><strong>Tanggal:</strong> {{ tgl_id($p->created_at) }}</p>
                <p><strong>Status:</strong>
                    <span class="badge badge-{{ $p->status == 'selesai' ? 'green' : 'gold' }}">{{ ucfirst($p->status) }}</span>
                </p>
                @if($p->tanggapan->count())
                <h4 style="margin-top:1rem">Tanggapan Desa:</h4>
                @foreach($p->tanggapan as $t)
                <div style="background:#fff;padding:.8rem;border-radius:var(--radius);margin-top:.5rem">
                    <p>{{ $t->isi }}</p>
                    <p class="card-meta">{{ tgl_id($t->created_at) }}</p>
                </div>
                @endforeach
                @endif
            </div>
            @elseif(isset($p) && !$p)
            <div class="alert alert-error" style="margin-top:1rem">Tiket tidak ditemukan.</div>
            @endif
        </div>
    </div>
</section>
@endsection
