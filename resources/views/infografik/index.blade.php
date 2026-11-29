@extends('layouts.app')
@section('title', 'Infografis — ' . ($desa->nama_desa ?? 'Desa'))

@push('styles')
<style>
.info-card{background:#fff;border-radius:16px;border:1px solid var(--line);box-shadow:var(--sh);overflow:hidden;margin-bottom:2rem}
.info-card-head{padding:1rem 1.5rem;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem}
.info-card-title{display:flex;align-items:center;gap:.5rem;font-size:.95rem;font-weight:600;color:var(--g9)}
.chart-toggle{display:flex;gap:.4rem}
.chart-toggle button{padding:.35rem .85rem;border-radius:8px;border:1px solid var(--line);background:#fff;font-size:.8rem;font-weight:500;cursor:pointer;color:var(--g6);transition:.18s}
.chart-toggle button.active{background:var(--g7);color:#fff;border-color:var(--g7)}
.chart-wrap{padding:1.25rem 1.5rem;min-height:260px;display:flex;align-items:center;justify-content:center}
.pie-wrap{display:flex;align-items:center;gap:2rem;flex-wrap:wrap;width:100%}
.pie-legend{flex:1;min-width:160px}
.legend-item{display:flex;align-items:center;gap:.5rem;font-size:.82rem;padding:.2rem 0;color:var(--g8)}
.legend-dot{width:11px;height:11px;border-radius:3px;flex:none}
.bar-chart-wrap{width:100%;display:flex;flex-direction:column;gap:.6rem}
.bc-row{display:grid;grid-template-columns:140px 1fr 70px;align-items:center;gap:.75rem;font-size:.83rem}
.bc-label{color:var(--g8);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.bc-bar-bg{height:20px;background:var(--g1);border-radius:6px;overflow:hidden}
.bc-bar-fill{height:100%;background:var(--g7);border-radius:6px;transition:width .5s ease}
.bc-val{text-align:right;font-weight:600;color:var(--g7);font-size:.82rem}

/* Tabel data */
.stat-table-wrap{overflow-x:auto}
.stat-table{width:100%;border-collapse:collapse;font-size:.85rem;border:1px solid var(--g3)}
.stat-table th{background:var(--g7);color:#fff;padding:.7rem 1rem;font-weight:700;text-align:left;white-space:nowrap;border:1px solid rgba(255,255,255,.2)}
.stat-table th.num{text-align:right}
.stat-table td{padding:.65rem 1rem;border:1px solid var(--g2);color:var(--g8)}
.stat-table td.num{text-align:right;font-weight:600;color:var(--g7)}
.stat-table td.pct{text-align:right;color:var(--mut);font-size:.8rem}
.stat-table tbody tr:hover{background:var(--g0)}
.stat-table tfoot tr td{background:var(--g1);font-weight:700;color:var(--g9);border-top:2px solid var(--g4);border:1px solid var(--g3)}
.info-title-row{margin-bottom:2rem}
.kep-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:2rem}
.kep-summary-item{background:#fff;border:1px solid var(--line);border-left:4px solid var(--g7);border-radius:14px;padding:1rem 1.25rem;box-shadow:var(--sh)}
.kep-summary-label{font-size:.78rem;font-weight:600;color:var(--mut);text-transform:uppercase;letter-spacing:.05em}
.kep-summary-val{font-size:1.6rem;font-weight:700;color:var(--g7);margin-top:.2rem}
.kep-summary-val span{font-size:.85rem;font-weight:500;color:var(--mut)}
.info-category-label{color:var(--g7);font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em}
.info-h2{margin:4px 0 0;font-size:1.5rem}
</style>
@endpush

@section('content')

<x-page-hero title="Infografis Desa" sub="Data statistik kependudukan, kesehatan, pertanian, ekonomi, dan wilayah {{ $desa->nama_desa ?? '' }}" icon="chart" />

{{-- Tab Bar --}}
<div class="tabs-bar" role="tablist" style="position:sticky;top:72px;background:#fff;z-index:90;border-bottom:1px solid var(--line);overflow-x:auto;white-space:nowrap">
  <div class="container" style="display:flex;gap:0">
    @foreach([
      'kependudukan'  => 'Kependudukan',
      'kesehatan'     => 'Kesehatan',
      'pertanian'     => 'Pertanian',
      'ekonomi'       => 'Ekonomi',
      'pendidikan'    => 'Pendidikan',
      'agama'         => 'Agama',
      'pemerintahan'  => 'Pemerintahan',
      'wilayah'       => 'Wilayah',
    ] as $key => $label)
    @if($statistik->where('kategori', $key)->count())
    <button data-tab="{{ $key }}" role="tab" aria-selected="false"
      style="padding:.85rem 1.25rem;border:0;background:none;cursor:pointer;font-size:.88rem;font-weight:500;color:var(--mut);border-bottom:2px solid transparent;transition:.2s;white-space:nowrap">
      {{ $label }}
    </button>
    @endif
    @endforeach
    <button data-tab="apbdes" role="tab" aria-selected="false"
      style="padding:.85rem 1.25rem;border:0;background:none;cursor:pointer;font-size:.88rem;font-weight:500;color:var(--mut);border-bottom:2px solid transparent;transition:.2s">
      APBDes
    </button>
    <button data-tab="proyek" role="tab" aria-selected="false"
      style="padding:.85rem 1.25rem;border:0;background:none;cursor:pointer;font-size:.88rem;font-weight:500;color:var(--mut);border-bottom:2px solid transparent;transition:.2s">
      Proyek
    </button>
  </div>
</div>

<div class="section">
  <div class="container">

    {{-- ===== KEPENDUDUKAN ===== --}}
    @php $kep = $statistik->where('kategori','kependudukan')->sortBy('urutan'); @endphp
    @if($kep->count())
    <div data-panel="kependudukan">
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Data Kependudukan</h2>
      </div>

      @php
        // Ringkasan (bukan bagian dari grafik)
        $ringkasan = $kep->where('kelompok', 'umum');

        // Grafik per kategori — tiap kategori dijumlahkan terpisah
        $kelompokGrafik = [
          'jk'   => ['judul' => 'Perbandingan Jenis Kelamin', 'kolom' => 'JENIS KELAMIN', 'data' => $kep->where('kelompok', 'jenis_kelamin')],
          'ru'   => ['judul' => 'Rentang Umur',               'kolom' => 'RENTANG UMUR',  'data' => $kep->where('kelompok', 'rentang_umur')],
          'ku'   => ['judul' => 'Kategori Umur',              'kolom' => 'KATEGORI UMUR', 'data' => $kep->where('kelompok', 'kategori_umur')],
          'pend' => ['judul' => 'Tingkat Pendidikan',         'kolom' => 'PENDIDIKAN',    'data' => $statistik->where('kategori', 'pendidikan')->sortBy('urutan')],
          'pek'  => ['judul' => 'Mata Pencaharian',           'kolom' => 'PEKERJAAN',     'data' => $statistik->where('kategori', 'pekerjaan')->sortBy('urutan')],
          'agm'  => ['judul' => 'Agama',                      'kolom' => 'AGAMA',         'data' => $statistik->where('kategori', 'agama')->where('kelompok', 'agama')->sortBy('urutan')],
        ];
      @endphp

      {{-- Ringkasan --}}
      @if($ringkasan->count())
      <div class="kep-summary reveal">
        @foreach($ringkasan as $s)
        <div class="kep-summary-item">
          <div class="kep-summary-label">{{ $s->label }}</div>
          <div class="kep-summary-val">{{ number_format($s->nilai, 0, ',', '.') }} <span>{{ $s->satuan }}</span></div>
        </div>
        @endforeach
      </div>
      @endif

      @foreach($kelompokGrafik as $prefix => $g)
      @continue($g['data']->isEmpty())
      @php $tot = $g['data']->sum('nilai'); @endphp
      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.chart','') !!}</svg>
            {{ $g['judul'] }}
          </div>
          <div class="chart-toggle">
            <button class="active" onclick="showChart('{{ $prefix }}','pie',this)">Pie</button>
            <button onclick="showChart('{{ $prefix }}','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:300px">
          <canvas id="{{ $prefix }}-canvas"></canvas>
        </div>
        <div class="stat-table-wrap" style="border-top:1px solid var(--line)">
          <table class="stat-table">
            <thead>
              <tr>
                <th style="width:50px">NO</th>
                <th>{{ $g['kolom'] }}</th>
                <th class="num">JUMLAH (JIWA)</th>
                <th class="num">%</th>
              </tr>
            </thead>
            <tbody>
              @foreach($g['data'] as $s)
              <tr @if($s->label === 'Belum Mengisi') style="color:var(--mut);font-style:italic" @endif>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->label }}</td>
                <td class="num">{{ number_format($s->nilai, 0, ',', '.') }}</td>
                <td class="pct">{{ $tot > 0 ? number_format($s->nilai / $tot * 100, 2, ',', '.') : '0,00' }}%</td>
              </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <td colspan="2">TOTAL</td>
                <td class="num">{{ number_format($tot, 0, ',', '.') }}</td>
                <td class="pct">100,00%</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
      <script>
      window['_{{ $prefix }}Data'] = {
        labels: @json($g['data']->pluck('label')->values()),
        values: @json($g['data']->pluck('nilai')->map(fn($v)=>(float)$v)->values()),
      };
      </script>
      @endforeach
    </div>
    @endif

    {{-- ===== KESEHATAN (F) ===== --}}
    @php $kes = $statistik->where('kategori','kesehatan')->sortBy('urutan'); @endphp
    @if($kes->count())
    <div data-panel="kesehatan" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Data Kesehatan</h2>
      </div>

      @php
        $kesTenaga = $kes->where('kelompok','tenaga');
        $kesFasilitas = $kes->where('kelompok','fasilitas');
        $kesImunisasi = $kes->where('kelompok','imunisasi');
        $kesSanitasi  = $kes->where('kelompok','sanitasi');
        $kesKb        = $kes->where('kelompok','kb');
      @endphp

      {{-- Grafik Tenaga Kesehatan --}}
      @if($kesTenaga->count())
      @php $tot = $kesTenaga->sum('nilai'); @endphp
      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">Tenaga Kesehatan</div>
          <div class="chart-toggle">
            <button class="active" onclick="showChart('kes_tenaga','pie',this)">Pie</button>
            <button onclick="showChart('kes_tenaga','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:280px"><canvas id="kes_tenaga-canvas"></canvas></div>
        <div class="stat-table-wrap" style="border-top:1px solid var(--line)">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>TENAGA</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($kesTenaga as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($tot,0,',','.') }}</td><td></td></tr></tfoot>
          </table>
        </div>
      </div>
      <script>window['_kes_tenagaData']={labels:@json($kesTenaga->pluck('label')->values()),values:@json($kesTenaga->pluck('nilai')->map(fn($v)=>(float)$v)->values())};</script>
      @endif

      {{-- Tabel Fasilitas Kesehatan --}}
      @if($kesFasilitas->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Fasilitas Kesehatan</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>FASILITAS</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($kesFasilitas as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif

      {{-- Tabel Imunisasi & Gizi Balita --}}
      @if($kesImunisasi->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Imunisasi &amp; Gizi Balita</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>INDIKATOR</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($kesImunisasi as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif

      {{-- Tabel Sanitasi & Air Bersih --}}
      @if($kesSanitasi->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Sanitasi &amp; Air Bersih</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>INDIKATOR</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($kesSanitasi as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif

      {{-- Tabel Program KB --}}
      @if($kesKb->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Program KB &amp; Pasangan Usia Subur</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>INDIKATOR</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($kesKb as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif
    </div>
    @endif

    {{-- ===== PERTANIAN & PETERNAKAN (G) ===== --}}
    @php $tani = $statistik->where('kategori','pertanian')->sortBy('urutan'); @endphp
    @if($tani->count())
    <div data-panel="pertanian" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Data Pertanian &amp; Peternakan</h2>
      </div>

      @php
        $taniPengairan   = $tani->where('kelompok','pengairan');
        $taniProduksi    = $tani->where('kelompok','produksi');
        $taniKelompok    = $tani->where('kelompok','kelompok_tani');
        $taniTernak      = $tani->where('kelompok','ternak');
        $taniUnggas      = $tani->where('kelompok','unggas');
      @endphp

      {{-- Tabel Pengairan Sawah --}}
      @if($taniPengairan->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Pengairan Sawah</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>JENIS PENGAIRAN</th><th class="num">LUAS (Ha)</th></tr></thead>
            <tbody>
              @foreach($taniPengairan as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,2,',','.') }}</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($taniPengairan->sum('nilai'),2,',','.') }}</td></tr></tfoot>
          </table>
        </div>
      </div>
      @endif

      {{-- Tabel Luas Panen & Produksi --}}
      @if($taniProduksi->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Luas Panen &amp; Produksi</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>KOMODITAS</th><th class="num">NILAI</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($taniProduksi as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,2,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif

      {{-- Tabel Kelompok Tani --}}
      @if($taniKelompok->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Kelompok Tani</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>INDIKATOR</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($taniKelompok as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif

      {{-- Grafik Ternak Besar --}}
      @if($taniTernak->count())
      @php $totTernak = $taniTernak->sum('nilai'); @endphp
      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">Populasi Ternak Besar</div>
          <div class="chart-toggle">
            <button class="active" onclick="showChart('tani_ternak','pie',this)">Pie</button>
            <button onclick="showChart('tani_ternak','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:280px"><canvas id="tani_ternak-canvas"></canvas></div>
        <div class="stat-table-wrap" style="border-top:1px solid var(--line)">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>JENIS TERNAK</th><th class="num">POPULASI (Ekor)</th><th class="num">%</th></tr></thead>
            <tbody>
              @foreach($taniTernak as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $totTernak>0?number_format($s->nilai/$totTernak*100,2,',','.'):'0,00' }}%</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($totTernak,0,',','.') }}</td><td class="pct">100,00%</td></tr></tfoot>
          </table>
        </div>
      </div>
      <script>window['_tani_ternakData']={labels:@json($taniTernak->pluck('label')->values()),values:@json($taniTernak->pluck('nilai')->map(fn($v)=>(float)$v)->values())};</script>
      @endif

      {{-- Grafik Unggas --}}
      @if($taniUnggas->count())
      @php $totUnggas = $taniUnggas->sum('nilai'); @endphp
      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">Populasi Unggas</div>
          <div class="chart-toggle">
            <button class="active" onclick="showChart('tani_unggas','pie',this)">Pie</button>
            <button onclick="showChart('tani_unggas','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:280px"><canvas id="tani_unggas-canvas"></canvas></div>
        <div class="stat-table-wrap" style="border-top:1px solid var(--line)">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>JENIS UNGGAS</th><th class="num">POPULASI (Ekor)</th><th class="num">%</th></tr></thead>
            <tbody>
              @foreach($taniUnggas as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $totUnggas>0?number_format($s->nilai/$totUnggas*100,2,',','.'):'0,00' }}%</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($totUnggas,0,',','.') }}</td><td class="pct">100,00%</td></tr></tfoot>
          </table>
        </div>
      </div>
      <script>window['_tani_unggasData']={labels:@json($taniUnggas->pluck('label')->values()),values:@json($taniUnggas->pluck('nilai')->map(fn($v)=>(float)$v)->values())};</script>
      @endif
    </div>
    @endif

    {{-- ===== EKONOMI (H) ===== --}}
    @php $eko = $statistik->where('kategori','ekonomi')->sortBy('urutan'); @endphp
    @if($eko->count())
    <div data-panel="ekonomi" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Data Ekonomi</h2>
      </div>

      @php
        $ekoIndBesar  = $eko->where('kelompok','industri_besar');
        $ekoIndKecil  = $eko->where('kelompok','industri_kecil');
        $ekoKeuangan  = $eko->where('kelompok','keuangan');
        $ekoPerdagangan = $eko->where('kelompok','perdagangan');
        $ekoPajak     = $eko->where('kelompok','pajak_listrik');
      @endphp

      @foreach([
        ['eko_ind_besar', 'Industri Menengah/Besar per Jenis', $ekoIndBesar],
        ['eko_ind_kecil', 'Industri Kecil &amp; Kerajinan Rumah Tangga', $ekoIndKecil],
        ['eko_keuangan',  'Lembaga Keuangan', $ekoKeuangan],
        ['eko_dagang',    'Sarana Perdagangan', $ekoPerdagangan],
      ] as [$pfx, $judul, $rows])
      @if($rows->count())
      @php $totEko = $rows->sum('nilai'); @endphp
      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">{!! $judul !!}</div>
          <div class="chart-toggle">
            <button class="active" onclick="showChart('{{ $pfx }}','pie',this)">Pie</button>
            <button onclick="showChart('{{ $pfx }}','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:280px"><canvas id="{{ $pfx }}-canvas"></canvas></div>
        <div class="stat-table-wrap" style="border-top:1px solid var(--line)">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>JENIS</th><th class="num">JUMLAH (Unit)</th><th class="num">%</th></tr></thead>
            <tbody>
              @foreach($rows as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $totEko>0?number_format($s->nilai/$totEko*100,2,',','.'):'0,00' }}%</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($totEko,0,',','.') }}</td><td class="pct">100,00%</td></tr></tfoot>
          </table>
        </div>
      </div>
      <script>window['_{{ $pfx }}Data']={labels:@json($rows->pluck('label')->values()),values:@json($rows->pluck('nilai')->map(fn($v)=>(float)$v)->values())};</script>
      @endif
      @endforeach

      {{-- Tabel Penerimaan PBB & Listrik --}}
      @if($ekoPajak->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Penerimaan PBB &amp; Listrik</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>INDIKATOR</th><th class="num">NILAI</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($ekoPajak as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td>
                <td class="num">{{ $s->satuan === 'Rp' ? 'Rp '.number_format($s->nilai,0,',','.') : number_format($s->nilai,0,',','.') }}</td>
                <td class="pct">{{ $s->satuan !== 'Rp' ? $s->satuan : '' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif
    </div>
    @endif

    {{-- ===== PENDIDIKAN ===== --}}
    @php
      $pdd = $statistik->where('kategori','pendidikan')->sortBy('urutan');
      $pddNegeri    = $pdd->where('kelompok','sekolah_negeri');
      $pddSwasta    = $pdd->where('kelompok','sekolah_swasta');
      $pddNonFormal = $pdd->where('kelompok','non_formal');
      $pddLuar      = $pdd->where('kelompok','luar_sekolah');
    @endphp
    @if($pdd->count())
    <div data-panel="pendidikan" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Data Pendidikan</h2>
      </div>

      {{-- Sekolah Negeri --}}
      @if($pddNegeri->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Sekolah Negeri per Jenjang</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>KETERANGAN</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($pddNegeri as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif

      {{-- Sekolah Swasta --}}
      @if($pddSwasta->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Sekolah Swasta per Jenjang</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>KETERANGAN</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($pddSwasta as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif

      {{-- Pendidikan Non-Formal --}}
      @if($pddNonFormal->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Lembaga Pendidikan Non-Formal</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>JENIS LEMBAGA</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($pddNonFormal as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($pddNonFormal->sum('nilai'),0,',','.') }}</td><td class="pct">lembaga</td></tr></tfoot>
          </table>
        </div>
      </div>
      @endif

      {{-- Pendidikan Luar Sekolah --}}
      @if($pddLuar->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Pendidikan Luar Sekolah (Kejar Paket)</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>PROGRAM</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($pddLuar as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif
    </div>
    @endif

    {{-- ===== AGAMA ===== --}}
    @php
      $agmAll    = $statistik->where('kategori','agama')->sortBy('urutan');
      $agmIbadah = $agmAll->where('kelompok','fasilitas_ibadah');
      $agmNama   = $agmAll->where('kelompok','nama_ibadah');
    @endphp
    @if($agmAll->count())
    <div data-panel="agama" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Fasilitas Ibadah</h2>
      </div>

      {{-- Tabel jumlah per jenis tempat ibadah --}}
      @if($agmIbadah->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Jumlah Tempat Ibadah per Jenis</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>JENIS TEMPAT IBADAH</th><th class="num">JUMLAH (UNIT)</th></tr></thead>
            <tbody>
              @foreach($agmIbadah as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($agmIbadah->sum('nilai'),0,',','.') }} unit</td></tr></tfoot>
          </table>
        </div>
      </div>
      @endif

      {{-- Daftar nama tempat ibadah --}}
      @if($agmNama->count())
      @php $namaByJenis = $agmNama->groupBy('satuan'); @endphp
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Daftar Nama Tempat Ibadah</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>NAMA TEMPAT IBADAH</th><th>JENIS</th></tr></thead>
            <tbody>
              @foreach($agmNama as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td>{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif

      <p class="reveal" style="font-size:.85rem;color:var(--mut);margin-top:.5rem">Data distribusi pemeluk agama tersedia di tab <strong>Kependudukan</strong>.</p>
    </div>
    @endif

    {{-- ===== PEMERINTAHAN ===== --}}
    @php
      $pem        = $statistik->where('kategori','pemerintahan')->sortBy('urutan');
      $pemKeamanan= $pem->where('kelompok','keamanan');
    @endphp
    @if($pem->count())
    <div data-panel="pemerintahan" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Pemerintahan &amp; Keamanan</h2>
      </div>

      @if($pemKeamanan->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Keamanan &amp; Linmas</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>KETERANGAN</th><th class="num">JUMLAH</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($pemKeamanan as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,0,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif
    </div>
    @endif

    {{-- ===== WILAYAH ===== --}}
    @php
      $wil = $statistik->where('kategori','wilayah')->sortBy('urutan');
      $wilUmum      = $wil->where('kelompok','umum');
      $wilPenggunaan= $wil->where('kelompok','penggunaan');
      $wilJalan     = $wil->where('kelompok','jalan');
      $wilPermukaan = $wil->where('kelompok','permukaan');
    @endphp
    @if($wil->count())
    <div data-panel="wilayah" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Geografis</span>
        <h2 class="info-h2">Data Wilayah &amp; Infrastruktur</h2>
      </div>

      {{-- Ringkasan Wilayah --}}
      @if($wilUmum->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Ringkasan Wilayah</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>KETERANGAN</th><th class="num">NILAI</th><th class="num">SATUAN</th></tr></thead>
            <tbody>
              @foreach($wilUmum as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,2,',','.') }}</td><td class="pct">{{ $s->satuan }}</td></tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif

      {{-- Penggunaan Lahan --}}
      @if($wilPenggunaan->count())
      <div class="info-card reveal">
        <div class="info-card-head"><div class="info-card-title">Penggunaan Lahan</div></div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>JENIS PENGGUNAAN</th><th class="num">LUAS (Ha)</th></tr></thead>
            <tbody>
              @foreach($wilPenggunaan as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,2,',','.') }}</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($wilPenggunaan->sum('nilai'),2,',','.') }}</td></tr></tfoot>
          </table>
        </div>
      </div>
      @endif

      {{-- Panjang Jalan per Jenis --}}
      @if($wilJalan->count())
      @php $totJalan = $wilJalan->sum('nilai'); @endphp
      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">Panjang Jalan per Jenis</div>
          <div class="chart-toggle">
            <button class="active" onclick="showChart('wil_jalan','bar',this)">Bar</button>
            <button onclick="showChart('wil_jalan','pie',this)">Pie</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:280px"><canvas id="wil_jalan-canvas"></canvas></div>
        <div class="stat-table-wrap" style="border-top:1px solid var(--line)">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>JENIS JALAN</th><th class="num">PANJANG (Km)</th></tr></thead>
            <tbody>
              @foreach($wilJalan as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,2,',','.') }}</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($totJalan,2,',','.') }}</td></tr></tfoot>
          </table>
        </div>
      </div>
      <script>window['_wil_jalanData']={labels:@json($wilJalan->pluck('label')->values()),values:@json($wilJalan->pluck('nilai')->map(fn($v)=>(float)$v)->values())};</script>
      @endif

      {{-- Jenis Permukaan Jalan --}}
      @if($wilPermukaan->count())
      @php $totPermukaan = $wilPermukaan->sum('nilai'); @endphp
      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">Jenis Permukaan Jalan</div>
          <div class="chart-toggle">
            <button class="active" onclick="showChart('wil_permukaan','pie',this)">Pie</button>
            <button onclick="showChart('wil_permukaan','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:280px"><canvas id="wil_permukaan-canvas"></canvas></div>
        <div class="stat-table-wrap" style="border-top:1px solid var(--line)">
          <table class="stat-table">
            <thead><tr><th style="width:40px">NO</th><th>JENIS PERMUKAAN</th><th class="num">PANJANG (Km)</th><th class="num">%</th></tr></thead>
            <tbody>
              @foreach($wilPermukaan as $s)
              <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ number_format($s->nilai,2,',','.') }}</td><td class="pct">{{ $totPermukaan>0?number_format($s->nilai/$totPermukaan*100,1,',','.'):'0,0' }}%</td></tr>
              @endforeach
            </tbody>
            <tfoot><tr><td colspan="2">TOTAL</td><td class="num">{{ number_format($totPermukaan,2,',','.') }}</td><td class="pct">100,0%</td></tr></tfoot>
          </table>
        </div>
      </div>
      <script>window['_wil_permukaanData']={labels:@json($wilPermukaan->pluck('label')->values()),values:@json($wilPermukaan->pluck('nilai')->map(fn($v)=>(float)$v)->values())};</script>
      @endif
    </div>
    @endif

    {{-- APBDes redirect --}}
    <div data-panel="apbdes" hidden style="text-align:center;padding:3rem 0">
      <svg class="ic" viewBox="0 0 24 24" style="width:48px;height:48px;color:var(--g5);margin-bottom:1rem">{!! config('icons.wallet','') !!}</svg>
      <h3 style="margin-bottom:.5rem">Anggaran Pendapatan &amp; Belanja Desa</h3>
      <p style="color:var(--mut);margin-bottom:1.5rem">Lihat rincian APBDes lengkap dengan visualisasi anggaran</p>
      <a href="{{ route('infografis.apbdes') }}" class="btn btn-gold">Buka Halaman APBDes →</a>
    </div>

    {{-- Proyek redirect --}}
    <div data-panel="proyek" hidden style="text-align:center;padding:3rem 0">
      <svg class="ic" viewBox="0 0 24 24" style="width:48px;height:48px;color:var(--g5);margin-bottom:1rem">{!! config('icons.road','') !!}</svg>
      <h3 style="margin-bottom:.5rem">Proyek Pembangunan Desa</h3>
      <p style="color:var(--mut);margin-bottom:1.5rem">Pantau realisasi dan progres proyek pembangunan</p>
      <a href="{{ route('infografis.proyek') }}" class="btn btn-gold">Buka Halaman Proyek →</a>
    </div>

  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const PALETTE = [
  '#4e79a7','#f28e2b','#e15759','#76b7b2','#59a14f',
  '#edc948','#b07aa1','#ff9da7','#9c755f','#1b9e77',
  '#d62728','#9467bd','#8c564b','#e377c2','#bcbd22',
];

const _charts = {};

function initChart(prefix, type) {
  type = type || 'pie';
  const data = window['_' + prefix + 'Data'];
  if (!data || !data.values.length) return;
  const canvas = document.getElementById(prefix + '-canvas');
  if (!canvas) return;

  if (_charts[prefix]) { _charts[prefix].destroy(); delete _charts[prefix]; }

  const isBar = type === 'bar';
  // "Belum Mengisi" selalu abu-abu supaya beda dari kategori yang terisi
  const bg = data.labels.map((lbl, i) => lbl === 'Belum Mengisi' ? '#b8bec6' : PALETTE[i % PALETTE.length]);
  const total = data.values.reduce((a, b) => a + b, 0);

  _charts[prefix] = new Chart(canvas, {
    type: isBar ? 'bar' : 'pie',
    data: {
      labels: data.labels,
      datasets: [{
        data: data.values,
        backgroundColor: bg,
        borderColor: '#fff',
        borderWidth: 2,
      }]
    },
    options: {
      indexAxis: isBar ? 'y' : 'x',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: !isBar,
          position: 'right',
          labels: {
            font: { size: 11 },
            padding: 12,
            generateLabels(chart) {
              const ds = chart.data.datasets[0];
              const tot = ds.data.reduce((a, b) => a + b, 0);
              return chart.data.labels.map((lbl, i) => ({
                text: lbl + ' — ' + (tot > 0 ? (ds.data[i] / tot * 100).toFixed(1) : '0.0') + '%',
                fillStyle: Array.isArray(ds.backgroundColor) ? ds.backgroundColor[i] : ds.backgroundColor,
                strokeStyle: '#fff',
                lineWidth: 0,
                hidden: false,
                index: i,
              }));
            }
          }
        },
        tooltip: {
          callbacks: {
            label(ctx) {
              const val = ctx.raw;
              const tot = ctx.dataset.data.reduce((a, b) => a + b, 0);
              const pct = tot > 0 ? (val / tot * 100).toFixed(2) : '0.00';
              return ' ' + Number(val).toLocaleString('id') + ' (' + pct + '%)';
            }
          }
        }
      },
      scales: isBar ? {
        x: { beginAtZero: true, ticks: { font: { size: 11 } } },
        y: { ticks: { font: { size: 11 } } }
      } : {}
    }
  });
}

function showChart(prefix, type, btn) {
  btn.closest('.chart-toggle').querySelectorAll('button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  initChart(prefix, type);
}

const _panelPrefix = {
  kependudukan: ['jk', 'ru', 'ku', 'pend', 'pek', 'agm'],
  kesehatan:    ['kes_tenaga'],
  pertanian:    ['tani_ternak', 'tani_unggas'],
  ekonomi:      ['eko_ind_besar', 'eko_ind_kecil', 'eko_keuangan', 'eko_dagang'],
  wilayah:      ['wil_jalan', 'wil_permukaan'],
};

document.addEventListener('DOMContentLoaded', () => {
  Object.entries(_panelPrefix).forEach(([panelId, prefixes]) => {
    const panel = document.querySelector('[data-panel="' + panelId + '"]');
    if (!panel) return;
    const initAll = () => prefixes.forEach(p => { if (!_charts[p]) initChart(p, 'pie'); });
    if (!panel.hidden) {
      initAll();
    } else {
      const obs = new MutationObserver(() => {
        if (!panel.hidden) { obs.disconnect(); initAll(); }
      });
      obs.observe(panel, { attributes: true, attributeFilter: ['hidden'] });
    }
  });
});
</script>
@endpush

@endsection
