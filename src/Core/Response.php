<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    public static function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function gagal(string $pesan, int $status = 400, array $errors = []): never
    {
        $isi = ['status' => 'gagal', 'pesan' => $pesan];
        if ($errors) {
            $isi['errors'] = $errors;
        }
        self::json($isi, $status);
    }

    /** Endpoint POST: hentikan bila method salah atau token CSRF tidak cocok. */
    public static function wajibPost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            self::gagal('Method harus POST.', 405);
        }
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf'] ?? null);
        if (!Session::csrfValid($token)) {
            self::gagal('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.', 403);
        }
    }
}
