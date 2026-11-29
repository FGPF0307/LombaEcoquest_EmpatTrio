@extends('layouts.admin')
@section('title', 'Tambah Statistik')
@section('content')
<div class="page-header">
    <h1>Tambah Data Statistik</h1>
    <a href="{{ route('admin.statistik.index') }}" class="btn btn-outline">Kembali</a>
</div>
@if($errors->any())
<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif
@php
  $matriks = ($grup['tipe'] ?? null) === 'matriks';
  $satuanAwal = $grup['satuan'] ?? '';
@endphp
<div class="admin-card">
    <form method="POST" action="{{ route('admin.statistik.store') }}">
        @csrf
        <div class="form-group">
            <label>Kategori</label>
            {{-- ganti kategori → muat ulang supaya isian nilai menyesuaikan (grup banyak kolom butuh nilai per kolom) --}}
            <select name="grup" class="form-control" required
                onchange="location.href='{{ route('admin.statistik.create') }}?grup=' + encodeURIComponent(this.value)">
                @unless($grupKey)<option value="" selected disabled>— Pilih kategori —</option>@endunless
                @foreach($tab as $tKey => $t)
                <optgroup label="{{ $t['judul'] }}">
                    @foreach($daftarGrup as $key => $g)
                    @continue(($g['tab'] ?? null) !== $tKey)
                    <option value="{{ $key }}" @selected(old('grup', $grupKey) === $key)>{{ $g['judul'] }}</option>
                    @endforeach
                </optgroup>
                @endforeach
            </select>
        </div>

        @if($grupKey)
        <div class="form-group">
            <label>Label {{ $matriks ? '(' . ($grup['header'] ?? 'baris') . ')' : '' }}</label>
            <input type="text" name="label" class="form-control" value="{{ old('label') }}" required maxlength="150" placeholder="cth: Kristen, 80+ tahun, Nelayan">
        </div>

        @if($matriks)
            @foreach($grup['kolom'] as $k => $judulKolom)
            <div class="form-group">
                <label>{{ $judulKolom }}</label>
                <input type="number" name="nilai[{{ $k }}]" class="form-control" value="{{ old('nilai.' . $k) }}" min="0" step="any" required>
            </div>
            @endforeach
        @else
            <div class="form-group">
                <label>Nilai</label>
                <input type="number" name="nilai[{{ \App\Support\StatistikGrup::kolomDefault($grupKey, $grup) }}]" class="form-control" value="{{ old('nilai.' . \App\Support\StatistikGrup::kolomDefault($grupKey, $grup)) }}" min="0" step="any" required>
            </div>
            <div class="form-group">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" value="{{ old('satuan', $satuanAwal) }}" maxlength="50" placeholder="cth: jiwa, KK, unit, Ha">
            </div>
        @endif

        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}" min="1900" max="2100" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        @else
        <p style="color:#6b7c74">Pilih kategori terlebih dahulu.</p>
        @endif
    </form>
</div>
@endsection
