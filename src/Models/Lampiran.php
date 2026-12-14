<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel lampiran: berkas bukti kegiatan pada laporan harian. */
final class Lampiran
{
    public static function cariByLaporan(int $laporanId): ?array
    {
        $r = Database::query(
            'SELECT * FROM lampiran WHERE laporan_id = ? ORDER BY id DESC LIMIT 1',
            [$laporanId]
        )->fetch();
        return $r ? self::format($r) : null;
    }

    /** @return array<int, array> peta laporan_id => lampiran terbaru */
    public static function mapByMagang(int $magangId): array
    {
        $baris = Database::query(
            'SELECT lp.*
             FROM lampiran lp
             JOIN laporan l ON l.id = lp.laporan_id
             WHERE l.magang_id = ?
             ORDER BY lp.id ASC',
            [$magangId]
        )->fetchAll();

        $map = [];
        foreach ($baris as $r) {
            $map[(int) $r['laporan_id']] = self::format($r);
        }
        return $map;
    }

    public static function cariMilikMahasiswa(int $id, int $mahasiswaId): ?array
    {
        $r = Database::query(
            'SELECT lp.*
             FROM lampiran lp
             JOIN laporan l ON l.id = lp.laporan_id
             JOIN magang m ON m.id = l.magang_id
             WHERE lp.id = ? AND m.mahasiswa_id = ?',
            [$id, $mahasiswaId]
        )->fetch();
        return $r ? self::format($r) : null;
    }

    public static function cariMilikPembimbing(int $id, int $pembimbingId): ?array
    {
        $r = Database::query(
            'SELECT lp.*
             FROM lampiran lp
             JOIN laporan l ON l.id = lp.laporan_id
             JOIN magang m ON m.id = l.magang_id
             WHERE lp.id = ? AND m.pembimbing_id = ?',
            [$id, $pembimbingId]
        )->fetch();
        return $r ? self::format($r) : null;
    }

    /** @return array<int, array> peta laporan_id => lampiran terbaru untuk satu pembimbing */
    public static function mapByPembimbing(int $pembimbingId): array
    {
        $baris = Database::query(
            'SELECT lp.*
             FROM lampiran lp
             JOIN laporan l ON l.id = lp.laporan_id
             JOIN magang m ON m.id = l.magang_id
             WHERE m.pembimbing_id = ?
             ORDER BY lp.id ASC',
            [$pembimbingId]
        )->fetchAll();

        $map = [];
        foreach ($baris as $r) {
            $map[(int) $r['laporan_id']] = self::format($r);
        }
        return $map;
    }

    /**
     * Simpan lampiran baru untuk laporan; mengembalikan path file lama (jika ada) untuk dibersihkan.
     * @return array{id: int, file_lama: string|null}
     */
    public static function simpanUntukLaporan(int $laporanId, array $d): array
    {
        $lama = self::cariByLaporan($laporanId);
        $sekarang = date('Y-m-d H:i:s');

        if ($lama) {
            Database::query(
                'UPDATE lampiran
                 SET nama_file = ?, path_file = ?, tipe_file = ?, ukuran = ?, created_at = ?
                 WHERE id = ?',
                [$d['nama_file'], $d['path_file'], $d['tipe_file'], $d['ukuran'], $sekarang, $lama['id']]
            );
            return ['id' => $lama['id'], 'file_lama' => $lama['path_file']];
        }

        Database::query(
            'INSERT INTO lampiran (laporan_id, nama_file, path_file, tipe_file, ukuran, created_at)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$laporanId, $d['nama_file'], $d['path_file'], $d['tipe_file'], $d['ukuran'], $sekarang]
        );
        return ['id' => (int) Database::pdo()->lastInsertId(), 'file_lama' => null];
    }

    private static function format(array $r): array
    {
        return [
            'id'         => (int) $r['id'],
            'laporan_id' => (int) $r['laporan_id'],
            'nama_file'  => $r['nama_file'],
            'path_file'  => $r['path_file'],
            'tipe_file'  => $r['tipe_file'],
            'ukuran'     => (int) $r['ukuran'],
            'created_at' => str_replace(' ', 'T', (string) $r['created_at']),
        ];
    }
}
