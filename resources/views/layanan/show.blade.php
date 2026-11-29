@extends('layouts.app')
@section('title', $item->nama . ' — Layanan Desa')

@push('styles')
<style>
.lyd-wrap{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:1.75rem;align-items:start}
@media (max-width:900px){.lyd-wrap{grid-template-columns:minmax(0,1fr)}}
.lyd-back{display:inline-flex;align-items:center;gap:.35rem;font-size:.85rem;font-weight:600;color:var(--g7);margin-bottom:1.25rem}
.lyd-back:hover{text-decoration:underline}
.lyd-card{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:var(--sh);padding:1.4rem 1.5rem;margin-bottom:1.5rem}
.lyd-h{display:flex;align-items:center;gap:.6rem;font-size:1.05rem;font-weight:700;color:var(--g9);margin:0 0 1rem}
.lyd-h i{width:34px;height:34px;border-radius:10px;background:var(--g1);color:var(--g7);display:grid;place-items:center;flex:none;font-style:normal}
.lyd-h i .ic{width:18px;height:18px}
.lyd-desc{line-height:1.8;color:var(--g8);margin:0;overflow-wrap:anywhere}
.lyd-syarat{list-style:none;margin:0;padding:0;display:grid;gap:.6rem}
.lyd-syarat li{display:flex;gap:.6rem;align-items:flex-start;line-height:1.5;color:var(--g8);overflow-wrap:anywhere}
.lyd-syarat li::before{content:"";flex:none;width:20px;height:20px;margin-top:1px;border-radius:6px;background:var(--g7) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E") center/12px no-repeat}
.lyd-steps{list-style:none;margin:0;padding:0;counter-reset:step}
.lyd-steps li{position:relative;padding:0 0 1.1rem 2.75rem;line-height:1.5;color:var(--g8);counter-increment:step;overflow-wrap:anywhere}
.lyd-steps li::before{content:counter(step);position:absolute;left:0;top:-2px;width:28px;height:28px;border-radius:50%;background:var(--gold);color:var(--g9);font-weight:700;font-size:.85rem;display:grid;place-items:center}
.lyd-steps li:not(:last-child)::after{content:"";position:absolute;left:13px;top:28px;bottom:2px;width:2px;background:var(--g1)}
.lyd-steps li:last-child{padding-bottom:0}
.lyd-side{position:sticky;top:96px}
.lyd-info{display:grid;gap:.75rem;margin-bottom:1.25rem}
.lyd-info div{display:flex;gap:.75rem;align-items:center;background:#f6faf7;border:1px solid var(--line);border-radius:12px;padding:.8rem .9rem}
.lyd-info i{width:36px;height:36px;border-radius:10px;background:#fff;color:var(--g7);display:grid;place-items:center;flex:none;font-style:normal;border:1px solid var(--line)}
.lyd-info i .ic{width:18px;height:18px}
.lyd-info small{display:block;font-size:.72rem;color:var(--mut);text-transform:uppercase;letter-spacing:.05em;font-weight:600}
.lyd-info b{display:block;font-size:.95rem;color:var(--g9);overflow-wrap:anywhere}
.lyd-empty{color:var(--mut);font-style:italic;margin:0}
.lyd-form label{display:block;font-size:.85rem;font-weight:600;margin-bottom:.35rem;color:var(--g9)}
.lyd-form input,.lyd-form textarea{width:100%;padding:.65rem .9rem;border:1.5px solid #cfd8d3;border-radius:10px;font-size:.9rem;background:#fff;outline:none;box-sizing:border-box;font-family:inherit}
.lyd-form input:focus,.lyd-form textarea:focus{border-color:var(--g7)}
.lyd-form .row2{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
@media (max-width:600px){.lyd-form .row2{grid-template-columns:1fr}}
.lyd-form .fg{margin-bottom:1rem}
.lyd-form .req{color:var(--gold2)}
</style>
@endpush

@section('content')
<x-page-hero :title="$item->nama" sub="Informasi persyaratan, alur, waktu, dan biaya layanan" icon="file" crumb="Layanan Desa" />

@php
  $syarat   = \App\Models\Layanan::butir($item->syarat);
  $prosedur = \App\Models\Layanan::butir($item->prosedur);
@endphp

<section class="section">
  <div class="container">
    <a href="{{ route('pemerintahan') }}#layanan" class="lyd-back">← Semua Layanan Desa</a>

    @if(session('sukses'))
    <div style="background:#d1fae5;border:1px solid #6ee7b7;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;color:#065f46;font-size:.9rem">
      {{ session('sukses') }}
    </div>
    @endif

    <div class="lyd-wrap">
      <div>
        {{-- Deskripsi --}}
        <div class="lyd-card">
          <h2 class="lyd-h"><i><svg class="ic" viewBox="0 0 24 24">{!! config('icons.info','') !!}</svg></i>Tentang Layanan</h2>
          @if($item->deskripsi)
            <p class="lyd-desc">{!! nl2br(e($item->deskripsi)) !!}</p>
          @else
            <p class="lyd-empty">Belum ada deskripsi.</p>
          @endif
        </div>

        {{-- Syarat --}}
        <div class="lyd-card">
          <h2 class="lyd-h"><i><svg class="ic" viewBox="0 0 24 24">{!! config('icons.check','') !!}</svg></i>Persyaratan</h2>
          @if($syarat)
            <ul class="lyd-syarat">
              @foreach($syarat as $s)<li>{{ $s }}</li>@endforeach
            </ul>
          @else
            <p class="lyd-empty">Tidak ada persyaratan khusus.</p>
          @endif
        </div>

        {{-- Prosedur --}}
        <div class="lyd-card">
          <h2 class="lyd-h"><i><svg class="ic" viewBox="0 0 24 24">{!! config('icons.target','') !!}</svg></i>Prosedur / Alur</h2>
          @if($prosedur)
            <ol class="lyd-steps">
              @foreach($prosedur as $p)<li>{{ $p }}</li>@endforeach
            </ol>
          @else
            <p class="lyd-empty">Prosedur belum dicantumkan. Silakan hubungi Kantor Desa.</p>
          @endif
        </div>

        {{-- Form pengajuan --}}
        <div class="lyd-card" id="ajukan">
          <h2 class="lyd-h"><i><svg class="ic" viewBox="0 0 24 24">{!! config('icons.mail','') !!}</svg></i>Ajukan Layanan Ini</h2>

          @if($errors->any())
          <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:12px;padding:.9rem 1.1rem;margin-bottom:1rem;color:#991b1b;font-size:.85rem">
            <ul style="margin:0;padding-left:1.1rem">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
          </div>
          @endif

          <form method="POST" action="{{ route('layanan.ajukan', $item->slug) }}" class="lyd-form">
            @csrf
            <div class="row2">
              <div class="fg">
                <label>Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}" maxlength="100" required>
              </div>
              <div class="fg">
                <label>Nomor HP <span class="req">*</span></label>
                <input type="tel" name="no_hp" value="{{ old('no_hp') }}" maxlength="20" placeholder="08xxxxxxxx" required>
              </div>
            </div>
            <div class="row2">
              <div class="fg">
                <label>NIK</label>
                <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric">
              </div>
              <div class="fg">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
              </div>
            </div>
            <div class="fg">
              <label>Alamat</label>
              <input type="text" name="alamat" value="{{ old('alamat') }}">
            </div>
            <div class="fg">
              <label>Keterangan / Keperluan</label>
              <textarea name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
            </div>
            <button type="submit" class="btn">Kirim Pengajuan</button>
          </form>
        </div>
      </div>

      {{-- Ringkasan samping --}}
      <aside class="lyd-side">
        <div class="lyd-card">
          <div class="lyd-info">
            <div>
              <i><svg class="ic" viewBox="0 0 24 24">{!! config('icons.clock','') !!}</svg></i>
              <span><small>Waktu Penyelesaian</small><b>{{ $item->estimasi_waktu ?: 'Hubungi Kantor Desa' }}</b></span>
            </div>
            <div>
              <i><svg class="ic" viewBox="0 0 24 24">{!! config('icons.wallet','') !!}</svg></i>
              <span><small>Biaya</small><b>{{ $item->biaya ?: 'Gratis' }}</b></span>
            </div>
            <div>
              <i><svg class="ic" viewBox="0 0 24 24">{!! config('icons.file','') !!}</svg></i>
              <span><small>Persyaratan</small><b>{{ count($syarat) ? count($syarat) . ' dokumen' : '-' }}</b></span>
            </div>
          </div>
          <a href="#ajukan" class="btn btn-gold" style="width:100%;justify-content:center">Ajukan Sekarang</a>
        </div>
      </aside>
    </div>
  </div>
</section>
@endsection
