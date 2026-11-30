@extends('layouts.app')
@section('title', 'Infografis — ' . ($desa->nama_desa ?? 'Desa'))

@push('styles')
<style>
.info-card{background:#fff;border-radius:16px;border:1px solid var(--line);box-shadow:var(--sh);overflow:hidden;margin-bottom:2rem}
.info-card-head{padding:1rem 1.5rem;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem}
.info-card-title{display:flex;align-items:center;gap:.5rem;font-size:.95rem;font-weight:600;color:var(--g9)}
.info-card-ket{font-size:.78rem;color:var(--mut);margin:.2rem 0 0 1.6rem}
.chart-toggle{display:flex;gap:.4rem}
.chart-toggle button{padding:.35rem .85rem;border-radius:8px;border:1px solid var(--line);background:#fff;font-size:.8rem;font-weight:500;cursor:pointer;color:var(--g8);transition:.18s}
.chart-toggle button.active{background:var(--g7);color:#fff;border-color:var(--g7)}
.chart-wrap{padding:1.25rem 1.5rem;min-height:240px;display:flex;align-items:center;justify-content:center}
.chart-cap{font-size:.78rem;color:var(--mut);margin:1rem 1.5rem -.5rem}

/* Tabel data */
.stat-table-wrap{overflow-x:auto}
.stat-table{width:100%;border-collapse:collapse;font-size:.85rem;border:1px solid #cfe3d8;min-width:0}
.stat-table.lebar{min-width:560px} /* tabel banyak kolom: boleh digeser ke samping di HP */
.stat-table th{background:var(--g7);color:#fff;padding:.7rem 1rem;font-weight:700;text-align:left;white-space:nowrap;border:1px solid rgba(255,255,255,.2)}
.stat-table th.num{text-align:right}
.stat-table td{padding:.65rem 1rem;border:1px solid #e3efe8;color:var(--g8)}
.stat-table td.num{text-align:right;font-weight:600;color:var(--g7);white-space:nowrap}
.stat-table td.pct{text-align:right;color:var(--mut);font-size:.8rem;white-space:nowrap}
.stat-table tbody tr:hover{background:#f6faf7}
.stat-table tfoot tr td{background:var(--g1);font-weight:700;color:var(--g9);border:1px solid #cfe3d8}
@media (max-width:600px){
  .stat-table th{white-space:normal;padding:.6rem .65rem;font-size:.75rem}
  .stat-table td{padding:.55rem .65rem}
  .chart-wrap{padding:1rem .75rem}
  .info-card-head{padding:.9rem 1rem}
}
.lampiran{border-top:1px solid var(--line);padding-top:.25rem}
.lampiran-title{font-size:.88rem;font-weight:700;color:var(--g9);padding:.85rem 1.5rem .6rem}
.info-title-row{margin-bottom:2rem}
.info-sub{font-size:1.05rem;color:var(--g8);margin:2.5rem 0 1rem;padding-left:.75rem;border-left:4px solid var(--gold)}
.kep-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:2rem}
.kep-summary-item{background:#fff;border:1px solid var(--line);border-left:4px solid var(--g7);border-radius:14px;padding:1rem 1.25rem;box-shadow:var(--sh)}
.kep-summary-label{font-size:.78rem;font-weight:600;color:var(--mut);text-transform:uppercase;letter-spacing:.05em}
.kep-summary-val{font-size:1.6rem;font-weight:700;color:var(--g7);margin-top:.2rem}
.kep-summary-val span{font-size:.85rem;font-weight:500;color:var(--mut)}
.info-category-label{color:var(--g7);font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em}
.info-h2{margin:4px 0 0;font-size:1.5rem}
.tabs-bar{scrollbar-width:thin;scrollbar-color:var(--g1) transparent}
.tabs-bar::-webkit-scrollbar{height:4px}.tabs-bar::-webkit-scrollbar-thumb{background:var(--g1);border-radius:4px}
.tab-btn{padding:.85rem 1.25rem;border:0;background:none;cursor:pointer;font-size:.88rem;font-weight:500;color:var(--mut);border-bottom:2px solid transparent;transition:.2s;white-space:nowrap;font-family:inherit}
</style>
@endpush

@section('content')

<x-page-hero title="Infografis Desa" sub="Data statistik kependudukan, kesehatan, pertanian, ekonomi, dan infrastruktur {{ $desa->nama_desa ?? '' }}" icon="chart" />

{{-- Tab Bar --}}
{{-- z-index harus di bawah header (60) supaya dropdown navbar tidak tertimpa bar tab ini --}}
<div class="tabs-bar" role="tablist" style="position:sticky;top:72px;background:#fff;z-index:50;border-bottom:1px solid var(--line);overflow-x:auto;white-space:nowrap">
  <div class="container" style="display:flex;gap:0">
    @foreach($tab as $key => $t)
    <button data-tab="{{ $key }}" role="tab" aria-selected="false" class="tab-btn">{{ $t['judul'] }}</button>
    @endforeach
    <button data-tab="apbdes" role="tab" aria-selected="false" class="tab-btn">APBDes</button>
    <button data-tab="proyek" role="tab" aria-selected="false" class="tab-btn">Proyek</button>
  </div>
</div>

@php
  // sub-judul pengelompokan di dalam tab Kependudukan
  $subJudul = [
    'pendidikan|pendidikan' => 'Pendidikan',
    'pekerjaan|pekerjaan'   => 'Pekerjaan & Agama',
  ];
  $panelChart = [];   // tab => [id grafik] untuk inisialisasi grafik saat tab dibuka
@endphp

<div class="section">
  <div class="container">

    @foreach($tab as $tabKey => $t)
    @php $grupTab = $grup->where('tab', $tabKey)->filter(fn ($g) => $g['data']->isNotEmpty() && empty($g['sub'])); @endphp
    <div data-panel="{{ $tabKey }}" @unless($loop->first) hidden @endunless>
      <div class="info-title-row">
        <span class="info-category-label">{{ $t['label'] }}</span>
        <h2 class="info-h2">{{ $t['h2'] }}</h2>
      </div>

      @foreach($grupTab as $g)
        @if(isset($subJudul[$g['key']]))<h3 class="info-sub">{{ $subJudul[$g['key']] }}</h3>@endif

        @if($g['tipe'] === 'ringkasan')
          <div class="kep-summary reveal">
            @foreach($g['data'] as $s)
            <div class="kep-summary-item">
              <div class="kep-summary-label">{{ $s->label }}</div>
              <div class="kep-summary-val">{{ number_format($s->nilai, 0, ',', '.') }} <span>{{ $s->satuan }}</span></div>
            </div>
            @endforeach
          </div>
        @else
          @include('infografik._grup', ['g' => $g, 'semuaGrup' => $grup])
          @if(in_array($g['tipe'], ['grafik', 'matriks'])) @php $panelChart[$tabKey][] = $g['id']; @endphp @endif
        @endif
      @endforeach
    </div>
    @endforeach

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
const fmtID = v => Number(v).toLocaleString('id-ID', { maximumFractionDigits: 2 });
// Data bilangan bulat (jumlah sekolah, unit, orang) → sumbu tanpa angka pecahan seperti 0,5
const bulat = arr => arr.every(v => Number.isInteger(Number(v)));

function initChart(prefix, type) {
  const data = window['_' + prefix + 'Data'];
  const canvas = document.getElementById(prefix + '-canvas');
  if (!data || !canvas) return;
  if (_charts[prefix]) { _charts[prefix].destroy(); delete _charts[prefix]; }

  // Grafik matriks: batang (bertumpuk bila >1 kolom), mis. sekolah negeri/swasta, kondisi jalan
  if (data.matriks) {
    _charts[prefix] = new Chart(canvas, {
      type: 'bar',
      data: {
        labels: data.labels,
        datasets: data.datasets.map((ds, i) => ({ ...ds, backgroundColor: ['#1b6b4a', '#e8a838', '#4e79a7'][i % 3], borderRadius: 4 })),
      },
      options: {
        indexAxis: 'y', responsive: true, maintainAspectRatio: false,
        plugins: {
          legend: { display: data.datasets.length > 1, position: 'top', labels: { font: { size: 11 } } },
          tooltip: { callbacks: { label: ctx => ' ' + ctx.dataset.label + ': ' + fmtID(ctx.raw) } },
        },
        scales: {
          x: { stacked: data.stacked, beginAtZero: true, ticks: { font: { size: 11 }, precision: bulat(data.datasets.flatMap(d => d.data)) ? 0 : undefined } },
          y: { stacked: data.stacked, ticks: { font: { size: 11 } } },
        },
      },
    });
    return;
  }

  if (!data.values.length) return;
  type = type || data.awal || 'pie';
  const isBar = type === 'bar';
  // "Belum Mengisi" selalu abu-abu supaya beda dari kategori yang terisi
  const bg = data.labels.map((lbl, i) => lbl === 'Belum Mengisi' ? '#b8bec6' : PALETTE[i % PALETTE.length]);
  const satuan = data.satuan ? ' ' + data.satuan : '';

  _charts[prefix] = new Chart(canvas, {
    type: isBar ? 'bar' : 'pie',
    data: { labels: data.labels, datasets: [{ data: data.values, backgroundColor: bg, borderColor: '#fff', borderWidth: isBar ? 0 : 2, borderRadius: isBar ? 4 : 0 }] },
    options: {
      indexAxis: isBar ? 'y' : 'x',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: !isBar,
          // ukur lebar kotak grafik (bukan jendela) supaya di HP legenda pindah ke bawah dan tidak terpotong
          position: canvas.parentElement.clientWidth < 560 ? 'bottom' : 'right',
          labels: {
            font: { size: 11 }, padding: 10,
            generateLabels(chart) {
              const ds = chart.data.datasets[0];
              const tot = ds.data.reduce((a, b) => a + b, 0);
              return chart.data.labels.map((lbl, i) => ({
                text: lbl + ' — ' + (data.tanpaPersen ? fmtID(ds.data[i]) + satuan : (tot > 0 ? (ds.data[i] / tot * 100).toFixed(1) : '0.0') + '%'),
                fillStyle: ds.backgroundColor[i], strokeStyle: '#fff', lineWidth: 0, hidden: false, index: i,
              }));
            },
          },
        },
        tooltip: {
          callbacks: {
            label(ctx) {
              const tot = ctx.dataset.data.reduce((a, b) => a + b, 0);
              const pct = !data.tanpaPersen && tot > 0 ? ' (' + (ctx.raw / tot * 100).toFixed(2) + '%)' : '';
              return ' ' + fmtID(ctx.raw) + satuan + pct;
            },
          },
        },
      },
      scales: isBar ? { x: { beginAtZero: true, ticks: { font: { size: 11 }, precision: bulat(data.values) ? 0 : undefined } }, y: { ticks: { font: { size: 11 } } } } : {},
    },
  });
}

function showChart(prefix, type, btn) {
  btn.closest('.chart-toggle').querySelectorAll('button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  initChart(prefix, type);
}

// Grafik baru dibuat saat tab-nya pertama kali dibuka (canvas tersembunyi tidak punya ukuran)
const _panelPrefix = @json($panelChart);

document.addEventListener('DOMContentLoaded', () => {
  Object.entries(_panelPrefix).forEach(([panelId, prefixes]) => {
    const panel = document.querySelector('[data-panel="' + panelId + '"]');
    if (!panel) return;
    const initAll = () => prefixes.forEach(p => { if (!_charts[p]) initChart(p); });
    if (!panel.hidden) {
      initAll();
    } else {
      const obs = new MutationObserver(() => { if (!panel.hidden) { obs.disconnect(); initAll(); } });
      obs.observe(panel, { attributes: true, attributeFilter: ['hidden'] });
    }
  });
});
</script>
@endpush

@endsection
