{{-- Satu kartu grup statistik. Variabel: $g (lihat App\Support\StatistikGrup::susun), $semuaGrup --}}
@use('App\Support\StatistikGrup', 'SG')
@php
  $d       = $g['data'];
  $dec     = $g['desimal'] ?? 0;
  $satuan  = $g['satuan'] ?? '';
  $tot     = $d->sum('nilai');
  $persen  = $g['tipe'] === 'grafik' && empty($g['tanpa_persen']);
  $lamp    = isset($g['lampiran']) ? ($semuaGrup[$g['lampiran']] ?? null) : null;
  $ikon    = $g['tipe'] === 'tabel' ? 'table' : 'chart';
  $judulKolomJumlah = 'JUMLAH' . ($satuan ? ' (' . strtoupper($satuan) . ')' : '');
@endphp

<div class="info-card reveal" id="grup-{{ $g['id'] }}">
  <div class="info-card-head">
    <div>
      <div class="info-card-title">
        <svg class="ic" viewBox="0 0 24 24" style="width:18px;height:18px">{!! config('icons.' . $ikon, config('icons.chart','')) !!}</svg>
        {{ $g['judul'] }}
      </div>
      @if(!empty($g['ket']))<p class="info-card-ket">{{ $g['ket'] }}</p>@endif
    </div>
    @if($g['tipe'] === 'grafik')
    <div class="chart-toggle">
      <button class="{{ ($g['awal'] ?? 'pie') === 'pie' ? 'active' : '' }}" onclick="showChart('{{ $g['id'] }}','pie',this)">Pie</button>
      <button class="{{ ($g['awal'] ?? 'pie') === 'bar' ? 'active' : '' }}" onclick="showChart('{{ $g['id'] }}','bar',this)">Bar</button>
    </div>
    @endif
  </div>

  {{-- Grafik --}}
  @if(in_array($g['tipe'], ['grafik', 'matriks']))
  @php $tinggi = $g['tipe'] === 'matriks' ? max(240, count($g['baris']) * 54 + 80) : max(300, min(460, $d->count() * 34 + 90)); @endphp
  @if($g['tipe'] === 'matriks' && !empty($g['judul_grafik']))<p class="chart-cap">{{ $g['judul_grafik'] }}</p>@endif
  <div class="chart-wrap" style="position:relative;height:{{ $tinggi }}px">
    <canvas id="{{ $g['id'] }}-canvas" aria-label="Grafik {{ $g['judul'] }}" role="img"></canvas>
  </div>
  @endif

  {{-- Tabel --}}
  <div class="stat-table-wrap" @if($g['tipe'] !== 'tabel') style="border-top:1px solid var(--line)" @endif>
    @if($g['tipe'] === 'matriks')
    <table class="stat-table lebar">
      <thead>
        <tr>
          <th style="width:50px">NO</th>
          <th>{{ $g['header'] }}</th>
          @foreach($g['kolom'] as $label)<th class="num">{{ strtoupper($label) }}</th>@endforeach
        </tr>
      </thead>
      <tbody>
        @foreach($g['baris'] as $label => $nilai)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $label }}</td>
          @foreach(array_keys($g['kolom']) as $k)<td class="num">{{ SG::angka($nilai[$k] ?? 0, $dec) }}</td>@endforeach
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <td colspan="2">TOTAL</td>
          @foreach(array_keys($g['kolom']) as $k)<td class="num">{{ SG::angka(collect($g['baris'])->sum($k), $dec) }}</td>@endforeach
        </tr>
      </tfoot>
    </table>
    @else
    <table class="stat-table">
      <thead>
        <tr>
          <th style="width:50px">NO</th>
          <th>{{ $g['header'] }}</th>
          <th class="num">{{ $judulKolomJumlah ?: 'JUMLAH' }}</th>
          @if($persen)<th class="num">%</th>@endif
          @if(!$satuan && $g['tipe'] === 'tabel')<th class="num">SATUAN</th>@endif
        </tr>
      </thead>
      <tbody>
        @foreach($d as $s)
        <tr @if($s->label === 'Belum Mengisi') style="color:var(--mut);font-style:italic" @endif>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $s->label }}</td>
          <td class="num">{{ SG::angka($s->nilai, $dec) }}</td>
          @if($persen)<td class="pct">{{ $tot > 0 ? number_format($s->nilai / $tot * 100, 2, ',', '.') : '0,00' }}%</td>@endif
          @if(!$satuan && $g['tipe'] === 'tabel')<td class="pct">{{ $s->satuan ?? '-' }}</td>@endif
        </tr>
        @endforeach
      </tbody>
      @if($g['tipe'] === 'grafik')
      <tfoot>
        <tr>
          <td colspan="2">TOTAL</td>
          <td class="num">{{ SG::angka($tot, $dec) }}</td>
          @if($persen)<td class="pct">100,00%</td>@endif
        </tr>
      </tfoot>
      @endif
    </table>
    @endif
  </div>

  {{-- Tabel lampiran (mis. Fasilitas Ibadah di kartu Agama) — tanpa grafik & persen --}}
  @if($lamp && $lamp['data']->isNotEmpty())
  <div class="lampiran">
    <div class="lampiran-title">{{ $lamp['judul'] }}</div>
    <div class="stat-table-wrap">
      <table class="stat-table">
        <thead>
          <tr>
            <th style="width:50px">NO</th>
            <th>{{ $lamp['header'] }}</th>
            <th class="num">JUMLAH ({{ strtoupper($lamp['satuan']) }})</th>
          </tr>
        </thead>
        <tbody>
          @foreach($lamp['data'] as $s)
          <tr><td>{{ $loop->iteration }}</td><td>{{ $s->label }}</td><td class="num">{{ SG::angka($s->nilai) }}</td></tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr><td colspan="2">TOTAL</td><td class="num">{{ SG::angka($lamp['data']->sum('nilai')) }}</td></tr>
        </tfoot>
      </table>
    </div>
  </div>
  @endif
</div>

@if(in_array($g['tipe'], ['grafik', 'matriks']))
<script>
@if($g['tipe'] === 'matriks')
window['_{{ $g['id'] }}Data'] = {
  matriks: true,
  labels: @json(array_keys($g['baris'])),
  datasets: @json(collect($g['grafik_kolom'])->map(fn ($k) => ['label' => $g['kolom'][$k], 'data' => collect($g['baris'])->map(fn ($n) => (float) ($n[$k] ?? 0))->values()])->values()),
  stacked: {{ count($g['grafik_kolom']) > 1 ? 'true' : 'false' }},
};
@else
window['_{{ $g['id'] }}Data'] = {
  labels: @json($d->pluck('label')->values()),
  values: @json($d->pluck('nilai')->map(fn ($v) => (float) $v)->values()),
  satuan: @json($satuan),
  tanpaPersen: {{ $persen ? 'false' : 'true' }},
  awal: @json($g['awal'] ?? 'pie'),
};
@endif
</script>
@endif
