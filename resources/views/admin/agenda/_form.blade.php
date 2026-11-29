{{-- Form agenda bersama untuk Tambah & Edit. Variabel: $agenda --}}
@php
  $rutin = (bool) old('is_rutin', $agenda->is_rutin ? '1' : '0');
  $tgl   = fn ($f) => old($f, $agenda->$f?->format('Y-m-d'));
@endphp

@if($errors->any())
<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
@endif

<div class="form-group">
    <label>Jenis Kegiatan</label>
    <div class="ag-jenis">
        <label><input type="radio" name="is_rutin" value="0" @checked(!$rutin)> Agenda biasa <small>(sekali, ada tanggalnya)</small></label>
        <label><input type="radio" name="is_rutin" value="1" @checked($rutin)> Kegiatan rutin <small>(berulang, mis. tiap minggu)</small></label>
    </div>
</div>
<div class="form-group">
    <label>Judul Kegiatan</label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $agenda->judul) }}" maxlength="200" required>
</div>
<div class="form-group">
    <label>Penyelenggara <small style="color:#6b7c74">(opsional)</small></label>
    <input type="text" name="penyelenggara" class="form-control" value="{{ old('penyelenggara', $agenda->penyelenggara) }}" maxlength="150" placeholder="cth: PKK, Karang Taruna, Pemerintah Desa">
</div>

<div class="form-group ag-rutin">
    <label>Jadwal Rutin</label>
    <input type="text" name="pola_rutin" class="form-control" value="{{ old('pola_rutin', $agenda->pola_rutin) }}" maxlength="100" placeholder="cth: Setiap tanggal 10, Setiap Minggu, Rabu minggu pertama">
</div>
<div class="ag-biasa" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:0 1rem">
    <div class="form-group">
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tgl('tanggal_mulai') }}">
    </div>
    <div class="form-group">
        <label>Tanggal Selesai <small style="color:#6b7c74">(opsional, untuk acara lebih dari sehari)</small></label>
        <input type="date" name="tanggal_selesai" class="form-control" value="{{ $tgl('tanggal_selesai') }}">
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:0 1rem">
    <div class="form-group">
        <label>Waktu</label>
        <input type="time" name="waktu" class="form-control" value="{{ old('waktu', $agenda->waktu ? substr($agenda->waktu, 0, 5) : '') }}">
    </div>
    <div class="form-group">
        <label>Lokasi</label>
        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $agenda->lokasi) }}" maxlength="200">
    </div>
</div>
<div class="form-group">
    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
</div>

<style>
.ag-jenis{display:flex;flex-wrap:wrap;gap:.6rem}
.ag-jenis label{display:inline-flex!important;align-items:center;gap:.5rem;width:auto!important;margin:0!important;font-weight:600;cursor:pointer;border:1.5px solid var(--g2);border-radius:10px;padding:.55rem .9rem;background:#fff}
.ag-jenis label:has(input:checked){border-color:var(--g7);background:var(--g1)}
.ag-jenis input[type=radio]{width:auto!important;height:auto;margin:0;flex:none;accent-color:var(--g7)}
.ag-jenis small{color:#6b7c74;font-weight:400;font-size:.78rem}
</style>
<script>
// Tampilkan isian sesuai jenis: agenda biasa → tanggal, kegiatan rutin → jadwal rutin
(() => {
  const radios = document.querySelectorAll('input[name="is_rutin"]');
  const atur = () => {
    const rutin = document.querySelector('input[name="is_rutin"]:checked')?.value === '1';
    document.querySelector('.ag-rutin').style.display = rutin ? '' : 'none';
    document.querySelector('.ag-biasa').style.display = rutin ? 'none' : 'grid';
    document.querySelector('[name="pola_rutin"]').required = rutin;
    document.querySelector('[name="tanggal_mulai"]').required = !rutin;
  };
  radios.forEach(r => r.addEventListener('change', atur));
  atur();
})();
</script>
