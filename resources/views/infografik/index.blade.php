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
.info-category-label{color:var(--g7);font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em}
.info-h2{margin:4px 0 0;font-size:1.5rem}
</style>
@endpush

@section('content')

<x-page-hero title="Infografis Desa" sub="Data statistik kependudukan, wilayah, dan sosial {{ $desa->nama_desa ?? '' }}" icon="chart" />

{{-- Tab Bar --}}
<div class="tabs-bar" role="tablist" style="position:sticky;top:72px;background:#fff;z-index:90;border-bottom:1px solid var(--line);overflow-x:auto;white-space:nowrap">
  <div class="container" style="display:flex;gap:0">
    @foreach([
      'kependudukan' => 'Kependudukan',
      'wilayah'      => 'Wilayah',
      'pendidikan'   => 'Pendidikan',
      'pekerjaan'    => 'Pekerjaan',
      'agama'        => 'Agama',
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
        $laki  = $kep->first(fn($s) => str_contains(strtolower($s->label), 'laki'));
        $prem  = $kep->first(fn($s) => str_contains(strtolower($s->label), 'perempuan'));
        $total = $laki && $prem ? $laki->nilai + $prem->nilai : $kep->sum('nilai');
      @endphp

      {{-- Grafik --}}
      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.chart','') !!}</svg>
            Grafik Kependudukan
          </div>
          <div class="chart-toggle" id="kep-toggle">
            <button class="active" onclick="showChart('kep','pie',this)">Pie</button>
            <button onclick="showChart('kep','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:300px">
          <canvas id="kep-canvas"></canvas>
        </div>
      </div>

      {{-- Tabel --}}
      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.table','') !!}</svg>
            Tabel Kependudukan
          </div>
        </div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead>
              <tr>
                <th style="width:50px">NO</th>
                <th>KELOMPOK</th>
                <th class="num">JUMLAH (JIWA)</th>
                <th class="num">%</th>
              </tr>
            </thead>
            <tbody>
              @foreach($kep as $s)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->label }}</td>
                <td class="num">{{ number_format($s->nilai) }}</td>
                <td class="pct">{{ $total > 0 ? number_format($s->nilai / $total * 100, 2) : '0,00' }}%</td>
              </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <td colspan="2">TOTAL</td>
                <td class="num">{{ number_format($total) }}</td>
                <td class="pct">100,00%</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <script>
      window._kepData = {
        labels: @json($kep->pluck('label')->values()),
        values: @json($kep->pluck('nilai')->map(fn($v)=>(float)$v)->values()),
      };
      </script>
    </div>
    @endif

    {{-- ===== WILAYAH ===== --}}
    @php $wil = $statistik->where('kategori','wilayah')->sortBy('urutan'); @endphp
    @if($wil->count())
    <div data-panel="wilayah" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Geografis</span>
        <h2 class="info-h2">Data Wilayah</h2>
      </div>

      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.chart','') !!}</svg>
            Grafik Wilayah
          </div>
          <div class="chart-toggle" id="wil-toggle">
            <button class="active" onclick="showChart('wil','pie',this)">Pie</button>
            <button onclick="showChart('wil','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:300px">
          <canvas id="wil-canvas"></canvas>
        </div>
      </div>

      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.table','') !!}</svg>
            Tabel Wilayah
          </div>
        </div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead>
              <tr>
                <th style="width:50px">NO</th>
                <th>KELOMPOK</th>
                <th class="num">NILAI</th>
                <th class="num">SATUAN</th>
              </tr>
            </thead>
            <tbody>
              @foreach($wil as $s)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->label }}</td>
                <td class="num">{{ number_format($s->nilai, 2) }}</td>
                <td class="pct">{{ $s->satuan ?? '-' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <script>
      window._wilData = {
        labels: @json($wil->pluck('label')->values()),
        values: @json($wil->pluck('nilai')->map(fn($v)=>(float)$v)->values()),
      };
      </script>
    </div>
    @endif

    {{-- ===== PENDIDIKAN ===== --}}
    @php $pend = $statistik->where('kategori','pendidikan')->sortByDesc('nilai'); $totalPend = $pend->sum('nilai'); @endphp
    @if($pend->count())
    <div data-panel="pendidikan" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Tingkat Pendidikan</h2>
      </div>

      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.chart','') !!}</svg>
            Grafik Tingkat Pendidikan
          </div>
          <div class="chart-toggle" id="pend-toggle">
            <button class="active" onclick="showChart('pend','pie',this)">Pie</button>
            <button onclick="showChart('pend','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:300px">
          <canvas id="pend-canvas"></canvas>
        </div>
      </div>

      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.table','') !!}</svg>
            Tabel Tingkat Pendidikan
          </div>
        </div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead>
              <tr>
                <th style="width:50px">NO</th>
                <th>KELOMPOK</th>
                <th class="num">JUMLAH (JIWA)</th>
                <th class="num">%</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pend as $s)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->label }}</td>
                <td class="num">{{ number_format($s->nilai) }}</td>
                <td class="pct">{{ $totalPend > 0 ? number_format($s->nilai / $totalPend * 100, 2) : '0,00' }}%</td>
              </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <td colspan="2">TOTAL</td>
                <td class="num">{{ number_format($totalPend) }}</td>
                <td class="pct">100,00%</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <script>
      window._pendData = {
        labels: @json($pend->pluck('label')->values()),
        values: @json($pend->pluck('nilai')->map(fn($v)=>(float)$v)->values()),
      };
      </script>
    </div>
    @endif

    {{-- ===== PEKERJAAN ===== --}}
    @php $pek = $statistik->where('kategori','pekerjaan')->sortByDesc('nilai'); $totalPek = $pek->sum('nilai'); @endphp
    @if($pek->count())
    <div data-panel="pekerjaan" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Mata Pencaharian</h2>
      </div>

      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.chart','') !!}</svg>
            Grafik Mata Pencaharian
          </div>
          <div class="chart-toggle" id="pek-toggle">
            <button class="active" onclick="showChart('pek','pie',this)">Pie</button>
            <button onclick="showChart('pek','bar',this)">Bar</button>
          </div>
        </div>
        <div class="chart-wrap" style="position:relative;height:300px">
          <canvas id="pek-canvas"></canvas>
        </div>
      </div>

      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.table','') !!}</svg>
            Tabel Mata Pencaharian
          </div>
        </div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead>
              <tr>
                <th style="width:50px">NO</th>
                <th>KELOMPOK</th>
                <th class="num">JUMLAH (JIWA)</th>
                <th class="num">%</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pek as $s)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->label }}</td>
                <td class="num">{{ number_format($s->nilai) }}</td>
                <td class="pct">{{ $totalPek > 0 ? number_format($s->nilai / $totalPek * 100, 2) : '0,00' }}%</td>
              </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <td colspan="2">TOTAL</td>
                <td class="num">{{ number_format($totalPek) }}</td>
                <td class="pct">100,00%</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <script>
      window._pekData = {
        labels: @json($pek->pluck('label')->values()),
        values: @json($pek->pluck('nilai')->map(fn($v)=>(float)$v)->values()),
      };
      </script>
    </div>
    @endif

    {{-- ===== AGAMA — tabel netral, tanpa grafik, tanpa persentase ===== --}}
    @php
      $agama = $statistik->where('kategori','agama')
                          ->sortBy(fn($s) => match(strtolower($s->label)) {
                            'islam' => 1, 'katolik' => 2, 'protestan' => 3,
                            'hindu' => 4, 'buddha' => 5, 'khonghucu' => 6, default => 7,
                          });
    @endphp
    @if($agama->count())
    <div data-panel="agama" hidden>
      <div class="info-title-row">
        <span class="info-category-label">Statistik Desa</span>
        <h2 class="info-h2">Data Keagamaan</h2>
      </div>

      <div class="info-card reveal">
        <div class="info-card-head">
          <div class="info-card-title">
            <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.table','') !!}</svg>
            Tabel Data Keagamaan
          </div>
        </div>
        <div class="stat-table-wrap">
          <table class="stat-table">
            <thead>
              <tr>
                <th style="width:50px">NO</th>
                <th>AGAMA</th>
                <th class="num">JUMLAH (JIWA)</th>
              </tr>
            </thead>
            <tbody>
              @foreach($agama as $s)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->label }}</td>
                <td class="num">{{ number_format($s->nilai) }}</td>
              </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <td colspan="2">TOTAL</td>
                <td class="num">{{ number_format($agama->sum('nilai')) }}</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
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
  const bg = PALETTE.slice(0, data.values.length);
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

const _panelPrefix = { kependudukan:'kep', wilayah:'wil', pendidikan:'pend', pekerjaan:'pek' };

document.addEventListener('DOMContentLoaded', () => {
  Object.entries(_panelPrefix).forEach(([panelId, prefix]) => {
    const panel = document.querySelector('[data-panel="' + panelId + '"]');
    if (!panel) return;
    if (!panel.hidden) {
      initChart(prefix, 'pie');
    } else {
      const obs = new MutationObserver(() => {
        if (!panel.hidden) {
          obs.disconnect();
          if (!_charts[prefix]) initChart(prefix, 'pie');
        }
      });
      obs.observe(panel, { attributes: true, attributeFilter: ['hidden'] });
    }
  });
});
</script>
@endpush

@endsection
