@extends('layouts.admin')
@section('title', 'Statistik')

@push('styles')
<style>
.st-grp{margin-bottom:1.5rem}
.st-head{display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;flex-wrap:wrap;margin-bottom:.9rem}
.st-head h2{font-size:1.1rem;margin:0;color:var(--g8)}
.st-head p{font-size:.8rem;color:#6b7c74;margin:.2rem 0 0}
.st-table{width:100%;border-collapse:collapse}
.st-table th{font-size:.78rem;text-align:left}
.st-table td{padding:.45rem .6rem;vertical-align:middle}
.st-table input{width:100%;padding:.45rem .6rem;border:1.5px solid var(--g2);border-radius:8px;font-size:.88rem;font-family:inherit;background:#fff}
.st-table input:focus{outline:none;border-color:var(--g5)}
.st-table input.changed{background:#fff8e6;border-color:var(--gold)}
.st-table input.num{text-align:right}
.st-table .c-nilai{width:150px}.st-table .c-sat{width:110px}.st-table .c-thn{width:100px}.st-table .c-aksi{width:90px;text-align:right}
.st-table tr.belum td:first-child input{font-style:italic;color:#6b7c74}
.st-total td{font-weight:700;color:var(--g8);background:var(--g1)}
.st-total .warn{font-weight:500;font-size:.78rem;color:#b45309;margin-left:.5rem}
.st-total .ok{font-weight:500;font-size:.78rem;color:var(--g5);margin-left:.5rem}
.st-bar{position:sticky;bottom:0;z-index:20;display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;background:#fff;border:1px solid var(--g2);border-radius:12px;padding:.8rem 1.1rem;margin-top:1rem;box-shadow:0 -6px 20px rgba(0,0,0,.08)}
.st-bar span{font-size:.85rem;color:#6b7c74}
.st-bar span b{color:#b45309}
@media (max-width:700px){.st-table .c-sat,.st-table .c-thn{width:80px}.st-table .c-nilai{width:110px}}
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Statistik Data Desa</h1>
</div>

@if($errors->any())
<div class="alert alert-error">
    <ul style="margin:0;padding-left:1.1rem">
        @foreach(collect($errors->all())->unique() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

{{-- Form hapus diletakkan di luar form utama (form tidak boleh bersarang) --}}
@foreach($grup as $g)
    @foreach($g['data'] as $s)
    <form id="hapus-{{ $s->id }}" method="POST" action="{{ route('admin.statistik.destroy', $s->id) }}" data-confirm="Hapus &quot;{{ $s->label }}&quot;?">
        @csrf @method('DELETE')
    </form>
    @endforeach
@endforeach

<form method="POST" action="{{ route('admin.statistik.simpan-semua') }}" id="form-statistik">
    @csrf @method('PUT')

    @foreach($grup as $g)
    <div class="admin-card st-grp" id="grup-{{ Str::slug(str_replace('|', '-', $g['key'])) }}">
        <div class="st-head">
            <div>
                <h2>{{ $g['judul'] }}</h2>
                @if($g['ket'])<p>{{ $g['ket'] }}</p>@endif
            </div>
            @isset(\App\Http\Controllers\Admin\StatistikController::GRUP[$g['key']])
            <a href="{{ route('admin.statistik.create', ['grup' => $g['key']]) }}" class="btn btn-sm btn-outline">+ Tambah Baris</a>
            @endisset
        </div>

        <div class="table-wrap">
        {{-- data-cek: total wajib = Total Penduduk (pekerjaan tidak, karena anak/pelajar tidak bekerja) --}}
        <table class="st-table" data-grafik="{{ $g['grafik'] ? 1 : 0 }}" data-cek="{{ $g['grafik'] && $g['key'] !== 'pekerjaan|pekerjaan' ? 1 : 0 }}">
            <thead>
                <tr>
                    <th>Label</th>
                    <th class="c-nilai">Nilai</th>
                    <th class="c-sat">Satuan</th>
                    <th class="c-thn">Tahun</th>
                    <th class="c-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($g['data'] as $s)
            @php $n = $s->nilai == floor($s->nilai) ? (int) $s->nilai : (float) $s->nilai; @endphp
            <tr class="{{ $s->label === 'Belum Mengisi' ? 'belum' : '' }}">
                <td><input type="text" name="data[{{ $s->id }}][label]" value="{{ old("data.{$s->id}.label", $s->label) }}" maxlength="150" required></td>
                <td class="c-nilai"><input type="number" class="num nilai" name="data[{{ $s->id }}][nilai]" value="{{ old("data.{$s->id}.nilai", $n) }}" min="0" step="any" required></td>
                <td class="c-sat"><input type="text" name="data[{{ $s->id }}][satuan]" value="{{ old("data.{$s->id}.satuan", $s->satuan) }}" maxlength="50"></td>
                <td class="c-thn"><input type="number" name="data[{{ $s->id }}][tahun]" value="{{ old("data.{$s->id}.tahun", $s->tahun) }}" min="1900" max="2100" required></td>
                <td class="c-aksi"><button type="submit" form="hapus-{{ $s->id }}" class="btn btn-sm btn-danger">Hapus</button></td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#6b7c74">Belum ada data.</td></tr>
            @endforelse
            </tbody>
            @if($g['grafik'] && $g['data']->count())
            <tfoot>
                <tr class="st-total">
                    <td>Total</td>
                    <td class="c-nilai" style="text-align:right"><span class="sum">{{ angka($g['data']->sum('nilai')) }}</span></td>
                    <td colspan="3"><span class="cek"></span></td>
                </tr>
            </tfoot>
            @endif
        </table>
        </div>
    </div>
    @endforeach

    <div class="st-bar">
        <span id="st-info">Ubah angka langsung di tabel, lalu klik <b>Simpan Semua</b>.</span>
        <button type="submit" class="btn btn-primary">Simpan Semua Perubahan</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
(() => {
  // Total Penduduk dibaca langsung dari isiannya (ikut berubah kalau diedit)
  const inpTotal = [...document.querySelectorAll('#grup-kependudukan-umum input[name$="[label]"]')]
    .find(i => i.value.trim() === 'Total Penduduk')?.closest('tr').querySelector('input.nilai');
  const getTotal = () => inpTotal ? (parseFloat(inpTotal.value) || 0) : {{ (float) $totalPenduduk }};
  const form = document.getElementById('form-statistik');
  const info = document.getElementById('st-info');
  const fmt = n => Number(n).toLocaleString('id-ID', { maximumFractionDigits: 2 });

  // Hitung ulang total tiap tabel grafik & bandingkan dengan Total Penduduk
  function hitung(table) {
    const sumEl = table.querySelector('.sum');
    if (!sumEl) return;
    const sum = [...table.querySelectorAll('input.nilai')].reduce((a, i) => a + (parseFloat(i.value) || 0), 0);
    sumEl.textContent = fmt(sum);
    const cek = table.querySelector('.cek');
    const totalPenduduk = getTotal();
    if (!totalPenduduk || !cek || table.dataset.cek !== '1') return;
    const sat = (table.querySelector('input[name$="[satuan]"]')?.value || '').toLowerCase();
    if (sat !== 'jiwa') { cek.textContent = ''; return; }
    if (sum === totalPenduduk) { cek.className = 'cek ok'; cek.textContent = '✓ sama dengan Total Penduduk'; }
    else { cek.className = 'cek warn'; cek.textContent = '⚠ beda ' + fmt(Math.abs(sum - totalPenduduk)) + ' dari Total Penduduk (' + fmt(totalPenduduk) + ')'; }
  }

  // Tandai isian yang diubah
  form.querySelectorAll('input:not([type=hidden])').forEach(inp => {
    inp.dataset.awal = inp.value;
    inp.addEventListener('input', () => {
      inp.classList.toggle('changed', inp.value !== inp.dataset.awal);
      const n = form.querySelectorAll('input.changed').length;
      info.innerHTML = n ? '<b>' + n + ' isian diubah</b> — belum disimpan.' : 'Ubah angka langsung di tabel, lalu klik <b>Simpan Semua</b>.';
      if (inp.classList.contains('nilai')) hitung(inp.closest('table'));
      // Total Penduduk berubah → cek ulang semua tabel
      if (inp.closest('#grup-kependudukan-umum')) {
        document.querySelectorAll('table[data-grafik="1"]').forEach(hitung);
      }
    });
  });
  document.querySelectorAll('table[data-grafik="1"]').forEach(hitung);

  // Ingatkan kalau keluar halaman sebelum menyimpan
  let submitting = false;
  form.addEventListener('submit', () => { submitting = true; });
  window.addEventListener('beforeunload', e => {
    if (!submitting && form.querySelector('input.changed')) { e.preventDefault(); e.returnValue = ''; }
  });
})();
</script>
@endpush
