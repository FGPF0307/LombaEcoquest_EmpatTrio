@extends('layouts.admin')
@section('title', 'Edit APBDes')
@section('content')
<div class="page-header">
    <h1>Edit Data APBDes ({{ $apbdes->tahun }})</h1>
    <a href="{{ route('admin.apbdes.index') }}" class="btn btn-outline">Kembali</a>
</div>

@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<div class="admin-card">
    <form method="POST" action="{{ route('admin.apbdes.update', $apbdes->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Tahun</label>
            <input type="number" class="form-control" value="{{ $apbdes->tahun }}" disabled>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="2" class="form-control">{{ old('keterangan', $apbdes->keterangan) }}</textarea>
        </div>

        <h3>Rincian Anggaran</h3>
        @php
            $rincianList = $apbdes->rincian->count()
                ? $apbdes->rincian
                : collect([(object) ['jenis' => 'pendapatan', 'uraian' => '', 'anggaran' => 0, 'realisasi' => 0]]);
        @endphp

        @foreach($rincianList as $i => $r)
            <div class="form-group">
                <label>Jenis (#{{ $i + 1 }})</label>
                <select name="rincian[{{ $i }}][jenis]" class="form-control" required>
                    <option value="pendapatan" @selected(old("rincian.$i.jenis", $r->jenis) === 'pendapatan')>Pendapatan</option>
                    <option value="belanja" @selected(old("rincian.$i.jenis", $r->jenis) === 'belanja')>Belanja</option>
                </select>
            </div>
            <div class="form-group">
                <label>Uraian</label>
                <input type="text" name="rincian[{{ $i }}][uraian]" class="form-control" value="{{ old("rincian.$i.uraian", $r->uraian) }}" required>
            </div>
            <div class="form-group">
                <label>Anggaran (Rp)</label>
                <input type="number" name="rincian[{{ $i }}][anggaran]" class="form-control" value="{{ old("rincian.$i.anggaran", $r->anggaran) }}" min="0" required>
            </div>
            <div class="form-group">
                <label>Realisasi (Rp)</label>
                <input type="number" name="rincian[{{ $i }}][realisasi]" class="form-control" value="{{ old("rincian.$i.realisasi", $r->realisasi) }}" min="0">
            </div>
            <hr>
        @endforeach

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection