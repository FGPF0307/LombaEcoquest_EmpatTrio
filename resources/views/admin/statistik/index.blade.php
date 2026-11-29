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
.st-jump{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.25rem}
.st-jump a{padding:.4rem .9rem;border-radius:999px;background:#fff;border:1px solid var(--g2);color:var(--g8);font-size:.82rem;font-weight:600;text-decoration:none}
.st-jump a:hover{background:var(--g1)}
.st-tab{font-size:1.25rem;color:var(--g8);margin:2rem 0 1rem;padding-left:.7rem;border-left:4px solid var(--gold);scroll-margin-top:80px}
.st-grp{scroll-margin-top:80px}
.st-table .c-kol{width:170px}
.st-kol{display:inline-block;font-size:.78rem;font-weight:600;color:var(--g7);background:var(--g1);border-radius:6px;padding:.2rem .5rem}
.st-lbl{font-weight:600;color:var(--g8);font-size:.88rem;white-space:nowrap}
.st-table tr.st-baru td{border-top:2px solid var(--g2)}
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

    @php
      $ketTipe = ['ringkasan' => 'Kotak ringkasan (tidak masuk grafik)', 'grafik' => 'Grafik + tabel', 'tabel' => 'Tabel saja (tanpa grafik & persen)', 'matriks' => 'Tabel banyak kolom + grafik'];
      $grupPerTab = $grup->groupBy(fn ($g) => $g['tab'] ?? '');
    @endphp

    {{-- Lompat cepat ke tab --}}
    <div class="st-jump">
        @foreach($tab as $tKey => $t)
            @if($grupPerTab->has($tKey))<a href="#tab-{{ $tKey ?: 'lainnya' }}">{{ $t['judul'] }}</a>@endif
        @endforeach
    </div>

    @foreach($tab as $tKey => $t)
    @continue(! $grupPerTab->has($tKey))
    <h2 class="st-tab" id="tab-{{ $tKey ?: 'lainnya' }}">{{ $tKey ? 'Tab ' . $t['judul'] : 'Lainnya (belum terdaftar di config)' }}</h2>

    @foreach($grupPerTab[$tKey] as $g)
    @php
      $matriks = $g['tipe'] === 'matriks';
      $grafik  = $g['tipe'] === 'grafik';
      // Grup lampiran (mis. Fasilitas Ibadah) ditampilkan di dalam kartu grup induknya
      $induk   = $grup->first(fn ($x) => ($x['lampiran'] ?? null) === $g['key']);
    @endphp
    <div class="admin-card st-grp" id="grup-{{ $g['id'] }}">
        <div class="st-head">
            <div>
                <h2>{{ $g['judul'] }}</h2>
                <p>
                    {{ $ketTipe[$g['tipe']] ?? '' }}@if($induk) · tampil di dalam kartu {{ $induk['judul'] }}@endif
                    @if(!empty($g['ket'])) — {{ $g['ket'] }}@endif
                </p>
            </div>
            @if(empty($g['tidak_terdaftar']))
            <a href="{{ route('admin.statistik.create', ['grup' => $g['key']]) }}" class="btn btn-sm btn-outline">+ Tambah Baris</a>
            @endif
        </div>

        <div class="table-wrap">
        <table class="st-table" data-grafik="{{ $grafik ? 1 : 0 }}" data-cek="{{ !empty($g['cek_total']) ? 1 : 0 }}">
            <thead>
                <tr>
                    <th>Label</th>
                    @if($matriks)<th class="c-kol">Kolom</th>@endif
                    <th class="c-nilai">Nilai</th>
                    <th class="c-sat">Satuan</th>
                    <th class="c-thn">Tahun</th>
                    <th class="c-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($g['data'] as $s)
            @php $n = $s->nilai == floor($s->nilai) ? (int) $s->nilai : (float) $s->nilai; @endphp
            <tr class="{{ $s->label === 'Belum Mengisi' ? 'belum' : '' }} {{ $matriks && !$loop->first && $g['data'][$loop->index - 1]->label !== $s->label ? 'st-baru' : '' }}">
                <td>
                    @if($matriks)
                        {{-- label baris matriks dipakai bersama semua kolomnya, jadi tidak diedit per sel --}}
                        <input type="hidden" name="data[{{ $s->id }}][label]" value="{{ $s->label }}">
                        @if($loop->first || $g['data'][$loop->index - 1]->label !== $s->label)<span class="st-lbl">{{ $s->label }}</span>@endif
                    @else
                        <input type="text" name="data[{{ $s->id }}][label]" value="{{ old("data.{$s->id}.label", $s->label) }}" maxlength="150" required>
                    @endif
                </td>
                @if($matriks)<td class="c-kol"><span class="st-kol">{{ $g['kolom'][$s->kolom] ?? $s->kolom }}</span></td>@endif
                <td class="c-nilai"><input type="number" class="num nilai" name="data[{{ $s->id }}][nilai]" value="{{ old("data.{$s->id}.nilai", $n) }}" min="0" step="any" required></td>
                <td class="c-sat"><input type="text" name="data[{{ $s->id }}][satuan]" value="{{ old("data.{$s->id}.satuan", $s->satuan) }}" maxlength="50"></td>
                <td class="c-thn"><input type="number" name="data[{{ $s->id }}][tahun]" value="{{ old("data.{$s->id}.tahun", $s->tahun) }}" min="1900" max="2100" required></td>
                <td class="c-aksi">
                    @unless($matriks)<button type="submit" form="hapus-{{ $s->id }}" class="btn btn-sm btn-danger">Hapus</button>@endunless
                </td>
            </tr>
            @empty
            <tr><td colspan="{{ $matriks ? 6 : 5 }}" style="text-align:center;color:#6b7c74">Belum ada data.</td></tr>
            @endforelse
            </tbody>
            @if($grafik && $g['data']->count())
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
  const inpTotal = [...document.querySelectorAll('#grup-kependudukan_umum input[name$="[label]"]')]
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
      if (inp.closest('#grup-kependudukan_umum')) {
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
