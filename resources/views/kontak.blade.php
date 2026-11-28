@extends('layouts.app')
@section('title', 'Kontak')
@section('content')
<section class="section">
    <div class="container" style="max-width:700px">
        <div class="section-title"><h2>Hubungi Kami</h2></div>

        @if(session('sukses'))<div class="alert alert-sukses">{{ session('sukses') }}</div>@endif

        <div class="admin-card">
            <form method="POST" action="{{ route('kontak.store') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group"><label>Nama</label><input name="nama" value="{{ old('nama') }}" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
                </div>
                <div class="form-group"><label>No. Telepon (opsional)</label><input type="tel" name="telepon" value="{{ old('telepon') }}" maxlength="20"></div>
                <div class="form-group"><label>Subjek</label><input name="subjek" value="{{ old('subjek') }}" required></div>
                <div class="form-group"><label>Pesan</label><textarea name="isi" rows="5" required>{{ old('isi') }}</textarea></div>
                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
            </form>
        </div>

        <div class="admin-card" style="margin-top:1.5rem">
            <p>📍 {{ config('desa.alamat', '') }}</p>
            <p>📞 {{ config('desa.telepon', '-') }}</p>
            <p>✉️ {{ config('desa.email', '-') }}</p>
        </div>
    </div>
</section>
@endsection
