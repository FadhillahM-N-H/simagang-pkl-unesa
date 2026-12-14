<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Tabel nilai_pembimbing: satu nilai per magang (SRS Bab 4.3.7). */
final class NilaiPembimbing
{
    public static function simpan(
        int $magangId,
        int $pembimbingId,
        float $disiplin,
        float $kerjaSama,
        float $kemampuanTeknis,
        float $inisiatif,
        float $akhir,
        string $catatan
    ): void {
        $sekarang = date('Y-m-d H:i:s');
        $ada = Database::query('SELECT id FROM nilai_pembimbing WHERE magang_id = ?', [$magangId])->fetch();

        if ($ada) {
            Database::query(
                'UPDATE nilai_pembimbing
                 SET pembimbing_id = ?, nilai_disiplin = ?, nilai_kerja_sama = ?,
                     nilai_kemampuan_teknis = ?, nilai_inisiatif = ?, nilai_akhir = ?,
                     catatan = ?, updated_at = ?
                 WHERE magang_id = ?',
                [$pembimbingId, $disiplin, $kerjaSama, $kemampuanTeknis, $inisiatif, $akhir, $catatan, $sekarang, $magangId]
            );
            return;
        }

        Database::query(
            'INSERT INTO nilai_pembimbing
                (magang_id, pembimbing_id, nilai_disiplin, nilai_kerja_sama,
                 nilai_kemampuan_teknis, nilai_inisiatif, nilai_akhir, catatan, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$magangId, $pembimbingId, $disiplin, $kerjaSama, $kemampuanTeknis, $inisiatif, $akhir, $catatan, $sekarang, $sekarang]
        );
    }
}
