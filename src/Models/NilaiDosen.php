<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel nilai_dosen: satu nilai per magang. */
final class NilaiDosen
{
    public static function simpan(int $magangId, int $dosenId, float $laporan, float $keaktifan, float $akhir, string $catatan): void
    {
        $sekarang = date('Y-m-d H:i:s');
        $ada = Database::query('SELECT id FROM nilai_dosen WHERE magang_id = ?', [$magangId])->fetch();

        if ($ada) {
            Database::query(
                'UPDATE nilai_dosen SET dosen_id = ?, nilai_laporan = ?, nilai_keaktifan = ?,
                        nilai_akhir = ?, catatan = ?, updated_at = ?
                 WHERE magang_id = ?',
                [$dosenId, $laporan, $keaktifan, $akhir, $catatan, $sekarang, $magangId]
            );
            return;
        }
        Database::query(
            'INSERT INTO nilai_dosen (magang_id, dosen_id, nilai_laporan, nilai_keaktifan,
                                      nilai_akhir, catatan, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$magangId, $dosenId, $laporan, $keaktifan, $akhir, $catatan, $sekarang, $sekarang]
        );
    }
}
