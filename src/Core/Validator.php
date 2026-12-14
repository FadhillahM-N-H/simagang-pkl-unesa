<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Pemeriksaan kecil yang dipakai berulang di service.
 * Aturannya sama dengan validasi JavaScript di sisi browser.
 */
final class Validator
{
    public static function hanyaAngka(string $teks): bool
    {
        return $teks !== '' && ctype_digit($teks);
    }

    public static function email(string $teks): bool
    {
        return (bool) preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $teks);
    }

    public static function panjang(string $teks): int
    {
        return mb_strlen($teks);
    }

    /** Tanggal ketat "YYYY-MM-DD" yang benar-benar ada di kalender. */
    public static function tanggal(string $teks): bool
    {
        $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $teks);
        return $d !== false && $d->format('Y-m-d') === $teks;
    }

    public static function selisihHari(string $awal, string $akhir): int
    {
        $a = new \DateTimeImmutable($awal);
        $b = new \DateTimeImmutable($akhir);
        return (int) $a->diff($b)->format('%r%a');
    }
}
