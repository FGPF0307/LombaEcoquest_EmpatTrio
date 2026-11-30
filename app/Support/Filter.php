<?php

namespace App\Support;

/**
 * Pengaman input untuk pencarian & filter di halaman publik.
 *
 * Semua query sudah memakai parameter binding (aman dari SQL injection), tapi:
 *  - input bisa dikirim sebagai array (?q[]=x) → error 500 / bocor info saat APP_DEBUG aktif
 *  - karakter % dan _ di pencarian LIKE dianggap wildcard → bisa dipakai mencocokkan semua data
 */
class Filter
{
    /** Ambil input query sebagai teks biasa (bukan array), dipangkas & dibatasi panjangnya. */
    public static function teks(string $key, int $maks = 100): ?string
    {
        $nilai = request()->query($key, request()->input($key));

        if (! is_scalar($nilai)) {
            return null;
        }

        $nilai = trim(mb_substr((string) $nilai, 0, $maks));

        return $nilai === '' ? null : $nilai;
    }

    /** Pola LIKE "mengandung", dengan %, _ dan \ dianggap karakter biasa. */
    public static function like(string $kata): string
    {
        return '%' . addcslashes($kata, '%_\\') . '%';
    }
}
