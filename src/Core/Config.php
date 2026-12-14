<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Membaca konfigurasi dari file .env (format KEY=value) atau variabel lingkungan.
 */
final class Config
{
    private static array $env = [];
    private static string $root = '';

    public static function load(string $root): void
    {
        self::$root = rtrim(str_replace('\\', '/', $root), '/');
        $file = self::$root . '/.env';
        if (!is_file($file)) {
            return;
        }
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
            $baris = trim($baris);
            if ($baris === '' || $baris[0] === '#' || !str_contains($baris, '=')) {
                continue;
            }
            [$kunci, $nilai] = explode('=', $baris, 2);
            self::$env[trim($kunci)] = trim($nilai, " \t\"'");
        }
    }

    public static function get(string $kunci, ?string $bawaan = null): ?string
    {
        if (array_key_exists($kunci, self::$env)) {
            return self::$env[$kunci];
        }
        $lingkungan = getenv($kunci);
        return $lingkungan !== false ? $lingkungan : $bawaan;
    }

    public static function root(): string
    {
        return self::$root;
    }
}
