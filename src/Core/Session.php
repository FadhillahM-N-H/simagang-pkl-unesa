<?php
declare(strict_types=1);

namespace App\Core;

final class Session
{
    /** Sesi berakhir otomatis setelah tidak aktif (SRS: kebutuhan non fungsional, Sesi). */
    private const BATAS_DIAM_DETIK = 1800;

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name('simagang_sid');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        $terakhir = $_SESSION['aktivitas_terakhir'] ?? time();
        if (time() - $terakhir > self::BATAS_DIAM_DETIK) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
        $_SESSION['aktivitas_terakhir'] = time();
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function csrfValid(?string $kirim): bool
    {
        return $kirim !== null && $kirim !== '' && hash_equals(self::csrfToken(), $kirim);
    }
}
