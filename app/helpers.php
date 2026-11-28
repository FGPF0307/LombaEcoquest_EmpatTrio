<?php
// app/helpers.php – fungsi bantu global (auto-load via composer.json autoload.files)
if (!function_exists('angka')) {
    function angka(int|float $n, bool $rupiah = false): string {
        // Show 1 decimal only when fractional (18.4 → "18,4"), else 0
        $decimals = (fmod((float) $n, 1.0) != 0) ? 1 : 0;
        $f = number_format($n, $decimals, ',', '.');
        return $rupiah ? 'Rp ' . $f : $f;
    }
}
if (!function_exists('rupiah_singkat')) {
    function rupiah_singkat(int|float $n): string {
        if ($n >= 1_000_000_000) return 'Rp ' . angka($n / 1_000_000_000) . ' M';
        if ($n >= 1_000_000)     return 'Rp ' . angka($n / 1_000_000) . ' Jt';
        if ($n >= 1_000)         return 'Rp ' . angka($n / 1_000) . ' Rb';
        return 'Rp ' . angka($n);
    }
}
if (!function_exists('singkat')) {
    function singkat(?string $text, int $max = 120): string
    {
        $text = (string) ($text ?? '');
        return mb_strlen($text) > $max ? mb_substr($text, 0, $max) . '...' : $text;
    }
}
if (!function_exists('tgl_id')) {
    function tgl_id(\DateTimeInterface|string|null $date): string {
        if (!$date) return '-';
        $d = $date instanceof \DateTimeInterface ? $date : new \DateTime((string) $date);
        $b = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return $d->format('j') . ' ' . $b[(int) $d->format('n')] . ' ' . $d->format('Y');
    }
}
