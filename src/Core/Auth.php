<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/** Login, logout, dan penjagaan halaman berdasarkan role. */
final class Auth
{
    /** Hash palsu agar waktu proses login sama, baik email ada maupun tidak. */
    private const HASH_PALSU = '$2y$10$C2sfe5hAhPJzezT6YJZLkutrPokStqzDWdCV9D2RmU5xOEXQ.NG.6';

    private static ?array $cache = null;

    /** @return string|null pesan kesalahan, atau null bila berhasil */
    public static function login(string $email, string $password): ?string
    {
        $akun = User::cariUntukLogin(strtolower(trim($email)));
        $cocok = password_verify($password, $akun['password'] ?? self::HASH_PALSU);

        if (!$akun || !$cocok) {
            return 'Email atau password salah.';
        }
        if (!(bool) $akun['is_active']) {
            return 'Akun ini nonaktif. Hubungi admin prodi.';
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $akun['id'];
        self::$cache = null;
        return null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        self::$cache = null;
    }

    /** Akun yang sedang login, dibaca ulang dari database agar status nonaktif langsung berlaku. */
    public static function user(): ?array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $id = $_SESSION['user_id'] ?? null;
        if (!$id) {
            return null;
        }
        $akun = User::cari((int) $id);
        if (!$akun || !$akun['is_active']) {
            unset($_SESSION['user_id']);
            return null;
        }
        return self::$cache = $akun;
    }

    /**
     * Jaga halaman. $jenis menentukan cara menolak:
     *  - 'halaman'  : alihkan ke halaman login
     *  - 'fragmen'  : balas status 401/403 (potongan halaman yang dimuat Ajax)
     *  - 'api'      : balas JSON 401/403
     */
    public static function wajibRole(string $role, string $jenis = 'halaman'): array
    {
        $akun = self::user();

        if ($akun && $akun['role'] === $role) {
            return $akun;
        }

        $status = $akun ? 403 : 401;
        if ($jenis === 'api') {
            Response::gagal($akun ? 'Akses ditolak.' : 'Sesi berakhir, silakan login ulang.', $status);
        }
        if ($jenis === 'fragmen') {
            http_response_code($status);
            exit;
        }
        if ($akun) {
            Url::redirect(self::beranda($akun['role']));
        }
        Url::redirect('/login.php');
    }

    /** Halaman awal tiap role. */
    public static function beranda(string $role): string
    {
        return '/' . $role . '/';
    }
}
