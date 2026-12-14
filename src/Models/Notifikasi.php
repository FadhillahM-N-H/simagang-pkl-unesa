<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel notifikasi (SRS Bab 4.3.9). */
final class Notifikasi
{
    public static function milikUser(int $userId, int $limit = 30): array
    {
        $limit = max(1, min(100, $limit));
        $baris = Database::query(
            'SELECT id, user_id, judul, pesan, tipe, tautan, is_read, created_at
             FROM notifikasi
             WHERE user_id = ?
             ORDER BY created_at DESC, id DESC
             LIMIT ' . $limit,
            [$userId]
        )->fetchAll();

        return array_map([self::class, 'format'], $baris);
    }

    public static function buat(int $userId, string $judul, string $pesan, string $tipe, ?string $tautan = null): int
    {
        Database::query(
            'INSERT INTO notifikasi (user_id, judul, pesan, tipe, tautan, is_read, created_at)
             VALUES (?, ?, ?, ?, ?, 0, ?)',
            [$userId, mb_substr($judul, 0, 100), $pesan, mb_substr($tipe, 0, 50), $tautan, date('Y-m-d H:i:s')]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    public static function tandaiDibaca(int $userId, ?int $id = null): void
    {
        if ($id !== null && $id > 0) {
            Database::query(
                'UPDATE notifikasi SET is_read = 1 WHERE id = ? AND user_id = ?',
                [$id, $userId]
            );
            return;
        }
        Database::query(
            'UPDATE notifikasi SET is_read = 1 WHERE user_id = ? AND is_read = 0',
            [$userId]
        );
    }

    private static function format(array $r): array
    {
        return [
            'id'         => (int) $r['id'],
            'user_id'    => (int) $r['user_id'],
            'judul'      => $r['judul'],
            'pesan'      => $r['pesan'],
            'tipe'       => $r['tipe'],
            'tautan'     => $r['tautan'],
            'is_read'    => (bool) $r['is_read'],
            'created_at' => str_replace(' ', 'T', (string) $r['created_at']),
        ];
    }
}
