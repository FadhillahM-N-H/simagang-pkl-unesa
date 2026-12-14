<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel laporan: catatan kegiatan harian mahasiswa. */
final class Laporan
{
    public const STATUS_BISA_EDIT = ['draft', 'ditolak'];

    public static function semuaByMagang(int $magangId): array
    {
        $baris = Database::query(
            'SELECT * FROM laporan WHERE magang_id = ? ORDER BY tanggal DESC, id DESC',
            [$magangId]
        )->fetchAll();

        $lampiranMap = Lampiran::mapByMagang($magangId);
        $feedbackMap = Feedback::mapByMagang($magangId);

        return array_map(static function (array $r) use ($lampiranMap, $feedbackMap): array {
            $id = (int) $r['id'];
            $item = self::format($r);
            $item['lampiran'] = $lampiranMap[$id] ?? null;
            $daftarFeedback = $feedbackMap[$id] ?? [];
            $item['feedback'] = $daftarFeedback;
            $item['komentar_pembimbing'] = $daftarFeedback[0]['komentar'] ?? '';
            return $item;
        }, $baris);
    }

    public static function cari(int $id): ?array
    {
        $r = Database::query('SELECT * FROM laporan WHERE id = ?', [$id])->fetch();
        if (!$r) {
            return null;
        }
        $item = self::format($r);
        $item['lampiran'] = Lampiran::cariByLaporan($id);
        $daftarFeedback = Feedback::semuaByLaporan($id);
        $item['feedback'] = $daftarFeedback;
        $item['komentar_pembimbing'] = $daftarFeedback[0]['komentar'] ?? '';
        return $item;
    }

    public static function cariMilikMahasiswa(int $id, int $mahasiswaId): ?array
    {
        $r = Database::query(
            'SELECT l.*
             FROM laporan l
             JOIN magang m ON m.id = l.magang_id
             WHERE l.id = ? AND m.mahasiswa_id = ?',
            [$id, $mahasiswaId]
        )->fetch();
        return $r ? self::format($r) : null;
    }

    public static function buat(array $d): int
    {
        $sekarang = date('Y-m-d H:i:s');
        Database::query(
            'INSERT INTO laporan (magang_id, tanggal, minggu_ke, judul, deskripsi, kendala, status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $d['magang_id'],
                $d['tanggal'],
                $d['minggu_ke'],
                $d['judul'],
                $d['deskripsi'],
                $d['kendala'] !== '' ? $d['kendala'] : null,
                $d['status'],
                $sekarang,
                $sekarang,
            ]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    public static function perbarui(int $id, array $d): void
    {
        Database::query(
            'UPDATE laporan
             SET tanggal = ?, minggu_ke = ?, judul = ?, deskripsi = ?, kendala = ?,
                 status = ?, diverifikasi_oleh = NULL, diverifikasi_at = NULL, updated_at = ?
             WHERE id = ?',
            [
                $d['tanggal'],
                $d['minggu_ke'],
                $d['judul'],
                $d['deskripsi'],
                $d['kendala'] !== '' ? $d['kendala'] : null,
                $d['status'],
                date('Y-m-d H:i:s'),
                $id,
            ]
        );
    }

    private static function format(array $r): array
    {
        return [
            'id'                => (int) $r['id'],
            'magang_id'         => (int) $r['magang_id'],
            'tanggal'           => $r['tanggal'],
            'minggu_ke'         => (int) $r['minggu_ke'],
            'judul'             => $r['judul'],
            'deskripsi'         => $r['deskripsi'],
            'kendala'           => (string) ($r['kendala'] ?? ''),
            'status'            => $r['status'],
            'diverifikasi_oleh' => $r['diverifikasi_oleh'] !== null ? (int) $r['diverifikasi_oleh'] : null,
            'diverifikasi_at'   => $r['diverifikasi_at'] ? str_replace(' ', 'T', (string) $r['diverifikasi_at']) : null,
            'divalidasi_oleh'   => $r['divalidasi_oleh'] !== null ? (int) $r['divalidasi_oleh'] : null,
            'divalidasi_at'     => $r['divalidasi_at'] ? str_replace(' ', 'T', (string) $r['divalidasi_at']) : null,
            'created_at'        => str_replace(' ', 'T', (string) $r['created_at']),
            'updated_at'        => str_replace(' ', 'T', (string) $r['updated_at']),
        ];
    }
}
