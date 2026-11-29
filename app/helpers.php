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

if (!function_exists('img_folder')) {
    function img_folder(string $folder): array
    {
        $folder = preg_replace('/[^A-Za-z0-9_\-\/]/', '', $folder);
        $dir    = public_path('images/' . $folder);
        if (!is_dir($dir)) return [];

        $files = [];
        foreach (scandir($dir) ?: [] as $f) {
            if ($f[0] === '.') continue;
            if (!preg_match('/\.(jpe?g|png|webp|gif|avif|svg)$/i', $f)) continue;
            if (is_file($dir . '/' . $f)) $files[] = $f;
        }
        natcasesort($files);

        return array_map(
            fn ($f) => asset('images/' . $folder . '/' . rawurlencode($f)) . '?v=' . filemtime($dir . '/' . $f),
            array_values($files)
        );
    }
}
if (!function_exists('img_file')) {
    function img_file(string $folder, ?string $nama): ?string
    {
        $norm = fn (string $t) => trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(preg_replace('/\s*\(\d+\)\s*$/', '', $t))), '-');
        $target = $norm((string) $nama);
        if ($target === '') return null;

        foreach (img_folder($folder) as $url) {
            $base = rawurldecode(pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_FILENAME));
            if ($norm($base) === $target) return $url;
        }
        return null;
    }
}
if (!function_exists('img_first')) {
    function img_first(string $folder): ?string
    {
        return img_folder($folder)[0] ?? null;
    }
}