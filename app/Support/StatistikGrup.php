<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Mengelompokkan baris tabel `statistik` sesuai config/statistik.php.
 * Dipakai oleh Infografis (publik) dan Statistik Data Desa (admin).
 */
class StatistikGrup
{
    public static function config(): array
    {
        return config('statistik.grup', []);
    }

    public static function tab(): array
    {
        return config('statistik.tab', []);
    }

    /** Nilai kolom `kolom` untuk baris baru di grup ini. */
    public static function kolomDefault(string $key, ?array $cfg = null): string
    {
        $cfg ??= self::config()[$key] ?? [];

        return match (true) {
            ($cfg['tipe'] ?? null) === 'matriks'   => array_key_first($cfg['kolom']),
            ($cfg['tipe'] ?? null) === 'ringkasan', $key === 'wilayah|umum' => '',
            default                                 => 'jumlah',
        };
    }

    /** ID aman untuk HTML/JS, mis. "kependudukan|jenis_kelamin" → "kependudukan_jenis_kelamin". */
    public static function id(string $key): string
    {
        return preg_replace('/[^a-z0-9]+/i', '_', $key);
    }

    /**
     * @return Collection<string, array> key "kategori|kelompok" → cfg + data
     *   data   : baris statistik (urut)
     *   baris  : khusus matriks → [label => [kolom => nilai]]
     */
    public static function susun(Collection $semua): Collection
    {
        $semua = $semua->sortBy([['urutan', 'asc'], ['id', 'asc']])->values();
        $byKey = $semua->groupBy(fn ($s) => "{$s->kategori}|{$s->kelompok}");

        $hasil = collect(self::config())->map(function ($cfg, $key) use ($byKey) {
            $rows = $byKey->get($key, collect())->values();
            $cfg += ['key' => $key, 'id' => self::id($key), 'data' => $rows, 'desimal' => 0];

            if ($cfg['tipe'] === 'matriks') {
                $cfg['baris'] = $rows->groupBy('label')
                    ->map(fn ($r) => $r->mapWithKeys(fn ($s) => [$s->kolom => (float) $s->nilai])->all())
                    ->all();
            }

            return $cfg;
        });

        // Grup yang ada di database tapi belum terdaftar di config → tetap ditampilkan di admin
        foreach ($byKey as $key => $rows) {
            if (! $hasil->has($key)) {
                $hasil[$key] = [
                    'tab' => null, 'tipe' => 'tabel', 'judul' => 'Lainnya: ' . str_replace('|', ' / ', $key),
                    'header' => 'LABEL', 'satuan' => '', 'key' => $key, 'id' => self::id($key),
                    'data' => $rows->values(), 'desimal' => 2, 'tidak_terdaftar' => true,
                ];
            }
        }

        return $hasil;
    }

    /** Format angka Indonesia: bilangan bulat → "1.234", pecahan → "18,5" (sesuai $desimal, default 2). */
    public static function angka(float|int|string|null $nilai, int $desimal = 0): string
    {
        $nilai = (float) $nilai;
        $digit = floor($nilai) == $nilai ? 0 : ($desimal ?: 2);

        return number_format($nilai, $digit, ',', '.');
    }
}
