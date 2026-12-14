<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel feedback: komentar pembimbing/dosen terhadap laporan mahasiswa. */
final class Feedback
{
    public static function semuaByLaporan(int $laporanId): array
    {
        $baris = Database::query(
            'SELECT f.*, u.nama AS nama_user, u.role AS role_user
             FROM feedback f
             JOIN users u ON u.id = f.user_id
             WHERE f.laporan_id = ?
             ORDER BY f.created_at DESC, f.id DESC',
            [$laporanId]
        )->fetchAll();
        return array_map([self::class, 'format'], $baris);
    }

    /** @return array<int, array[]> peta laporan_id => daftar feedback (terbaru di indeks 0) */
    public static function mapByMagang(int $magangId): array
    {
        $baris = Database::query(
            'SELECT f.*, u.nama AS nama_user, u.role AS role_user
             FROM feedback f
             JOIN users u ON u.id = f.user_id
             JOIN laporan l ON l.id = f.laporan_id
             WHERE l.magang_id = ?
             ORDER BY f.created_at DESC, f.id DESC',
            [$magangId]
        )->fetchAll();

        $map = [];
        foreach ($baris as $r) {
            $map[(int) $r['laporan_id']][] = self::format($r);
        }
        return $map;
    }

    /** @return array<int, array[]> peta laporan_id => daftar feedback untuk seluruh mahasiswa bimbingan pembimbing */
    public static function mapByPembimbing(int $pembimbingId): array
    {
        $baris = Database::query(
            'SELECT f.*, u.nama AS nama_user, u.role AS role_user
             FROM feedback f
             JOIN users u ON u.id = f.user_id
             JOIN laporan l ON l.id = f.laporan_id
             JOIN magang m ON m.id = l.magang_id
             WHERE m.pembimbing_id = ?
             ORDER BY f.created_at DESC, f.id DESC',
            [$pembimbingId]
        )->fetchAll();

        $map = [];
        foreach ($baris as $r) {
            $map[(int) $r['laporan_id']][] = self::format($r);
        }
        return $map;
    }

    public static function buat(int $laporanId, int $userId, string $komentar): int
    {
        Database::query(
            'INSERT INTO feedback (laporan_id, user_id, komentar, created_at) VALUES (?, ?, ?, ?)',
            [$laporanId, $userId, $komentar, date('Y-m-d H:i:s')]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    private static function format(array $r): array
    {
        return [
            'id'         => (int) $r['id'],
            'laporan_id' => (int) $r['laporan_id'],
            'user_id'    => (int) $r['user_id'],
            'nama_user'  => $r['nama_user'],
            'role_user'  => $r['role_user'],
            'komentar'   => $r['komentar'],
            'created_at' => str_replace(' ', 'T', (string) $r['created_at']),
        ];
    }
}
