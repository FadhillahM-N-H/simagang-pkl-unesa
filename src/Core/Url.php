<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Membentuk alamat yang benar baik saat proyek dibuka sebagai
 * http://localhost/simagang-pkl-unesa/public/ (Laragon, Apache)
 * maupun http://localhost:8000/ (php -S localhost:8000 -t public).
 */
final class Url
{
    public static function base(): string
    {
        $diset = Config::get('APP_BASE');
        if ($diset !== null && $diset !== '') {
            return '/' . trim($diset, '/');
        }

        $docRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));
        $public = realpath(Config::root() . '/public');
        if ($docRoot === false || $public === false) {
            return '';
        }
        $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');
        $public = str_replace('\\', '/', $public);

        if ($docRoot !== '' && strncasecmp($public, $docRoot, strlen($docRoot)) === 0) {
            return substr($public, strlen($docRoot));
        }
        return '';
    }

    /** Contoh: Url::to('/admin/') */
    public static function to(string $path): string
    {
        return self::base() . '/' . ltrim($path, '/');
    }

    public static function redirect(string $path): never
    {
        header('Location: ' . self::to($path));
        exit;
    }
}
