{{-- Form organisasi bersama untuk Tambah & Edit. Variabel: $organisasi, $jenis --}}
@if($errors->any())
<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif

<div style="display:grid;grid-template-columns:2fr 1fr;gap:0 1rem">
    <div class="form-group">
        <label>Nama Organisasi</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $organisasi->nama) }}" maxlength="200" required placeholder="cth: Pemberdayaan Kesejahteraan Keluarga">
    </div>
    <div class="form-group">
        <label>Singkatan <small style="color:#6b7c74">(opsional)</small></label>
        <input type="text" name="singkatan" class="form-control" value="{{ old('singkatan', $organisasi->singkatan) }}" maxlength="30" placeholder="cth: PKK">
    </div>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:0 1rem">
    <div class="form-group">
        <label>Jenis</label>
        <select name="jenis" class="form-control" required>
            @foreach($jenis as $k => $v)
            <option value="{{ $k }}" @selected(old('jenis', $organisasi->jenis ?? 'kemasyarakatan') === $k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Ketua</label>
        <input type="text" name="ketua" class="form-control" value="{{ old('ketua', $organisasi->ketua) }}" maxlength="150">
    </div>
    <div class="form-group">
        <label>Jumlah Anggota</label>
        <input type="number" name="jumlah_anggota" class="form-control" value="{{ old('jumlah_anggota', $organisasi->jumlah_anggota) }}" min="0" max="100000" step="1">
    </div>
</div>
<div class="form-group">
    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="3" class="form-control" maxlength="2000">{{ old('deskripsi', $organisasi->deskripsi) }}</textarea>
</div>
<div class="form-group">
    <label>Kegiatan Rutin Organisasi <small style="color:#6b7c74">(ringkas)</small></label>
    <input type="text" name="kegiatan_rutin" class="form-control" value="{{ old('kegiatan_rutin', $organisasi->kegiatan_rutin) }}" maxlength="200" placeholder="cth: Pertemuan rutin setiap Rabu minggu pertama">
</div>
<div class="form-group" style="max-width:200px">
    <label>Urutan Tampil <small style="color:#6b7c74">(opsional)</small></label>
    <input type="number" name="urutan" class="form-control" value="{{ old('urutan', $organisasi->urutan) }}" min="0" max="9999">
</div>
